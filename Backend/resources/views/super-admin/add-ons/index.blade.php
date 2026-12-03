@extends('layouts.super-admin')

@section('title', 'Plan Add-ons')

@section('content')
    @include('super-admin.partials.page-head', [
        'heading' => 'Plan Add-ons',
        'badge' => 'Billing',
        'icon' => 'puzzle',
        'subtitle' => 'Extra modules schools can attach to their plan.',
        'action' => 'New Add-on',
    ])

    @include('super-admin.partials.module', [
        'stats' => [
            ['label' => 'Add-ons', 'value' => '12', 'icon' => 'puzzle', 'color' => 'ic-cyan'],
            ['label' => 'Active', 'value' => '9', 'icon' => 'check2-circle', 'color' => 'ic-gold'],
            ['label' => 'Add-on Revenue', 'value' => '₹42k', 'icon' => 'cash-stack', 'color' => 'ic-coral'],
            ['label' => 'Usage Rate', 'value' => '68%', 'icon' => 'graph-up-arrow', 'color' => 'ic-slate'],
        ],
        'tableTitle' => 'Available Add-ons',
        'columns' => ['Add-on', 'Price', 'Subscribed Schools', 'Status'],
        'rows' => [
            ['<strong>SMS Pack</strong><div class="stat-label">10,000 SMS credits</div>', '₹500', '96', '<span class="badge text-bg-success">Active</span>'],
            ['<strong>Custom Domain</strong><div class="stat-label">White-label school domain</div>', '₹1,200', '54', '<span class="badge text-bg-success">Active</span>'],
            ['<strong>Advanced Analytics</strong><div class="stat-label">AI-powered insights</div>', '₹2,000', '38', '<span class="badge text-bg-success">Active</span>'],
            ['<strong>Parent App</strong><div class="stat-label">Dedicated mobile app</div>', '₹3,500', '22', '<span class="badge text-bg-success">Active</span>'],
            ['<strong>Biometric Attendance</strong><div class="stat-label">Hardware integration</div>', '₹4,000', '0', '<span class="badge text-bg-secondary">Inactive</span>'],
        ],
    ])
@endsection
