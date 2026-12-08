<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    /**
     * Seed default subscription plans idempotently.
     */
    public function run(): void
    {
        $plans = [
            [
                'slug' => 'basic-plan',
                'name' => 'Basic Plan',
                'billing_model' => 'per_student',
                'max_students' => 100,
                'included_students' => null,
                'storage_limit_mb' => 5120,
                'trial_days' => 0,
                'monthly_price' => 999.00,
                'yearly_price' => 9999.00,
                'unit_rate_monthly' => null,
                'unit_rate_yearly' => null,
                'allow_overage' => false,
                'addons' => ['whatsapp', 'online_exams'],
                'modules' => ['school_website', 'homework', 'library_management', 'communications'],
                'description' => 'Flexible per-student billing for growing schools.',
                'is_best_plan' => false,
                'is_popular' => false,
                'is_trial' => false,
                'is_public' => true,
            ],
            [
                'slug' => 'premium-plan',
                'name' => 'Premium Plan',
                'billing_model' => 'tiered',
                'max_students' => 500,
                'included_students' => null,
                'storage_limit_mb' => 20480,
                'trial_days' => 0,
                'monthly_price' => 2999.00,
                'yearly_price' => 29999.00,
                'unit_rate_monthly' => null,
                'unit_rate_yearly' => null,
                'allow_overage' => false,
                'addons' => ['whatsapp', 'priority_support', 'online_exams', 'seat_pack'],
                'modules' => [
                    'school_website',
                    'homework',
                    'library_management',
                    'transport',
                    'accounts_finance',
                    'online_examinations',
                    'communications',
                    'assessment',
                ],
                'description' => 'All-in-one tiered bucket with expandable seat packs.',
                'is_best_plan' => true,
                'is_popular' => true,
                'is_trial' => false,
                'is_public' => true,
            ],
            [
                'slug' => 'enterprise-plan',
                'name' => 'Enterprise Plan',
                'billing_model' => 'hybrid',
                'max_students' => 2000,
                'included_students' => 100,
                'storage_limit_mb' => 51200,
                'trial_days' => 0,
                'monthly_price' => 7999.00,
                'yearly_price' => 79999.00,
                'unit_rate_monthly' => 50.00,
                'unit_rate_yearly' => 500.00,
                'allow_overage' => false,
                'addons' => ['whatsapp', 'priority_support', 'online_exams', 'transport', 'accounts_finance', 'hostel'],
                'modules' => array_column(SubscriptionPlan::moduleOptions(), 'key'),
                'description' => 'Full platform suite with included student bucket and per-student scaling.',
                'is_best_plan' => false,
                'is_popular' => false,
                'is_trial' => false,
                'is_public' => true,
            ],
            [
                'slug' => 'free-trial',
                'name' => 'Free Trial',
                'billing_model' => 'flat',
                'max_students' => 50,
                'included_students' => null,
                'storage_limit_mb' => 2048,
                'trial_days' => 14,
                'monthly_price' => 0.00,
                'yearly_price' => 0.00,
                'unit_rate_monthly' => null,
                'unit_rate_yearly' => null,
                'allow_overage' => false,
                'addons' => [],
                'modules' => ['school_website', 'homework', 'communications'],
                'description' => '14-day evaluation plan for new schools.',
                'is_best_plan' => false,
                'is_popular' => false,
                'is_trial' => true,
                'is_public' => false,
            ],
        ];

        foreach ($plans as $plan) {
            SubscriptionPlan::query()->updateOrCreate(
                ['slug' => $plan['slug']],
                $plan
            );
        }
    }
}
