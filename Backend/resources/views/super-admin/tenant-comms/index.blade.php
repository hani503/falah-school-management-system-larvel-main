@extends('layouts.super-admin')

@section('title', 'Tenant Comms')

@section('content')
    @include('super-admin.partials.page-head', [
        'heading' => 'Tenant Comms',
        'badge' => 'Communication',
        'icon' => 'megaphone',
        'subtitle' => 'Announcements and messages sent to schools.',
        'action' => 'New Broadcast',
    ])

    @include('super-admin.partials.module', [
        'stats' => [
            ['label' => 'Broadcasts', 'value' => '128', 'icon' => 'megaphone', 'color' => 'ic-cyan'],
            ['label' => 'Sent This Month', 'value' => '24', 'icon' => 'send', 'color' => 'ic-gold'],
            ['label' => 'Scheduled', 'value' => '3', 'icon' => 'calendar2-week', 'color' => 'ic-coral'],
            ['label' => 'Reach', 'value' => '8.8k', 'icon' => 'people-fill', 'color' => 'ic-slate'],
        ],
        'tableTitle' => 'Recent Announcements',
        'columns' => ['Announcement', 'Audience', 'Channel', 'Sent', 'Status'],
        'rows' => [
            ['Scheduled maintenance notice', 'All schools', 'Email + SMS', 'Nov 28, 2026', '<span class="badge text-bg-success">Sent</span>'],
            ['New billing dashboard rollout', 'Enterprise plans', 'Email', 'Nov 25, 2026', '<span class="badge text-bg-success">Sent</span>'],
            ['December holiday support hours', 'All schools', 'Email', 'Nov 22, 2026', '<span class="badge text-bg-success">Sent</span>'],
            ['Feature preview: AI analytics', 'Growth + Enterprise', 'In-app', 'Dec 02, 2026', '<span class="badge text-bg-warning">Scheduled</span>'],
            ['Annual renewal reminder', 'Expiring soon', 'Email + SMS', 'Dec 04, 2026', '<span class="badge text-bg-warning">Scheduled</span>'],
        ],
    ])
@endsection
