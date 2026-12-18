<?php

namespace Tests\Feature;

use App\Models\School;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Database\Seeders\SchoolSeeder;
use Database\Seeders\SubscriptionPlanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->rootAdmin()->create());
    }

    public function test_schools_index_renders_database_records_and_filters(): void
    {
        $basicPlan = SubscriptionPlan::factory()->create(['name' => 'Basic Plan']);
        $enterprisePlan = SubscriptionPlan::factory()->create(['name' => 'Enterprise Plan']);

        $activeSchool = School::factory()->create([
            'name' => 'Alpha Academy',
            'admin_email' => 'alpha@school.edu',
            'subscription_plan_id' => $basicPlan->id,
            'plan_name' => $basicPlan->name,
            'status' => 'active',
            'db_rows' => 1200,
            'registered_at' => now()->subDays(5)->toDateString(),
        ]);

        $suspendedSchool = School::factory()->create([
            'name' => 'Zulu Institute',
            'admin_email' => 'zulu@school.edu',
            'subscription_plan_id' => $enterprisePlan->id,
            'plan_name' => $enterprisePlan->name,
            'status' => 'suspended',
            'db_rows' => 5000,
            'registered_at' => now()->subDays(60)->toDateString(),
        ]);

        $this->get(route('super-admin.schools'))
            ->assertOk()
            ->assertSee('Alpha Academy')
            ->assertSee('Zulu Institute')
            ->assertSee('2 total')
            ->assertSee(route('super-admin.schools.create'))
            ->assertSee(route('super-admin.schools.edit', $activeSchool))
            ->assertSee(route('super-admin.schools.analytics', $activeSchool))
            ->assertSee(route('super-admin.schools.backups', $activeSchool))
            ->assertSee(route('super-admin.schools.dashboard', $activeSchool))
            ->assertSee(route('schools.public', $activeSchool->slug));

        $this->get(route('super-admin.schools', ['tab' => 'active']))
            ->assertOk()
            ->assertSee('Alpha Academy')
            ->assertDontSee('Zulu Institute');

        $this->get(route('super-admin.schools', ['tab' => 'suspended']))
            ->assertOk()
            ->assertSee('Zulu Institute')
            ->assertDontSee('Alpha Academy');

        $this->get(route('super-admin.schools', ['q' => 'ALPHA']))
            ->assertOk()
            ->assertSee('Alpha Academy')
            ->assertDontSee('Zulu Institute');

        $this->get(route('super-admin.schools', ['plan' => 'Enterprise Plan']))
            ->assertOk()
            ->assertSee('Zulu Institute')
            ->assertDontSee('Alpha Academy');

        $this->get(route('super-admin.schools', ['reg' => '30']))
            ->assertOk()
            ->assertSee('Alpha Academy')
            ->assertDontSee('Zulu Institute');

        $this->get(route('super-admin.schools', ['sort' => 'rows']))
            ->assertOk()
            ->assertSeeInOrder(['Zulu Institute', 'Alpha Academy']);
    }

    public function test_can_create_school_and_provision_admin_user_with_plan_expiry(): void
    {
        $plan = SubscriptionPlan::factory()->create([
            'name' => 'Growth Plan',
            'is_trial' => false,
            'monthly_price' => 2500,
            'yearly_price' => 25000,
        ]);

        $this->post(route('super-admin.schools.store'), [
            'name' => 'Crescent Public School',
            'admin_name' => 'Amina Khan',
            'admin_email' => 'Amina@Crescent.edu',
            'admin_phone' => '+92 300 9876543',
            'subscription_plan_id' => $plan->id,
            'billing_period' => 'yearly',
            'onboarding_template' => 'Cambridge (IGCSE / A-Level)',
            'payment_status' => 'part',
            'amount_received' => '10000.00',
            'payment_method' => 'Bank transfer',
        ])->assertRedirect(route('super-admin.schools'))
            ->assertSessionHas('status', 'School "Crescent Public School" created. Copy the admin password setup link below and share it with amina@crescent.edu.')
            ->assertSessionHas('admin_setup_link');

        $school = School::query()->where('name', 'Crescent Public School')->firstOrFail();
        $this->assertSame($plan->id, $school->subscription_plan_id);
        $this->assertSame('Growth Plan', $school->plan_name);
        $this->assertSame('active', $school->status);
        $this->assertSame('yearly', $school->billing_period);
        $this->assertSame('part', $school->payment_status);
        $this->assertSame('10000.00', $school->amount_received);
        $this->assertSame(now()->addYear()->toDateString(), $school->subscription_expires_at->toDateString());

        $adminUser = User::query()->where('email', 'amina@crescent.edu')->first();
        $this->assertNotNull($adminUser);
        $this->assertSame($adminUser->id, $school->admin_user_id);
        $this->assertSame('+92 300 9876543', $adminUser->phone_number);
        $this->assertDatabaseHas('password_reset_tokens', ['email' => $adminUser->email]);

        $setupLink = session('admin_setup_link');
        $this->assertIsString($setupLink);
        $this->assertStringContainsString('/reset-password/', $setupLink);
        parse_str(parse_url($setupLink, PHP_URL_QUERY) ?? '', $setupLinkQuery);

        $this->post(route('password.update'), [
            'token' => basename(parse_url($setupLink, PHP_URL_PATH)),
            'email' => $setupLinkQuery['email'] ?? '',
            'password' => 'SchoolAdminPass9',
            'password_confirmation' => 'SchoolAdminPass9',
        ])->assertRedirect(route('school-admin.login'));

        $this->post(route('school-admin.login.submit'), [
            'email' => $adminUser->email,
            'password' => 'SchoolAdminPass9',
        ])->assertRedirect(route('school-manager.dashboard'));
    }

    public function test_school_admin_can_sign_in_to_own_dashboard_but_other_users_cannot_access_it(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@crescent.edu',
            'password' => 'password',
        ]);
        $school = School::factory()->create([
            'name' => 'Crescent Public School',
            'admin_name' => 'Amina Khan',
            'admin_email' => $admin->email,
            'admin_user_id' => $admin->id,
        ]);

        $this->post(route('super-admin.logout'))
            ->assertRedirect(route('super-admin.login'));

        $this->get(route('school-manager.dashboard'))
            ->assertRedirect(route('school-admin.login'));

        $this->actingAs(User::factory()->create())
            ->get(route('school-manager.dashboard'))
            ->assertForbidden();

        $this->post(route('school-admin.login.submit'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('school-manager.dashboard'));

        $this->get(route('school-manager.dashboard'))
            ->assertOk()
            ->assertSee($school->name)
            ->assertSee($school->admin_email);
    }

    public function test_super_admin_school_console_requires_a_super_admin_login(): void
    {
        $this->post(route('super-admin.logout'));

        $this->get(route('super-admin.schools'))
            ->assertRedirect(route('super-admin.login'));
    }

    public function test_super_admin_can_open_a_school_specific_dashboard_preview(): void
    {
        $school = School::factory()->create([
            'name' => 'Crescent Public School',
            'admin_email' => 'admin@crescent.edu',
        ]);

        $this->get(route('super-admin.schools.dashboard', $school))
            ->assertOk()
            ->assertSee('Super-admin preview')
            ->assertSee($school->name)
            ->assertSee(route('super-admin.schools.edit', $school));
    }

    public function test_active_school_has_a_public_website_and_inactive_school_is_hidden(): void
    {
        $activeSchool = School::factory()->create([
            'name' => 'Sunrise Public School',
            'slug' => 'sunrise-public-school',
            'admin_email' => 'admin@sunrise.edu',
            'admin_phone' => '+92 300 5550102',
            'status' => 'active',
        ]);
        $inactiveSchool = School::factory()->create([
            'status' => 'inactive',
        ]);

        $this->post(route('super-admin.logout'));

        $this->get(route('schools.public', $activeSchool->slug))
            ->assertOk()
            ->assertSee('Sunrise Public School')
            ->assertSee('admin@sunrise.edu')
            ->assertSee('+92 300 5550102');

        $this->get(route('schools.public', $inactiveSchool->slug))
            ->assertNotFound();
    }

    public function test_validation_rejects_missing_plan_or_partial_payment_amount(): void
    {
        $this->post(route('super-admin.schools.store'), [
            'name' => 'Incomplete School',
            'admin_name' => 'Test Admin',
            'admin_email' => 'not-an-email',
            'billing_period' => 'monthly',
            'payment_status' => 'part',
        ])->assertSessionHasErrors(['admin_email', 'subscription_plan_id', 'amount_received']);
    }

    public function test_can_edit_update_security_reset_view_analytics_backups_and_terminate_school(): void
    {
        $oldPlan = SubscriptionPlan::factory()->create(['name' => 'Starter']);
        $newPlan = SubscriptionPlan::factory()->create(['name' => 'Enterprise']);

        $school = School::factory()->create([
            'name' => 'Beacon Academy',
            'admin_email' => 'beacon@school.edu',
            'subscription_plan_id' => $oldPlan->id,
            'plan_name' => $oldPlan->name,
            'status' => 'active',
        ]);

        $this->get(route('super-admin.schools.edit', $school))
            ->assertOk()
            ->assertSee('Edit School')
            ->assertSee('Beacon Academy');

        $this->put(route('super-admin.schools.update', $school), [
            'name' => 'Beacon International',
            'admin_name' => 'Updated Principal',
            'admin_email' => 'principal@beacon.edu',
            'admin_phone' => '+92 321 1112233',
            'subscription_plan_id' => $newPlan->id,
            'billing_period' => 'monthly',
            'subscription_expires_at' => '2027-06-30',
            'status' => 'expiring',
            'custom_domain' => 'portal.beacon.edu',
            'payment_status' => 'paid',
            'payment_method' => 'Card',
        ])->assertRedirect(route('super-admin.schools'))
            ->assertSessionHas('status', 'School "Beacon International" updated successfully.');

        $school->refresh();
        $this->assertSame('Beacon International', $school->name);
        $this->assertSame('Enterprise', $school->plan_name);
        $this->assertSame('expiring', $school->status);
        $this->assertSame('portal.beacon.edu', $school->custom_domain);
        $this->assertSame('2027-06-30', $school->subscription_expires_at->toDateString());

        $this->get(route('super-admin.schools.analytics', $school))
            ->assertOk()
            ->assertSee('Beacon International')
            ->assertSee('Enterprise');

        $this->get(route('super-admin.schools.backups', $school))
            ->assertOk()
            ->assertSee('Beacon International')
            ->assertSee("school_{$school->id}/");

        $this->post(route('super-admin.schools.security-reset', $school))
            ->assertRedirect(route('super-admin.schools'))
            ->assertSessionHas('status', 'Copy the password setup link below and share it privately with principal@beacon.edu.')
            ->assertSessionHas('admin_setup_link');

        $this->assertDatabaseHas('password_reset_tokens', ['email' => 'principal@beacon.edu']);

        $this->delete(route('super-admin.schools.destroy', $school))
            ->assertRedirect(route('super-admin.schools'))
            ->assertSessionHas('status', 'School "Beacon International" terminated.');

        $this->assertDatabaseMissing('schools', ['id' => $school->id]);
    }

    public function test_school_seeder_is_idempotent_and_feeds_team_school_picker(): void
    {
        $this->seed(SubscriptionPlanSeeder::class);
        $this->seed(SchoolSeeder::class);

        $count = School::query()->count();
        $this->assertSame(13, $count);

        $this->seed(SchoolSeeder::class);
        $this->assertSame(13, School::query()->count());

        $this->assertContains('YUG INTERNATIONAL SCHOOL', User::availableTeamSchools());
    }
}
