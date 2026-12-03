@extends('layouts.super-admin')

@section('title', 'Team')

@section('content')
    @include('super-admin.partials.page-head', [
        'heading' => 'Team',
        'badge' => 'Platform',
        'icon' => 'people-fill',
        'subtitle' => 'People who help run the platform.',
        'action' => 'Invite Member',
    ])

    @include('super-admin.partials.module', [
        'stats' => [
            ['label' => 'Team Members', 'value' => '24', 'icon' => 'people-fill', 'color' => 'ic-cyan'],
            ['label' => 'Admins', 'value' => '5', 'icon' => 'shield-check', 'color' => 'ic-gold'],
            ['label' => 'Support', 'value' => '9', 'icon' => 'headset', 'color' => 'ic-coral'],
            ['label' => 'Online Now', 'value' => '3', 'icon' => 'broadcast', 'color' => 'ic-slate'],
        ],
        'tableTitle' => 'Team Members',
        'columns' => ['Member', 'Role', 'Email', 'Status'],
        'rows' => [
            ['<strong>Super Admin</strong><div class="stat-label">Owner</div>', 'Super Admin', 'superadmin@multischool.io', '<span class="badge text-bg-success">Online</span>'],
            ['<strong>Amit Sharma</strong><div class="stat-label">Support lead</div>', 'Support', 'amit@multischool.io', '<span class="badge text-bg-success">Online</span>'],
            ['<strong>Priya Verma</strong><div class="stat-label">Billing manager</div>', 'Billing', 'priya@multischool.io', '<span class="badge text-bg-secondary">Offline</span>'],
            ['<strong>Rahul Thakur</strong><div class="stat-label">Platform engineer</div>', 'Engineer', 'rahul@multischool.io', '<span class="badge text-bg-success">Online</span>'],
            ['<strong>Mariam Noor</strong><div class="stat-label">Content editor</div>', 'Content', 'mariam@multischool.io', '<span class="badge text-bg-warning">Away</span>'],
        ],
    ])
@endsection
