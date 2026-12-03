@extends('layouts.super-admin')

@section('title', 'Support Tickets')

@section('content')
    @include('super-admin.partials.page-head', [
        'heading' => 'Support Tickets',
        'badge' => 'Support',
        'icon' => 'headset',
        'subtitle' => 'Requests raised by schools and their teams.',
        'action' => 'New Ticket',
    ])

    @include('super-admin.partials.module', [
        'stats' => [
            ['label' => 'Open Tickets', 'value' => '27', 'icon' => 'envelope-open', 'color' => 'ic-cyan'],
            ['label' => 'In Progress', 'value' => '14', 'icon' => 'arrow-repeat', 'color' => 'ic-gold'],
            ['label' => 'Resolved Today', 'value' => '9', 'icon' => 'check2-circle', 'color' => 'ic-coral'],
            ['label' => 'Avg. Response', 'value' => '12m', 'icon' => 'clock-history', 'color' => 'ic-slate'],
        ],
        'tableTitle' => 'Recent Tickets',
        'columns' => ['Ticket', 'School', 'Subject', 'Priority', 'Status'],
        'rows' => [
            ['#4831', 'YUG International School', 'Payment gateway not responding', '<span class="badge text-bg-danger">High</span>', '<span class="badge text-bg-warning">Open</span>'],
            ['#4830', 'DPS Ismailabad', 'Bulk student import failed', '<span class="badge text-bg-warning">Medium</span>', '<span class="badge text-bg-info">In Progress</span>'],
            ['#4829', 'Little Angels', 'Custom domain setup', '<span class="badge text-bg-secondary">Low</span>', '<span class="badge text-bg-success">Resolved</span>'],
            ['#4828', 'Montessori School', 'SMS credits not updated', '<span class="badge text-bg-danger">High</span>', '<span class="badge text-bg-info">In Progress</span>'],
            ['#4827', 'Kore School', 'Report export error', '<span class="badge text-bg-warning">Medium</span>', '<span class="badge text-bg-success">Resolved</span>'],
        ],
    ])
@endsection
