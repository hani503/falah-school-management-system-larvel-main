@extends('layouts.super-admin')

@section('title', 'API Docs')

@section('content')
    @include('super-admin.partials.page-head', [
        'heading' => 'API Docs',
        'badge' => 'Developers',
        'icon' => 'plug',
        'subtitle' => 'Integrate school systems with the platform API.',
    ])

    @include('super-admin.partials.module', [
        'stats' => [
            ['label' => 'Endpoints', 'value' => '86', 'icon' => 'plug', 'color' => 'ic-cyan'],
            ['label' => 'API Keys', 'value' => '14', 'icon' => 'key', 'color' => 'ic-gold'],
            ['label' => 'Requests Today', 'value' => '24.8k', 'icon' => 'activity', 'color' => 'ic-coral'],
            ['label' => 'Uptime', 'value' => '99.9%', 'icon' => 'heart-pulse', 'color' => 'ic-slate'],
        ],
        'cards' => [
            ['title' => 'Authentication', 'subtitle' => 'Bearer tokens', 'icon' => 'shield-lock', 'color' => 'ic-cyan', 'meta' => 'POST /api/auth/token · Generate access tokens.', 'action' => 'View Docs'],
            ['title' => 'Schools', 'subtitle' => 'Tenant management', 'icon' => 'bank', 'color' => 'ic-gold', 'meta' => 'GET /api/schools · List and manage schools.', 'action' => 'View Docs'],
            ['title' => 'Students', 'subtitle' => 'Student records', 'icon' => 'mortarboard', 'color' => 'ic-coral', 'meta' => 'GET /api/schools/{id}/students · Student data.', 'action' => 'View Docs'],
            ['title' => 'Billing', 'subtitle' => 'Invoices & plans', 'icon' => 'credit-card', 'color' => 'ic-slate', 'meta' => 'GET /api/invoices · Retrieve billing records.', 'action' => 'View Docs'],
            ['title' => 'Webhooks', 'subtitle' => 'Event delivery', 'icon' => 'broadcast-pin', 'color' => 'ic-cyan', 'meta' => 'POST /webhooks · Receive platform events.', 'action' => 'View Docs'],
            ['title' => 'Health', 'subtitle' => 'Status checks', 'icon' => 'heart-pulse', 'color' => 'ic-gold', 'meta' => 'GET /api/health · Service status and uptime.', 'action' => 'View Docs'],
        ],
    ])
@endsection
