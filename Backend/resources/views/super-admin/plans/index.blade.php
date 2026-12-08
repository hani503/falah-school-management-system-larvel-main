@extends('layouts.super-admin')

@section('title', 'Subscription Plans')

@section('content')
    <section class="sc-card">
        <div class="p-4 pb-3">
            <div class="page-head mb-3">
                <h1 class="page-title mb-0">
                    Subscription Plans
                    <span class="count">{{ $counts['all'] }} total</span>
                </h1>
                <a href="{{ route($routes['create']) }}" class="btn btn-accent">
                    <i class="bi bi-plus-circle-fill me-2"></i>Add New Plan
                </a>
            </div>

            @if (session('status'))
                <div class="alert alert-success py-2 px-3 mb-3">{{ session('status') }}</div>
            @endif

            <div class="tabs-line mb-3">
                @foreach (['all' => 'All', 'paid' => 'Paid', 'trial' => 'Trial', 'popular' => 'Popular', 'private' => 'Private'] as $key => $label)
                    <a href="{{ route($routes['index'], array_merge(request()->except('page'), ['tab' => $key])) }}"
                       class="{{ ($filters['tab'] ?? 'all') === $key ? 'active' : '' }}">
                        {{ $label }}<small>{{ $counts[$key] ?? 0 }}</small>
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route($routes['index']) }}" class="search-row">
                <input type="hidden" name="tab" value="{{ $filters['tab'] ?? 'all' }}">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input class="form-control" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search plans...">
                </div>
                <select class="form-select" name="sort" onchange="this.form.submit()">
                    <option value="id" @selected(($filters['sort'] ?? 'id') === 'id')>Newest first</option>
                    <option value="name" @selected(($filters['sort'] ?? '') === 'name')>Name A-Z</option>
                    <option value="price" @selected(($filters['sort'] ?? '') === 'price')>Price: low to high</option>
                </select>
                <button class="btn btn-primary px-4" type="submit">Search</button>
                @if (($filters['q'] ?? '') !== '')
                    <a href="{{ route($routes['index'], ['tab' => $filters['tab'] ?? 'all', 'sort' => $filters['sort'] ?? 'id']) }}"
                       class="btn btn-light">Clear</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="table plan-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Plan Name</th>
                        <th>Type</th>
                        <th>Visibility</th>
                        <th>Capacity</th>
                        <th>Storage</th>
                        <th>Monthly Price</th>
                        <th>Yearly Price</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($plans as $plan)
                        @php
                            $isTrial = $plan->is_trial || $plan->billing_model === 'trial';
                            $capacity = match ($plan->billing_model) {
                                'per_student' => $plan->max_students
                                    ? 'Up to '.number_format($plan->max_students).' (ceiling)'
                                    : 'Billed per student',
                                'tiered' => 'Up to '.number_format($plan->max_students ?? 0).' students',
                                'hybrid' => number_format($plan->included_students ?? 0)
                                    .' included / '
                                    .($plan->max_students
                                        ? number_format($plan->max_students).' max'
                                        : 'no ceiling'),
                                default => 'Up to '.number_format($plan->max_students ?? 0).' students',
                            };
                            $moduleCount = count($plan->modules ?? []);
                            $addonCount = count($plan->addons ?? []);
                        @endphp
                        <tr>
                            <td class="pid">#{{ $plan->id }}</td>
                            <td class="pname">
                                <div>
                                    {{ $plan->name }}
                                    @if ($plan->is_best_plan)
                                        <span class="badge bg-success ms-1">Best</span>
                                    @endif
                                    @if ($plan->is_popular)
                                        <span class="badge bg-info ms-1">Popular</span>
                                    @endif
                                </div>
                                @if ($moduleCount > 0 || $addonCount > 0)
                                    <div class="muted-sm fw-normal">
                                        @if ($moduleCount > 0)
                                            {{ $moduleCount }} {{ Str::plural('module', $moduleCount) }}
                                        @endif
                                        @if ($moduleCount > 0 && $addonCount > 0)
                                            &middot;
                                        @endif
                                        @if ($addonCount > 0)
                                            {{ $addonCount }} {{ Str::plural('add-on', $addonCount) }}
                                        @endif
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if ($isTrial)
                                    <span class="pill pill-solid-cyan">
                                        <i class="bi bi-magic"></i>Trial &middot; {{ $plan->trial_days }} days
                                    </span>
                                @else
                                    <span class="pill pill-solid-green">
                                        {{ str($plan->billing_model)->replace('_', ' ')->title() }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if ($plan->is_public)
                                    <span class="pill pill-solid-green">
                                        <i class="bi bi-globe2"></i>Public
                                    </span>
                                @else
                                    <span class="pill pill-solid-grey">
                                        <i class="bi bi-eye-slash-fill"></i>Hidden
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="pill pill-solid-cyan">{{ $capacity }}</span>
                            </td>
                            <td class="text-muted">
                                {{ number_format(($plan->storage_limit_mb ?? 0) / 1024, ($plan->storage_limit_mb ?? 0) % 1024 ? 2 : 0) }} GB
                            </td>
                            <td class="price">
                                PKR {{ number_format((float) $plan->monthly_price, 2) }}
                                @if ($plan->billing_model === 'per_student')
                                    <small>/student</small>
                                @endif
                            </td>
                            <td class="price">
                                PKR {{ number_format((float) $plan->yearly_price, 2) }}
                                @if ($plan->billing_model === 'per_student')
                                    <small>/student</small>
                                @endif
                            </td>
                            <td class="text-end">
                                @if ($canManage)
                                    <div class="dropdown">
                                        <button class="btn-manage dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            Manage
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end plan-menu">
                                            <li>
                                                <a class="dropdown-item" href="{{ route($routes['edit'], $plan) }}">
                                                    <i class="bi bi-pencil-square"></i>Edit Plan
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form method="POST"
                                                      action="{{ route($routes['destroy'], $plan) }}"
                                                      onsubmit="return confirm('Delete this plan? This cannot be undone.');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item danger">
                                                        <i class="bi bi-trash3-fill"></i>Delete
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                @else
                                    <span class="text-muted small">View only</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">No subscription plans found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($plans->hasPages())
            <div class="p-3 border-top">
                {{ $plans->links() }}
            </div>
        @endif
    </section>
@endsection
