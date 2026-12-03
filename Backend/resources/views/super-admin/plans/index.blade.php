@extends('layouts.super-admin')

@section('title', 'Plans')

@section('content')
    @include('super-admin.partials.page-head', [
        'heading' => 'Plans',
        'badge' => 'Billing',
        'icon' => 'box-seam',
        'subtitle' => 'Subscription plans available to schools.',
        'action' => 'Create Plan',
    ])

    @include('super-admin.partials.module', [
        'stats' => [
            ['label' => 'Active Plans', 'value' => '5', 'icon' => 'box-seam', 'color' => 'ic-cyan'],
            ['label' => 'Subscriptions', 'value' => '172', 'icon' => 'people-fill', 'color' => 'ic-gold'],
            ['label' => 'Trials', 'value' => '43', 'icon' => 'hourglass-split', 'color' => 'ic-coral'],
            ['label' => 'MRR', 'value' => '₹218k', 'icon' => 'cash-stack', 'color' => 'ic-slate'],
        ],
        'tableTitle' => 'Subscription Plans',
        'columns' => ['Plan', 'Price', 'Billing', 'Schools', 'Status'],
        'rows' => [
            ['<strong>Starter</strong><div class="stat-label">For small schools</div>', '₹1,000', 'Monthly', '64', '<span class="badge text-bg-success">Active</span>'],
            ['<strong>Growth</strong><div class="stat-label">Most popular</div>', '₹2,500', 'Monthly', '78', '<span class="badge text-bg-success">Active</span>'],
            ['<strong>Enterprise</strong><div class="stat-label">For large groups</div>', '₹10,000', 'Monthly', '30', '<span class="badge text-bg-success">Active</span>'],
            ['<strong>Website Only</strong><div class="stat-label">Landing page package</div>', '₹2,500', 'One-time', '21', '<span class="badge text-bg-success">Active</span>'],
            ['<strong>Legacy Pro</strong><div class="stat-label">Grandfathered plan</div>', '₹5,000', 'Yearly', '9', '<span class="badge text-bg-secondary">Archived</span>'],
        ],
    ])
@endsection
