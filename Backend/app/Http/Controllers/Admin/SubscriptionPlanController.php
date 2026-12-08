<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubscriptionPlanController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $tab = (string) $request->query('tab', 'all');
        if (! in_array($tab, ['all', 'paid', 'trial', 'popular', 'private'], true)) {
            $tab = 'all';
        }
        $sort = (string) $request->query('sort', 'id');

        $plansQuery = SubscriptionPlan::query();

        if ($search !== '') {
            $needle = '%'.Str::lower($search).'%';
            $plansQuery->where(function ($query) use ($needle): void {
                $query->whereRaw('LOWER(name) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(billing_model) LIKE ?', [$needle])
                    ->orWhereRaw("LOWER(COALESCE(description, '')) LIKE ?", [$needle]);
            });
        }

        $plansQuery->when($tab === 'paid', fn ($query) => $query->where('billing_model', '!=', 'trial')->where('is_trial', false));
        $plansQuery->when($tab === 'trial', fn ($query) => $query->where(function ($query): void {
            $query->where('billing_model', 'trial')->orWhere('is_trial', true);
        }));
        $plansQuery->when($tab === 'popular', fn ($query) => $query->where('is_popular', true));
        $plansQuery->when($tab === 'private', fn ($query) => $query->where('is_public', false));

        $plansQuery = match ($sort) {
            'name' => $plansQuery->orderBy('name'),
            'price' => $plansQuery->orderBy('monthly_price')->orderBy('name'),
            default => $plansQuery->latest('id'),
        };

        $plans = $plansQuery->paginate(15)->withQueryString();

        $counts = [
            'all' => SubscriptionPlan::query()->count(),
            'paid' => SubscriptionPlan::query()->where('billing_model', '!=', 'trial')->where('is_trial', false)->count(),
            'trial' => SubscriptionPlan::query()->where(function ($query): void {
                $query->where('billing_model', 'trial')->orWhere('is_trial', true);
            })->count(),
            'popular' => SubscriptionPlan::query()->where('is_popular', true)->count(),
            'private' => SubscriptionPlan::query()->where('is_public', false)->count(),
        ];

        $isAdmin = $request->routeIs('admin.*');

        return view('super-admin.plans.index', [
            'plans' => $plans,
            'counts' => $counts,
            'filters' => [
                'q' => $search,
                'tab' => $tab,
                'sort' => $sort,
            ],
            'routes' => [
                'index' => $isAdmin ? 'admin.subscription-plans.index' : 'super-admin.plans',
                'create' => $isAdmin ? 'admin.subscription-plans.create' : 'super-admin.plans.create',
                'edit' => 'super-admin.plans.edit',
                'destroy' => 'super-admin.plans.destroy',
            ],
            'canManage' => ! $isAdmin,
        ]);
    }

    public function create(Request $request): View
    {
        $isAdmin = $request->routeIs('admin.*');

        return view('super-admin.plans.create', [
            'plan' => new SubscriptionPlan([
                'billing_model' => 'flat',
                'max_students' => 200,
                'storage_limit_mb' => 1024,
                'trial_days' => 14,
                'monthly_price' => 0,
                'yearly_price' => 0,
                'is_public' => true,
                'addons' => [],
                'modules' => [],
            ]),
            'isEdit' => false,
            'routes' => [
                'index' => $isAdmin ? 'admin.subscription-plans.index' : 'super-admin.plans',
                'store' => $isAdmin ? 'admin.subscription-plans.store' : 'super-admin.plans.store',
                'update' => 'super-admin.plans.update',
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePlan($request);
        $validated['slug'] = $this->generateSlug($validated['name']);

        SubscriptionPlan::query()->create($validated);

        return redirect()
            ->route($this->indexRouteName($request))
            ->with('status', 'Subscription plan created successfully.');
    }

    public function edit(Request $request, SubscriptionPlan $plan): View
    {
        $isAdmin = $request->routeIs('admin.*');

        return view('super-admin.plans.create', [
            'plan' => $plan,
            'isEdit' => true,
            'routes' => [
                'index' => $isAdmin ? 'admin.subscription-plans.index' : 'super-admin.plans',
                'store' => $isAdmin ? 'admin.subscription-plans.store' : 'super-admin.plans.store',
                'update' => 'super-admin.plans.update',
            ],
        ]);
    }

    public function update(Request $request, SubscriptionPlan $plan): RedirectResponse
    {
        $validated = $this->validatePlan($request);

        $plan->fill($validated);
        if ($plan->isDirty('name')) {
            $plan->slug = $this->generateSlug($validated['name'], $plan->id);
        }
        $plan->save();

        return redirect()
            ->route($this->indexRouteName($request))
            ->with('status', 'Subscription plan updated successfully.');
    }

    public function destroy(Request $request, SubscriptionPlan $plan): RedirectResponse
    {
        $plan->delete();

        return redirect()
            ->route($this->indexRouteName($request))
            ->with('status', 'Subscription plan deleted successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePlan(Request $request): array
    {
        $billingModel = (string) $request->input('billing_model');
        $isTrial = $request->boolean('is_trial');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'billing_model' => ['required', Rule::in(SubscriptionPlan::BILLING_MODELS)],
            'max_students' => [
                Rule::requiredIf(in_array($billingModel, ['flat', 'tiered'], true)),
                'nullable',
                'integer',
                'min:1',
            ],
            'included_students' => [
                Rule::requiredIf($billingModel === 'hybrid'),
                'nullable',
                'integer',
                'min:1',
            ],
            'storage_limit_mb' => ['required', 'integer', 'min:1'],
            'trial_days' => [
                Rule::requiredIf($isTrial),
                'nullable',
                'integer',
                $isTrial ? 'min:1' : 'min:0',
            ],
            'monthly_price' => [
                Rule::requiredIf(! $isTrial),
                'nullable',
                'numeric',
                'min:0',
            ],
            'yearly_price' => [
                Rule::requiredIf(! $isTrial),
                'nullable',
                'numeric',
                'min:0',
            ],
            'unit_rate_monthly' => [
                Rule::requiredIf($billingModel === 'hybrid' && ! $isTrial),
                'nullable',
                'numeric',
                'min:0',
            ],
            'unit_rate_yearly' => [
                Rule::requiredIf($billingModel === 'hybrid' && ! $isTrial),
                'nullable',
                'numeric',
                'min:0',
            ],
            'allow_overage' => ['nullable', 'boolean'],
            'addons' => ['nullable', 'array'],
            'addons.*' => ['string', Rule::in(SubscriptionPlan::addonKeys())],
            'modules' => ['nullable', 'array'],
            'modules.*' => ['string', 'regex:/^[a-z0-9_-]+$/', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_best_plan' => ['nullable', 'boolean'],
            'is_popular' => ['nullable', 'boolean'],
            'is_trial' => ['nullable', 'boolean'],
            'is_public' => ['nullable', 'boolean'],
        ]);

        $validated['addons'] = array_values($validated['addons'] ?? []);
        $validated['modules'] = array_values($validated['modules'] ?? []);
        $validated['allow_overage'] = $request->boolean('allow_overage');
        $validated['is_best_plan'] = $request->boolean('is_best_plan');
        $validated['is_popular'] = $request->boolean('is_popular');
        $validated['is_trial'] = $request->boolean('is_trial');
        $validated['is_public'] = $request->boolean('is_public');
        $validated['trial_days'] = $isTrial ? max(1, (int) ($validated['trial_days'] ?? 14)) : 0;
        $validated['monthly_price'] = (float) ($validated['monthly_price'] ?? 0);
        $validated['yearly_price'] = (float) ($validated['yearly_price'] ?? 0);

        if ($billingModel === 'hybrid') {
            $validated['included_students'] = (int) $validated['included_students'];
            $validated['max_students'] = isset($validated['max_students']) ? (int) $validated['max_students'] : null;
            $validated['unit_rate_monthly'] = (float) ($validated['unit_rate_monthly'] ?? 0);
            $validated['unit_rate_yearly'] = (float) ($validated['unit_rate_yearly'] ?? 0);
        } elseif ($billingModel === 'per_student') {
            $validated['included_students'] = null;
            $validated['max_students'] = isset($validated['max_students']) ? (int) $validated['max_students'] : null;
            $validated['unit_rate_monthly'] = null;
            $validated['unit_rate_yearly'] = null;
        } else {
            $validated['included_students'] = null;
            $validated['max_students'] = (int) $validated['max_students'];
            $validated['unit_rate_monthly'] = null;
            $validated['unit_rate_yearly'] = null;
        }

        if ($validated['is_trial']) {
            $validated['allow_overage'] = false;
            $validated['monthly_price'] = 0;
            $validated['yearly_price'] = 0;
            $validated['unit_rate_monthly'] = $billingModel === 'hybrid' ? 0 : null;
            $validated['unit_rate_yearly'] = $billingModel === 'hybrid' ? 0 : null;
        }

        if ($billingModel !== 'flat') {
            $validated['allow_overage'] = false;
        }

        return $validated;
    }

    private function indexRouteName(Request $request): string
    {
        return $request->routeIs('admin.*') ? 'admin.subscription-plans.index' : 'super-admin.plans';
    }

    private function generateSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $base = $base !== '' ? $base : 'plan';

        do {
            $slug = $base.'-'.Str::lower(Str::random(6));
            $exists = SubscriptionPlan::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
                ->exists();
        } while ($exists);

        return $slug;
    }
}
