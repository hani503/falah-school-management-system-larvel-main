<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'billing_model',
        'max_students',
        'included_students',
        'storage_limit_mb',
        'trial_days',
        'monthly_price',
        'yearly_price',
        'unit_rate_monthly',
        'unit_rate_yearly',
        'allow_overage',
        'addons',
        'modules',
        'description',
        'is_best_plan',
        'is_popular',
        'is_trial',
        'is_public',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'max_students' => 'integer',
            'included_students' => 'integer',
            'storage_limit_mb' => 'integer',
            'trial_days' => 'integer',
            'monthly_price' => 'decimal:2',
            'yearly_price' => 'decimal:2',
            'unit_rate_monthly' => 'decimal:2',
            'unit_rate_yearly' => 'decimal:2',
            'allow_overage' => 'boolean',
            'addons' => 'array',
            'modules' => 'array',
            'is_best_plan' => 'boolean',
            'is_popular' => 'boolean',
            'is_trial' => 'boolean',
            'is_public' => 'boolean',
        ];
    }

    public function isPaid(): bool
    {
        return $this->billing_model !== 'trial' && ! $this->is_trial;
    }
}
