<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    use HasFactory;

    /**
     * Supported billing models for subscription plans.
     *
     * @var list<string>
     */
    public const BILLING_MODELS = ['flat', 'per_student', 'tiered', 'hybrid'];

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

    /**
     * Available add-ons that can be offered on a subscription plan.
     *
     * @return list<array{key: string, name: string, type: string, monthly: int, yearly: int}>
     */
    public static function addonOptions(): array
    {
        return [
            ['key' => 'whatsapp', 'name' => 'WhatsApp Channel', 'type' => 'Channel', 'monthly' => 299, 'yearly' => 2990],
            ['key' => 'priority_support', 'name' => 'Priority Support', 'type' => 'Flat', 'monthly' => 999, 'yearly' => 9990],
            ['key' => 'online_exams', 'name' => 'Online Exams Module', 'type' => 'Module', 'monthly' => 399, 'yearly' => 3990],
            ['key' => 'transport', 'name' => 'Transport Module', 'type' => 'Module', 'monthly' => 499, 'yearly' => 4990],
            ['key' => 'accounts_finance', 'name' => 'Accounts & Finance (accounts) Module', 'type' => 'Module', 'monthly' => 99, 'yearly' => 990],
            ['key' => 'hostel', 'name' => 'Hostel', 'type' => 'Module', 'monthly' => 500, 'yearly' => 6000],
            ['key' => 'seat_pack', 'name' => 'Seat Pack - 100 students', 'type' => 'Seats', 'monthly' => 500, 'yearly' => 5000],
            ['key' => 'study_center', 'name' => 'Study Center', 'type' => 'Module', 'monthly' => 50, 'yearly' => 500],
        ];
    }

    /**
     * @return list<string>
     */
    public static function addonKeys(): array
    {
        return array_column(self::addonOptions(), 'key');
    }

    /**
     * Available modules that can be included in a subscription plan.
     *
     * @return list<array{key: string, label: string, icon: string}>
     */
    public static function moduleOptions(): array
    {
        return [
            ['key' => 'school_website', 'label' => 'School Website', 'icon' => 'globe2'],
            ['key' => 'homework', 'label' => 'Homework', 'icon' => 'pencil-square'],
            ['key' => 'library_management', 'label' => 'Library Management', 'icon' => 'book-half'],
            ['key' => 'transport', 'label' => 'Transport', 'icon' => 'bus-front-fill'],
            ['key' => 'hostel', 'label' => 'Hostel', 'icon' => 'building'],
            ['key' => 'inventory', 'label' => 'Inventory', 'icon' => 'boxes'],
            ['key' => 'asset_management', 'label' => 'Asset Management', 'icon' => 'gem'],
            ['key' => 'ai_assistant', 'label' => 'AI Assistant & Analytics', 'icon' => 'robot'],
            ['key' => 'knowledge_base', 'label' => 'Knowledge Base & Chatbot', 'icon' => 'chat-square-text-fill'],
            ['key' => 'study_center', 'label' => 'Study Center', 'icon' => 'laptop'],
            ['key' => 'live_classes', 'label' => 'Live Classes', 'icon' => 'camera-video-fill'],
            ['key' => 'accounts_finance', 'label' => 'Accounts & Finance', 'icon' => 'calculator-fill'],
            ['key' => 'front_office', 'label' => 'Front Office', 'icon' => 'building-fill'],
            ['key' => 'lead_management', 'label' => 'Lead Management', 'icon' => 'funnel-fill'],
            ['key' => 'communications', 'label' => 'Communications', 'icon' => 'megaphone-fill'],
            ['key' => 'online_examinations', 'label' => 'Online Examinations', 'icon' => 'ui-checks'],
            ['key' => 'biometric_attendance', 'label' => 'Biometric Attendance', 'icon' => 'fingerprint'],
            ['key' => 'cbc_competency', 'label' => 'CBC / Competency Academics', 'icon' => 'bullseye'],
            ['key' => 'holistic_progress_card', 'label' => 'Holistic Progress Card', 'icon' => 'person-arms-up'],
            ['key' => 'student_health_records', 'label' => 'Student Health Records', 'icon' => 'heart-pulse-fill'],
            ['key' => 'apps_center', 'label' => 'Apps Center', 'icon' => 'grid-3x3-gap-fill'],
            ['key' => 'ptm', 'label' => 'Parent-Teacher Meetings', 'icon' => 'people-fill'],
            ['key' => 'lesson_planner', 'label' => 'Lesson Planner', 'icon' => 'journal-check'],
            ['key' => 'digital_evaluation', 'label' => 'Digital Evaluation (OSM)', 'icon' => 'pen-fill'],
            ['key' => 'qr_attendance', 'label' => 'QR Code Attendance', 'icon' => 'qr-code'],
            ['key' => 'assessment', 'label' => 'Assessment', 'icon' => 'clipboard-check-fill'],
            ['key' => 'surveys_feedback', 'label' => 'Surveys & Feedback', 'icon' => 'bar-chart-fill'],
            ['key' => 'student_teacher_chat', 'label' => 'Student-Teacher Chat', 'icon' => 'chat-dots-fill'],
            ['key' => 'compliance_governance', 'label' => 'Compliance & Governance', 'icon' => 'shield-check'],
            ['key' => 'cctv_surveillance', 'label' => 'CCTV / Live Surveillance', 'icon' => 'camera-reels-fill'],
            ['key' => 'engagement_creatives', 'label' => 'Engagement & Creatives', 'icon' => 'palette-fill'],
            ['key' => 'alumni', 'label' => 'Alumni', 'icon' => 'mortarboard-fill'],
            ['key' => 'classroom_management', 'label' => 'Classroom Management', 'icon' => 'easel-fill'],
            ['key' => 'lab_management', 'label' => 'Lab Management', 'icon' => 'beaker'],
            ['key' => 'canteen', 'label' => 'Canteen & Cashless Campus', 'icon' => 'egg-fried'],
            ['key' => 'online_courses', 'label' => 'Online Courses', 'icon' => 'play-btn-fill'],
        ];
    }
}
