@extends('layouts.super-admin')

@section('title', 'Reports')

@section('content')
    @include('super-admin.partials.page-head', [
        'heading' => 'Reports',
        'badge' => 'Analytics',
        'icon' => 'bar-chart-steps',
        'subtitle' => 'Platform-wide reports across schools, users, and revenue.',
        'action' => 'Generate Report',
    ])

    @include('super-admin.partials.module', [
        'stats' => [
            ['label' => 'Reports', 'value' => '36', 'icon' => 'bar-chart-steps', 'color' => 'ic-cyan'],
            ['label' => 'Scheduled', 'value' => '8', 'icon' => 'calendar2-week', 'color' => 'ic-gold'],
            ['label' => 'Generated Today', 'value' => '5', 'icon' => 'file-earmark-arrow-down', 'color' => 'ic-coral'],
            ['label' => 'Data Points', 'value' => '2.4M', 'icon' => 'database', 'color' => 'ic-slate'],
        ],
        'tableTitle' => 'Available Reports',
        'columns' => ['Report', 'Type', 'Last Generated', 'Status'],
        'rows' => [
            ['<strong>Schools Summary</strong><div class="stat-label">All registered schools</div>', 'Schools', 'Today, 09:15 AM', '<span class="badge text-bg-success">Ready</span>'],
            ['<strong>Revenue Report</strong><div class="stat-label">Subscriptions and add-ons</div>', 'Billing', 'Today, 08:40 AM', '<span class="badge text-bg-success">Ready</span>'],
            ['<strong>Attendance Report</strong><div class="stat-label">Aggregated attendance</div>', 'Schools', 'Yesterday', '<span class="badge text-bg-success">Ready</span>'],
            ['<strong>User Activity</strong><div class="stat-label">Logins and engagement</div>', 'Users', '2 days ago', '<span class="badge text-bg-success">Ready</span>'],
            ['<strong>Storage Usage</strong><div class="stat-label">Per-school storage</div>', 'Infrastructure', 'Scheduled', '<span class="badge text-bg-warning">Queued</span>'],
        ],
    ])
@endsection
