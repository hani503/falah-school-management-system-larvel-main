<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\TeamMemberSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class TeamMemberTest extends TestCase
{
    use RefreshDatabase;

    public function test_team_index_renders_only_team_members_and_supports_tabs_search_and_sort(): void
    {
        $root = User::factory()->rootAdmin()->create([
            'name' => 'Zara Root',
            'email' => 'zara@example.com',
        ]);
        $this->actingAs($root);

        $group = User::factory()->groupAdmin(['Sunrise Public School', 'Kore School'])->create([
            'name' => 'Alpha Group',
            'email' => 'alpha@example.com',
        ]);

        User::factory()->create([
            'name' => 'Regular User',
            'email' => 'regular@example.com',
            'team_role' => null,
        ]);

        $this->get(route('super-admin.team'))
            ->assertOk()
            ->assertSee('Zara Root')
            ->assertSee('Alpha Group')
            ->assertSee('2 total')
            ->assertDontSee('Regular User')
            ->assertSee(route('super-admin.team.create'))
            ->assertSee(route('super-admin.team.edit', $root))
            ->assertSee(route('super-admin.team.edit', $group));

        $this->get(route('super-admin.team', ['tab' => 'root']))
            ->assertOk()
            ->assertSee('Zara Root')
            ->assertDontSee('Alpha Group');

        $this->get(route('super-admin.team', ['tab' => 'group']))
            ->assertOk()
            ->assertSee('Alpha Group')
            ->assertSee('2 schools')
            ->assertDontSee('Zara Root');

        $this->get(route('super-admin.team', ['q' => 'ALPHA']))
            ->assertOk()
            ->assertSee('Alpha Group')
            ->assertDontSee('Zara Root');

        $this->get(route('super-admin.team', ['sort' => 'az']))
            ->assertOk()
            ->assertSeeInOrder(['Alpha Group', 'Zara Root']);
    }

    public function test_can_create_root_and_group_team_members(): void
    {
        $this->actingAs(User::factory()->rootAdmin()->create());

        $this->post(route('super-admin.team.store'), [
            'name' => 'Platform Owner',
            'email' => 'Owner@Example.com',
            'password' => 'SecurePass1',
            'role' => 'root',
            'assigned_schools' => ['Sunrise Public School'],
        ])->assertRedirect(route('super-admin.team'))
            ->assertSessionHas('status', 'Account created for Platform Owner.');

        $root = User::query()->where('email', 'owner@example.com')->firstOrFail();
        $this->assertSame('root', $root->team_role);
        $this->assertSame([], $root->assigned_schools);
        $this->assertTrue(Hash::check('SecurePass1', $root->password));

        $this->post(route('super-admin.team.store'), [
            'name' => 'Branch Lead',
            'email' => 'branch@example.com',
            'password' => 'BranchPass9',
            'role' => 'group',
            'assigned_schools' => ['Sunrise Public School', 'Green Valley Academy'],
        ])->assertRedirect(route('super-admin.team'))
            ->assertSessionHas('status', 'Account created for Branch Lead.');

        $group = User::query()->where('email', 'branch@example.com')->firstOrFail();
        $this->assertSame('group', $group->team_role);
        $this->assertSame(['Sunrise Public School', 'Green Valley Academy'], $group->assigned_schools);
    }

    public function test_validation_rejects_weak_password_duplicate_email_or_missing_group_schools(): void
    {
        $admin = User::factory()->rootAdmin()->create(['email' => 'taken@example.com']);
        $this->actingAs($admin);

        $this->post(route('super-admin.team.store'), [
            'name' => 'Invalid Member',
            'email' => 'taken@example.com',
            'password' => 'weakpass',
            'role' => 'group',
            'assigned_schools' => [],
        ])->assertSessionHasErrors(['email', 'password', 'assigned_schools']);
    }

    public function test_can_edit_and_update_team_member_with_optional_password(): void
    {
        $admin = User::factory()->rootAdmin()->create();
        $this->actingAs($admin);
        $member = User::factory()->rootAdmin()->create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
            'password' => Hash::make('Original1'),
        ]);

        $this->get(route('super-admin.team.edit', $member))
            ->assertOk()
            ->assertSee('Edit Superadmin Team Member')
            ->assertSee('Old Name');

        $this->put(route('super-admin.team.update', $member), [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'password' => '',
            'role' => 'group',
            'assigned_schools' => ['Kore School'],
        ])->assertRedirect(route('super-admin.team'))
            ->assertSessionHas('status', 'Account updated for Updated Name.');

        $member->refresh();
        $this->assertSame('Updated Name', $member->name);
        $this->assertSame('updated@example.com', $member->email);
        $this->assertSame('group', $member->team_role);
        $this->assertSame(['Kore School'], $member->assigned_schools);
        $this->assertTrue(Hash::check('Original1', $member->password));
    }

    public function test_cannot_delete_self_or_last_root_admin_and_can_delete_other_members(): void
    {
        $root = User::factory()->rootAdmin()->create(['name' => 'Only Root']);
        $group = User::factory()->groupAdmin()->create(['name' => 'Removable Group']);

        $this->actingAs($group)
            ->delete(route('super-admin.team.destroy', $root))
            ->assertRedirect(route('super-admin.team'))
            ->assertSessionHas('error', 'Cannot delete the last Root Superadmin.');

        $this->assertDatabaseHas('users', ['id' => $root->id]);

        $secondRoot = User::factory()->rootAdmin()->create(['name' => 'Second Root']);

        $this->actingAs($root)
            ->delete(route('super-admin.team.destroy', $root))
            ->assertRedirect(route('super-admin.team'))
            ->assertSessionHas('error', 'You cannot delete your own account.');

        $this->actingAs($root)
            ->delete(route('super-admin.team.destroy', $group))
            ->assertRedirect(route('super-admin.team'))
            ->assertSessionHas('status', 'Team member Removable Group deleted.');

        $this->assertDatabaseMissing('users', ['id' => $group->id]);
        $this->assertDatabaseHas('users', ['id' => $secondRoot->id]);
    }

    public function test_can_send_password_reset_for_team_member(): void
    {
        $member = User::factory()->rootAdmin()->create(['email' => 'resetme@example.com']);
        Notification::fake();
        $this->actingAs($member);

        $this->post(route('super-admin.team.password-reset', $member))
            ->assertRedirect(route('super-admin.team'))
            ->assertSessionHas('status', 'Password reset link prepared for resetme@example.com.');

        $this->assertDatabaseHas('password_reset_tokens', ['email' => 'resetme@example.com']);
    }

    public function test_team_member_seeder_is_idempotent(): void
    {
        $this->seed(TeamMemberSeeder::class);
        $count = User::query()->superAdminTeam()->count();
        $this->assertSame(7, $count);

        $this->seed(TeamMemberSeeder::class);
        $this->assertSame(7, User::query()->superAdminTeam()->count());
    }
}
