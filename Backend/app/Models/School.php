<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class School extends Model
{
    use HasFactory;

    /**
     * Supported school lifecycle statuses.
     *
     * @var list<string>
     */
    public const STATUSES = ['active', 'inactive', 'suspended', 'expiring'];

    /**
     * Supported initial billing periods.
     *
     * @var list<string>
     */
    public const BILLING_PERIODS = ['monthly', 'yearly'];

    /**
     * Supported billing/payment recording states.
     *
     * @var list<string>
     */
    public const PAYMENT_STATUSES = ['paid', 'part', 'unpaid', 'free', 'none'];

    /**
     * @var list<string>
     */
    public const PAYMENT_METHODS = ['Bank transfer', 'UPI', 'Cash', 'Card', 'Cheque'];

    /**
     * @var list<string>
     */
    public const ONBOARDING_TEMPLATES = [
        'CBSE (K–12, India)',
        'ICSE / ISC',
        'State Board',
        'IB (International Baccalaureate)',
        'Cambridge (IGCSE / A-Level)',
    ];

    protected $fillable = [
        'name',
        'slug',
        'admin_user_id',
        'admin_name',
        'admin_email',
        'admin_phone',
        'subscription_plan_id',
        'plan_name',
        'billing_period',
        'status',
        'onboarding_template',
        'payment_status',
        'amount_received',
        'payment_method',
        'custom_domain',
        'website_config',
        'db_rows',
        'registered_at',
        'subscription_expires_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount_received' => 'decimal:2',
            'db_rows' => 'integer',
            'registered_at' => 'date',
            'subscription_expires_at' => 'date',
            'website_config' => 'array',
        ];
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id');
    }

    public function adminUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_user_id');
    }

    public function resolvedPlanName(): string
    {
        return $this->plan?->name ?? $this->plan_name;
    }

    /**
     * Payment option metadata for school provisioning/editing forms.
     *
     * @return list<array{key: string, label: string, description: string}>
     */
    public static function paymentOptions(): array
    {
        return [
            ['key' => 'paid', 'label' => 'Paid in full', 'description' => 'Money already received for this period.'],
            ['key' => 'part', 'label' => 'Part paid', 'description' => 'Some received; the rest stays due on the invoice.'],
            ['key' => 'unpaid', 'label' => 'Not paid yet', 'description' => 'Invoice now, collect later. The school still goes live.'],
            ['key' => 'free', 'label' => 'Complimentary (free)', 'description' => 'Free. A PKR 0 invoice is kept so there is a record.'],
            ['key' => 'none', 'label' => "Don't bill now", 'description' => 'No invoice now. You can bill later from Billing → Invoices.'],
        ];
    }
}
