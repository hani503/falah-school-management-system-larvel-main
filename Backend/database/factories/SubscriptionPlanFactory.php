<?php

namespace Database\Factories;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<SubscriptionPlan>
 */
class SubscriptionPlanFactory extends Factory
{
    protected $model = SubscriptionPlan::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true).' Plan';

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(6)),
            'billing_model' => 'flat',
            'max_students' => 250,
            'included_students' => null,
            'storage_limit_mb' => 5120,
            'trial_days' => 0,
            'monthly_price' => 1999.00,
            'yearly_price' => 19999.00,
            'unit_rate_monthly' => null,
            'unit_rate_yearly' => null,
            'allow_overage' => false,
            'addons' => ['whatsapp'],
            'modules' => ['school_website', 'homework', 'library_management'],
            'description' => fake()->sentence(),
            'is_best_plan' => false,
            'is_popular' => false,
            'is_trial' => false,
            'is_public' => true,
        ];
    }
}
