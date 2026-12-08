<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SchoolController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $tab = (string) $request->query('tab', 'all');
        if (! in_array($tab, ['all', ...School::STATUSES], true)) {
            $tab = 'all';
        }
        $planFilter = trim((string) $request->query('plan', ''));
        $registeredFilter = (string) $request->query('reg', '');
        $sort = (string) $request->query('sort', 'new');

        $schoolsQuery = School::query()->with('plan');

        if ($search !== '') {
            $needle = '%'.Str::lower($search).'%';
            $schoolsQuery->where(function ($query) use ($needle): void {
                $query->whereRaw('LOWER(name) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(admin_email) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(admin_name) LIKE ?', [$needle]);
            });
        }

        $schoolsQuery->when($tab !== 'all', fn ($query) => $query->where('status', $tab));

        if ($planFilter !== '') {
            $schoolsQuery->where(function ($query) use ($planFilter): void {
                $query->where('plan_name', $planFilter)
                    ->orWhereHas('plan', fn ($planQuery) => $planQuery->where('name', $planFilter));
            });
        }

        if ($registeredFilter === '30') {
            $schoolsQuery->whereDate('registered_at', '>=', now()->subDays(30)->toDateString());
        } elseif ($registeredFilter === '90') {
            $schoolsQuery->whereDate('registered_at', '>=', now()->subDays(90)->toDateString());
        } elseif ($registeredFilter === 'year') {
            $schoolsQuery->whereBetween('registered_at', [
                now()->startOfYear()->toDateString(),
                now()->endOfYear()->toDateString(),
            ]);
        }

        $schoolsQuery = match ($sort) {
            'old' => $schoolsQuery->orderBy('registered_at')->orderBy('id'),
            'az' => $schoolsQuery->orderBy('name')->orderBy('id'),
            'rows' => $schoolsQuery->orderByDesc('db_rows')->orderBy('id'),
            default => $schoolsQuery->latest('registered_at')->latest('id'),
        };

        $schools = $schoolsQuery->paginate(10)->withQueryString();

        $counts = [
            'all' => School::query()->count(),
            'active' => School::query()->where('status', 'active')->count(),
            'inactive' => School::query()->where('status', 'inactive')->count(),
            'suspended' => School::query()->where('status', 'suspended')->count(),
            'expiring' => School::query()->where('status', 'expiring')->count(),
        ];

        $planOptions = SubscriptionPlan::query()
            ->orderBy('name')
            ->pluck('name')
            ->merge(School::query()->distinct()->pluck('plan_name'))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('super-admin.schools.index', [
            'schools' => $schools,
            'counts' => $counts,
            'planOptions' => $planOptions,
            'filters' => [
                'q' => $search,
                'tab' => $tab,
                'plan' => $planFilter,
                'reg' => $registeredFilter,
                'sort' => $sort,
            ],
        ]);
    }

    public function create(): View
    {
        return view('super-admin.schools.create', [
            'school' => new School([
                'billing_period' => 'monthly',
                'status' => 'active',
                'payment_status' => 'paid',
                'payment_method' => 'Bank transfer',
            ]),
            'isEdit' => false,
            'plans' => $this->availablePlans(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateSchool($request);
        $plan = SubscriptionPlan::query()->findOrFail($validated['subscription_plan_id']);

        $expiresAt = $this->resolveExpiryDate(
            $validated['subscription_expires_at'] ?? null,
            $plan,
            $validated['billing_period']
        );

        $adminEmail = Str::lower(trim($validated['admin_email']));
        $adminUser = User::query()->where('email', $adminEmail)->first();

        if ($adminUser === null) {
            $adminUser = User::query()->create([
                'name' => trim($validated['admin_name']),
                'email' => $adminEmail,
                'password' => Hash::make(Str::password(16)),
            ]);
        }

        $school = School::query()->create([
            'name' => trim($validated['name']),
            'slug' => $this->generateSlug($validated['name']),
            'admin_user_id' => $adminUser->id,
            'admin_name' => trim($validated['admin_name']),
            'admin_email' => $adminEmail,
            'admin_phone' => $validated['admin_phone'] ?? null,
            'subscription_plan_id' => $plan->id,
            'plan_name' => $plan->name,
            'billing_period' => $validated['billing_period'],
            'status' => $validated['status'] ?? 'active',
            'onboarding_template' => $validated['onboarding_template'] ?? null,
            'payment_status' => $validated['payment_status'],
            'amount_received' => $validated['payment_status'] === 'part' ? $validated['amount_received'] : null,
            'payment_method' => in_array($validated['payment_status'], ['paid', 'part'], true)
                ? ($validated['payment_method'] ?? 'Bank transfer')
                : null,
            'custom_domain' => $validated['custom_domain'] ?? null,
            'db_rows' => 0,
            'registered_at' => now()->toDateString(),
            'subscription_expires_at' => $expiresAt->toDateString(),
        ]);

        $setupLinkStatus = null;
        if ($adminUser->wasRecentlyCreated) {
            $setupLinkStatus = Password::sendResetLink(['email' => $adminUser->email]);
        }

        if ($setupLinkStatus !== null && $setupLinkStatus !== Password::RESET_LINK_SENT) {
            return redirect()
                ->route('super-admin.schools')
                ->with('error', "School \"{$school->name}\" was created, but its admin setup link could not be sent: ".__($setupLinkStatus));
        }

        $statusMessage = $setupLinkStatus === null
            ? "School \"{$school->name}\" created and linked to existing admin account {$school->admin_email}."
            : "School \"{$school->name}\" created. Admin password setup link sent to {$school->admin_email}.";

        return redirect()
            ->route('super-admin.schools')
            ->with('status', $statusMessage);
    }

    public function edit(School $school): View
    {
        return view('super-admin.schools.create', [
            'school' => $school,
            'isEdit' => true,
            'plans' => $this->availablePlans(),
        ]);
    }

    public function update(Request $request, School $school): RedirectResponse
    {
        $validated = $this->validateSchool($request, $school);
        $plan = SubscriptionPlan::query()->findOrFail($validated['subscription_plan_id']);

        $expiresAt = $this->resolveExpiryDate(
            $validated['subscription_expires_at'] ?? null,
            $plan,
            $validated['billing_period']
        );

        $attributes = [
            'name' => trim($validated['name']),
            'admin_name' => trim($validated['admin_name']),
            'admin_email' => Str::lower(trim($validated['admin_email'])),
            'admin_phone' => $validated['admin_phone'] ?? null,
            'subscription_plan_id' => $plan->id,
            'plan_name' => $plan->name,
            'billing_period' => $validated['billing_period'],
            'status' => $validated['status'] ?? $school->status,
            'onboarding_template' => $validated['onboarding_template'] ?? null,
            'payment_status' => $validated['payment_status'],
            'amount_received' => $validated['payment_status'] === 'part' ? $validated['amount_received'] : null,
            'payment_method' => in_array($validated['payment_status'], ['paid', 'part'], true)
                ? ($validated['payment_method'] ?? 'Bank transfer')
                : null,
            'custom_domain' => $validated['custom_domain'] ?? null,
            'subscription_expires_at' => $expiresAt->toDateString(),
        ];

        $school->fill($attributes);
        if ($school->isDirty('name')) {
            $school->slug = $this->generateSlug($validated['name'], $school->id);
        }
        $school->save();

        return redirect()
            ->route('super-admin.schools')
            ->with('status', "School \"{$school->name}\" updated successfully.");
    }

    public function destroy(School $school): RedirectResponse
    {
        $name = $school->name;
        $school->delete();

        return redirect()
            ->route('super-admin.schools')
            ->with('status', "School \"{$name}\" terminated.");
    }

    public function securityReset(School $school): RedirectResponse
    {
        $user = $school->adminUser ?? User::query()->where('email', $school->admin_email)->first();

        if ($user === null) {
            $user = User::query()->create([
                'name' => $school->admin_name,
                'email' => Str::lower(trim($school->admin_email)),
                'password' => Hash::make(Str::password(16)),
            ]);
            $school->update(['admin_user_id' => $user->id]);
        }

        if (Route::has('password.reset')) {
            $status = Password::broker()->sendResetLink(['email' => $user->email]);
            if ($status !== Password::RESET_LINK_SENT) {
                return redirect()
                    ->route('super-admin.schools')
                    ->with('error', 'Could not send a security reset link: '.__($status));
            }
        } else {
            Password::broker()->createToken($user);
        }

        return redirect()
            ->route('super-admin.schools')
            ->with('status', "Security reset email prepared for {$school->admin_email}.");
    }

    public function analytics(School $school): View
    {
        $school->load('plan');

        return view('super-admin.schools.analytics', [
            'school' => $school,
        ]);
    }

    public function backups(School $school): View
    {
        return view('super-admin.schools.backups', [
            'school' => $school,
        ]);
    }

    public function dashboard(School $school): View
    {
        $school->load('plan');

        return view('school-manager.dashboard', [
            'school' => $school,
            'isPreview' => true,
        ]);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, SubscriptionPlan>
     */
    private function availablePlans()
    {
        return SubscriptionPlan::query()
            ->orderByDesc('is_trial')
            ->orderBy('monthly_price')
            ->orderBy('name')
            ->get();
    }

    /**
     * @return array<string, mixed>
     */
    private function validateSchool(Request $request, ?School $school = null): array
    {
        $paymentStatus = (string) $request->input('payment_status', 'paid');

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'admin_name' => ['required', 'string', 'max:255'],
            'admin_email' => ['required', 'string', 'email', 'max:255'],
            'admin_phone' => ['nullable', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'subscription_plan_id' => ['required', 'integer', 'exists:subscription_plans,id'],
            'billing_period' => ['required', Rule::in(School::BILLING_PERIODS)],
            'subscription_expires_at' => ['nullable', 'date'],
            'onboarding_template' => ['nullable', 'string', 'max:120'],
            'payment_status' => ['required', Rule::in(School::PAYMENT_STATUSES)],
            'amount_received' => [
                Rule::requiredIf($paymentStatus === 'part'),
                'nullable',
                'numeric',
                'min:0',
            ],
            'payment_method' => ['nullable', 'string', Rule::in(School::PAYMENT_METHODS)],
            'status' => [
                $school === null ? 'nullable' : 'required',
                Rule::in(School::STATUSES),
            ],
            'custom_domain' => ['nullable', 'string', 'max:255'],
        ], [
            'subscription_plan_id.required' => 'Please select a subscription plan.',
            'amount_received.required' => 'Enter the partial amount received.',
        ]);
    }

    private function resolveExpiryDate(?string $customExpiry, SubscriptionPlan $plan, string $billingPeriod): Carbon
    {
        if ($customExpiry !== null && $customExpiry !== '') {
            return Carbon::parse($customExpiry);
        }

        if ($plan->is_trial || $plan->billing_model === 'trial') {
            return now()->addDays(max(1, (int) ($plan->trial_days ?: 14)));
        }

        return $billingPeriod === 'yearly' ? now()->addYear() : now()->addMonth();
    }

    private function generateSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $base = $base !== '' ? $base : 'school';

        do {
            $slug = $base.'-'.Str::lower(Str::random(5));
            $exists = School::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
                ->exists();
        } while ($exists);

        return $slug;
    }
}
