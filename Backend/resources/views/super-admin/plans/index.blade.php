
@extends('layouts.super-admin')

@section('title', 'Subscription Plans')

@section('content')

@php
    // Dummy subscription plans
    $plans = collect([
        (object)[
            'id' => 1,
            'name' => 'Basic Plan',
            'billing_model' => 'per_student',
            'is_trial' => false,
            'trial_days' => 0,
            'is_best_plan' => false,
            'is_popular' => false,
            'is_public' => true,
            'max_students' => 100,
            'included_students' => 0,
            'storage_limit_mb' => 5120,
            'monthly_price' => 999,
            'yearly_price' => 9999,
        ],
        (object)[
            'id' => 2,
            'name' => 'Premium Plan',
            'billing_model' => 'tiered',
            'is_trial' => false,
            'trial_days' => 0,
            'is_best_plan' => true,
            'is_popular' => true,
            'is_public' => true,
            'max_students' => 500,
            'included_students' => 0,
            'storage_limit_mb' => 20480,
            'monthly_price' => 2999,
            'yearly_price' => 29999,
        ],
        (object)[
            'id' => 3,
            'name' => 'Enterprise Plan',
            'billing_model' => 'hybrid',
            'is_trial' => false,
            'trial_days' => 0,
            'is_best_plan' => false,
            'is_popular' => false,
            'is_public' => true,
            'max_students' => 2000,
            'included_students' => 100,
            'storage_limit_mb' => 51200,
            'monthly_price' => 7999,
            'yearly_price' => 79999,
        ],
        (object)[
            'id' => 4,
            'name' => 'Free Trial',
            'billing_model' => 'trial',
            'is_trial' => true,
            'trial_days' => 14,
            'is_best_plan' => false,
            'is_popular' => false,
            'is_public' => false,
            'max_students' => 50,
            'included_students' => 0,
            'storage_limit_mb' => 2048,
            'monthly_price' => 0,
            'yearly_price' => 0,
        ],
    ]);

    // Dummy counts
    $counts = [
        'all' => 4,
        'paid' => 3,
        'trial' => 1,
        'popular' => 1,
        'private' => 1,
    ];

    // Dummy filters
    $filters = [
        'tab' => request('tab', 'all'),
        'q' => request('q', ''),
        'sort' => request('sort', 'id'),
    ];

    // Filter plans
    if ($filters['tab'] === 'paid') {
        $plans = $plans->filter(fn($p) => !$p->is_trial);
    } elseif ($filters['tab'] === 'trial') {
        $plans = $plans->filter(fn($p) => $p->is_trial);
    } elseif ($filters['tab'] === 'popular') {
        $plans = $plans->filter(fn($p) => $p->is_popular);
    } elseif ($filters['tab'] === 'private') {
        $plans = $plans->filter(fn($p) => !$p->is_public);
    }

    // Search plans
    if ($filters['q']) {
        $plans = $plans->filter(fn($p) =>
            str_contains(strtolower($p->name), strtolower($filters['q']))
        );
    }

    // Sorting
    $plans = match ($filters['sort']) {
        'name' => $plans->sortBy('name'),
        'price' => $plans->sortBy('monthly_price'),
        default => $plans->sortByDesc('id'),
    };

    $canManage = false;
    $routes = [
        'edit' => '#',
        'destroy' => '#',
    ];
@endphp

<section class="sc-card">

    <div class="p-4 pb-3">

        <div class="page-head mb-3">

            <h1 class="page-title mb-0">
                Subscription Plans
                <span class="count">{{ $counts['all'] }} total</span>
            </h1>

            <a href="#" class="btn btn-accent">
                <i class="bi bi-plus-circle-fill me-2"></i>
                Add New Plan
            </a>

        </div>

        @if (session('status'))
            <div class="alert alert-success py-2 px-3 mb-3">
                {{ session('status') }}
            </div>
        @endif

        {{-- Tabs --}}
        <div class="tabs-line mb-3">

            @foreach ([
                'all' => 'All',
                'paid' => 'Paid',
                'trial' => 'Trial',
                'popular' => 'Popular',
                'private' => 'Private'
            ] as $key => $label)

                <a href="{{ request()->fullUrlWithQuery(['tab' => $key]) }}"
                   class="{{ $filters['tab'] === $key ? 'active' : '' }}">

                    {{ $label }}

                    <small>{{ $counts[$key] }}</small>

                </a>

            @endforeach

        </div>

        {{-- Search and Sort --}}
        <form method="GET" action="" class="search-row">

            <input type="hidden" name="tab" value="{{ $filters['tab'] }}">

            <div class="input-group">

                <span class="input-group-text">
                    <i class="bi bi-search"></i>
                </span>

                <input
                    class="form-control"
                    name="q"
                    value="{{ $filters['q'] }}"
                    placeholder="Search plans..."
                >

            </div>

            <select class="form-select" name="sort">

                <option value="id" @selected($filters['sort'] === 'id')>
                    Newest first
                </option>

                <option value="name" @selected($filters['sort'] === 'name')>
                    Name A-Z
                </option>

                <option value="price" @selected($filters['sort'] === 'price')>
                    Price: low to high
                </option>

            </select>

            <button class="btn btn-primary px-4" type="submit">
                Search
            </button>

        </form>

    </div>

    {{-- Plans Table --}}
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
                    @endphp

                    <tr>

                        <td class="pid">
                            #{{ $plan->id }}
                        </td>

                        <td class="pname">

                            {{ $plan->name }}

                            @if ($plan->is_best_plan)
                                <span class="badge bg-success ms-1">
                                    Best
                                </span>
                            @endif

                            @if ($plan->is_popular)
                                <span class="badge bg-info ms-1">
                                    Popular
                                </span>
                            @endif

                        </td>

                        <td>

                            @if ($isTrial)

                                <span class="pill pill-solid-cyan">
                                    <i class="bi bi-magic"></i>
                                    Trial &middot; {{ $plan->trial_days }} days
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
                                    <i class="bi bi-globe2"></i>
                                    Public
                                </span>

                            @else

                                <span class="pill pill-solid-grey">
                                    <i class="bi bi-eye-slash-fill"></i>
                                    Hidden
                                </span>

                            @endif

                        </td>

                        <td>
                            <span class="pill pill-solid-cyan">
                                {{ $capacity }}
                            </span>
                        </td>

                        <td class="text-muted">
                            {{ number_format(
                                ($plan->storage_limit_mb ?? 0) / 1024,
                                ($plan->storage_limit_mb ?? 0) % 1024 ? 2 : 0
                            ) }} GB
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

                                    <button
                                        class="btn-manage dropdown-toggle"
                                        data-bs-toggle="dropdown"
                                    >
                                        Manage
                                    </button>

                                    <ul class="dropdown-menu dropdown-menu-end plan-menu">

                                        <li>
                                            <a class="dropdown-item" href="#">
                                                <i class="bi bi-pencil-square"></i>
                                                Edit Plan
                                            </a>
                                        </li>

                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>

                                        <li>
                                            <button
                                                type="button"
                                                class="dropdown-item danger"
                                                onclick="alert('Demo data: deletion is disabled.')"
                                            >
                                                <i class="bi bi-trash3-fill"></i>
                                                Delete
                                            </button>
                                        </li>

                                    </ul>

                                </div>

                            @else

                                <span class="text-muted small">
                                    View only
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">
                            No subscription plans found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</section>

@endsection
