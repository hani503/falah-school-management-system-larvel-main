<?php

namespace Tests\Feature;

use App\Models\School;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_school_admin_can_update_profile_and_school_contact_details(): void
    {
        $admin = User::factory()->create([
            'name' => 'Original Admin',
            'email' => 'original@example.com',
        ]);
        $school = School::factory()->create([
            'admin_user_id' => $admin->id,
            'admin_name' => $admin->name,
            'admin_email' => $admin->email,
        ]);

        $this->actingAs($admin)
            ->put(route('school-manager.profile.update'), [
                'name' => 'Updated Admin',
                'email' => 'UPDATED@example.com',
                'phone_number' => '+92 300 1234567',
                'timezone' => 'Asia/Karachi',
                'bio' => 'School administrator',
            ])
            ->assertRedirect(route('school-manager.profile'))
            ->assertSessionHas('status', 'Your profile has been updated.');

        $admin->refresh();
        $school->refresh();
        $this->assertSame('Updated Admin', $admin->name);
        $this->assertSame('updated@example.com', $admin->email);
        $this->assertSame('Asia/Karachi', $admin->timezone);
        $this->assertSame('School administrator', $admin->bio);
        $this->assertSame($admin->name, $school->admin_name);
        $this->assertSame($admin->email, $school->admin_email);
        $this->assertSame($admin->phone_number, $school->admin_phone);
    }

    public function test_school_admin_can_change_password_after_providing_current_password(): void
    {
        $admin = User::factory()->create();
        School::factory()->create([
            'admin_user_id' => $admin->id,
            'admin_email' => $admin->email,
        ]);

        $this->actingAs($admin)
            ->put(route('school-manager.profile.password'), [
                'current_password' => 'password',
                'password' => 'NewPassword9',
                'password_confirmation' => 'NewPassword9',
            ])
            ->assertRedirect(route('school-manager.profile'))
            ->assertSessionHas('status', 'Your password has been changed.');

        $this->assertTrue(Hash::check('NewPassword9', $admin->fresh()->password));

        $this->put(route('school-manager.profile.password'), [
            'current_password' => 'incorrect',
            'password' => 'AnotherPass2',
            'password_confirmation' => 'AnotherPass2',
        ])->assertSessionHasErrors('current_password');
    }

    public function test_super_admin_can_sign_in_and_update_own_profile(): void
    {
        $admin = User::factory()->rootAdmin()->create([
            'name' => 'Platform Owner',
            'email' => 'owner@example.com',
            'password' => 'SecurePass1',
        ]);

        $this->get(route('super-admin.profile'))
            ->assertRedirect(route('super-admin.login'));

        $this->post(route('super-admin.login.submit'), [
            'email' => $admin->email,
            'password' => 'SecurePass1',
        ])->assertRedirect(route('super-admin.profile'));

        $this->get(route('super-admin.profile'))
            ->assertOk()
            ->assertSee($admin->name)
            ->assertSee('Account details');

        $this->put(route('super-admin.profile.update'), [
            'name' => 'Updated Platform Owner',
            'email' => 'updated-owner@example.com',
            'phone_number' => '+1 603 555 0199',
            'timezone' => 'UTC',
            'bio' => 'Platform operations',
        ])->assertRedirect(route('super-admin.profile'));

        $this->assertSame('Updated Platform Owner', $admin->fresh()->name);
        $this->assertSame('updated-owner@example.com', $admin->fresh()->email);
    }

    public function test_non_super_admin_cannot_sign_in_to_super_admin_profile(): void
    {
        $user = User::factory()->create([
            'email' => 'user@example.com',
            'password' => 'SecurePass1',
        ]);

        $this->post(route('super-admin.login.submit'), [
            'email' => $user->email,
            'password' => 'SecurePass1',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
