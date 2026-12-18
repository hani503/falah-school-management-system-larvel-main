<?php

namespace Tests\Feature;

use App\Models\SubscriptionPlan;
use App\Models\User;
use Database\Seeders\SubscriptionPlanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionPlanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->rootAdmin()->create());
    }

    public function test_super_admin_plans_index_renders_database_plans_and_filters(): void
    {
        $paid = SubscriptionPlan::factory()->create([
            'name' => 'Alpha Growth',
            'billing_model' => 'flat',
            'monthly_price' => 2500,
            'yearly_price' => 25000,
            'is_popular' => true,
            'is_public' => true,
            'is_trial' => false,
        ]);

        $trial = SubscriptionPlan::factory()->create([
            'name' => 'Starter Trial',
            'billing_model' => 'flat',
            'monthly_price' => 0,
            'yearly_price' => 0,
            'trial_days' => 14,
            'is_trial' => true,
            'is_public' => false,
        ]);

        $response = $this->get(route('super-admin.plans'));
        $response->assertOk()
            ->assertSee('Alpha Growth')
            ->assertSee('Starter Trial')
            ->assertSee('2 total')
            ->assertSee(route('super-admin.plans.create'))
            ->assertSee(route('super-admin.plans.edit', $paid))
            ->assertSee(route('super-admin.plans.destroy', $paid));

        $this->get(route('super-admin.plans', ['tab' => 'paid']))
            ->assertOk()
            ->assertSee('Alpha Growth')
            ->assertDontSee('Starter Trial');

        $this->get(route('super-admin.plans', ['tab' => 'trial']))
            ->assertOk()
            ->assertSee('Starter Trial')
            ->assertDontSee('Alpha Growth');

        $this->get(route('super-admin.plans', ['tab' => 'popular']))
            ->assertOk()
            ->assertSee('Alpha Growth')
            ->assertDontSee('Starter Trial');

        $this->get(route('super-admin.plans', ['tab' => 'private']))
            ->assertOk()
            ->assertSee('Starter Trial')
            ->assertDontSee('Alpha Growth');

        $this->get(route('super-admin.plans', ['q' => 'alpha']))
            ->assertOk()
            ->assertSee('Alpha Growth')
            ->assertDontSee('Starter Trial');

        $this->get(route('super-admin.plans', ['sort' => 'price']))
            ->assertOk()
            ->assertSeeInOrder(['Starter Trial', 'Alpha Growth']);
    }

    public function test_can_create_flat_plan_with_overage_addons_and_modules(): void
    {
        $response = $this->post(route('super-admin.plans.store'), [
            'name' => 'School Standard',
            'billing_model' => 'flat',
            'max_students' => 300,
            'storage_limit_mb' => 4096,
            'monthly_price' => 1500,
            'yearly_price' => 15000,
            'allow_overage' => '1',
            'addons' => ['whatsapp', 'online_exams'],
            'modules' => ['school_website', 'homework'],
            'description' => 'Standard flat plan',
            'is_best_plan' => '1',
            'is_popular' => '0',
            'is_trial' => '0',
            'is_public' => '1',
        ]);

        $response->assertRedirect(route('super-admin.plans'))
            ->assertSessionHas('status', 'Subscription plan created successfully.');

        $plan = SubscriptionPlan::query()->where('name', 'School Standard')->firstOrFail();

        $this->assertSame('flat', $plan->billing_model);
        $this->assertSame(300, $plan->max_students);
        $this->assertNull($plan->included_students);
        $this->assertTrue($plan->allow_overage);
        $this->assertTrue($plan->is_best_plan);
        $this->assertFalse($plan->is_popular);
        $this->assertFalse($plan->is_trial);
        $this->assertTrue($plan->is_public);
        $this->assertSame(0, $plan->trial_days);
        $this->assertSame(['whatsapp', 'online_exams'], $plan->addons);
        $this->assertSame(['school_website', 'homework'], $plan->modules);
    }

    public function test_can_create_per_student_plan_without_max_students_ceiling(): void
    {
        $response = $this->post(route('super-admin.plans.store'), [
            'name' => 'Pay As You Grow',
            'billing_model' => 'per_student',
            'max_students' => null,
            'storage_limit_mb' => 10240,
            'monthly_price' => 25.50,
            'yearly_price' => 250.00,
            'allow_overage' => '1',
            'is_public' => '1',
        ]);

        $response->assertRedirect(route('super-admin.plans'));

        $plan = SubscriptionPlan::query()->where('name', 'Pay As You Grow')->firstOrFail();

        $this->assertSame('per_student', $plan->billing_model);
        $this->assertNull($plan->max_students);
        $this->assertFalse($plan->allow_overage);
        $this->assertSame('25.50', $plan->monthly_price);
    }

    public function test_can_create_hybrid_and_trial_plans(): void
    {
        $this->post(route('super-admin.plans.store'), [
            'name' => 'Hybrid Scale',
            'billing_model' => 'hybrid',
            'included_students' => 150,
            'max_students' => 1000,
            'storage_limit_mb' => 20480,
            'monthly_price' => 4500,
            'yearly_price' => 45000,
            'unit_rate_monthly' => 20,
            'unit_rate_yearly' => 200,
            'is_public' => '1',
        ])->assertRedirect(route('super-admin.plans'));

        $hybrid = SubscriptionPlan::query()->where('name', 'Hybrid Scale')->firstOrFail();
        $this->assertSame(150, $hybrid->included_students);
        $this->assertSame(1000, $hybrid->max_students);
        $this->assertSame('20.00', $hybrid->unit_rate_monthly);
        $this->assertSame('200.00', $hybrid->unit_rate_yearly);

        $this->post(route('super-admin.plans.store'), [
            'name' => 'Free 21 Day Trial',
            'billing_model' => 'flat',
            'max_students' => 40,
            'storage_limit_mb' => 1024,
            'trial_days' => 21,
            'monthly_price' => 999,
            'yearly_price' => 9999,
            'allow_overage' => '1',
            'is_trial' => '1',
            'is_public' => '0',
        ])->assertRedirect(route('super-admin.plans'));

        $trial = SubscriptionPlan::query()->where('name', 'Free 21 Day Trial')->firstOrFail();
        $this->assertTrue($trial->is_trial);
        $this->assertSame(21, $trial->trial_days);
        $this->assertSame('0.00', $trial->monthly_price);
        $this->assertSame('0.00', $trial->yearly_price);
        $this->assertFalse($trial->allow_overage);
        $this->assertFalse($trial->is_public);
    }

    public function test_validation_rejects_missing_billing_model_requirements(): void
    {
        $this->post(route('super-admin.plans.store'), [
            'name' => 'Invalid Hybrid',
            'billing_model' => 'hybrid',
            'storage_limit_mb' => 1024,
            'monthly_price' => 1000,
            'yearly_price' => 10000,
        ])->assertSessionHasErrors(['included_students', 'unit_rate_monthly', 'unit_rate_yearly']);

        $this->post(route('super-admin.plans.store'), [
            'name' => 'Invalid Trial',
            'billing_model' => 'flat',
            'max_students' => 50,
            'storage_limit_mb' => 1024,
            'is_trial' => '1',
        ])->assertSessionHasErrors(['trial_days']);
    }

    public function test_can_edit_update_and_delete_plan(): void
    {
        $plan = SubscriptionPlan::factory()->create([
            'name' => 'Old Plan',
            'billing_model' => 'flat',
            'max_students' => 100,
            'addons' => ['whatsapp'],
            'modules' => ['homework'],
        ]);

        $this->get(route('super-admin.plans.edit', $plan))
            ->assertOk()
            ->assertSee('Edit Subscription Plan')
            ->assertSee('Old Plan');

        $oldSlug = $plan->slug;

        $this->put(route('super-admin.plans.update', $plan), [
            'name' => 'Updated Tiered Plan',
            'billing_model' => 'tiered',
            'max_students' => 400,
            'storage_limit_mb' => 8192,
            'monthly_price' => 3200,
            'yearly_price' => 32000,
            'addons' => [],
            'modules' => [],
            'is_popular' => '1',
            'is_public' => '1',
        ])->assertRedirect(route('super-admin.plans'))
            ->assertSessionHas('status', 'Subscription plan updated successfully.');

        $plan->refresh();

        $this->assertSame('Updated Tiered Plan', $plan->name);
        $this->assertNotSame($oldSlug, $plan->slug);
        $this->assertSame('tiered', $plan->billing_model);
        $this->assertSame(400, $plan->max_students);
        $this->assertSame([], $plan->addons);
        $this->assertSame([], $plan->modules);
        $this->assertTrue($plan->is_popular);

        $this->delete(route('super-admin.plans.destroy', $plan))
            ->assertRedirect(route('super-admin.plans'))
            ->assertSessionHas('status', 'Subscription plan deleted successfully.');

        $this->assertDatabaseMissing('subscription_plans', ['id' => $plan->id]);
    }

    public function test_admin_subscription_plans_route_requires_auth_and_is_view_only(): void
    {
        SubscriptionPlan::factory()->create(['name' => 'Visible Plan']);

        auth()->logout();
        $this->getJson(route('admin.subscription-plans.index'))
            ->assertUnauthorized();

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.subscription-plans.index'))
            ->assertOk()
            ->assertSee('Visible Plan')
            ->assertSee('View only')
            ->assertDontSee('Delete');
    }

    public function test_subscription_plan_seeder_is_idempotent(): void
    {
        $this->seed(SubscriptionPlanSeeder::class);
        $this->assertSame(4, SubscriptionPlan::query()->count());

        $this->seed(SubscriptionPlanSeeder::class);
        $this->assertSame(4, SubscriptionPlan::query()->count());
    }
}
