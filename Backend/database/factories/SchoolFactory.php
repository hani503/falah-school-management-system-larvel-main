<?php

namespace Database\Factories;

use App\Models\School;
use App\Models\SubscriptionPlan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<School>
 */
class SchoolFactory extends Factory
{
    protected $model = School::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->company().' School';

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(5)),
            'admin_user_id' => null,
            'admin_name' => fake()->name(),
            'admin_email' => fake()->unique()->safeEmail(),
            'admin_phone' => '+92 300 1234567',
            'subscription_plan_id' => SubscriptionPlan::factory(),
            'plan_name' => 'Basic Plan',
            'billing_period' => 'monthly',
            'status' => 'active',
            'onboarding_template' => null,
            'payment_status' => 'paid',
            'amount_received' => null,
            'payment_method' => 'Bank transfer',
            'custom_domain' => null,
            'db_rows' => fake()->numberBetween(200, 15000),
            'registered_at' => now()->subDays(15)->toDateString(),
            'subscription_expires_at' => now()->addMonths(6)->toDateString(),
        ];
    }
}
