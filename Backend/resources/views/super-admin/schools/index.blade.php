@extends('layouts.super-admin')

@section('title', 'Schools')

@section('content')
    @include('super-admin.partials.page-head', [
        'heading' => 'Schools',
        'badge' => 'Platform',
        'icon' => 'bank',
        'subtitle' => 'Every school registered on the platform.',
        'action' => 'Add School',
    ])

    @include('super-admin.partials.module', [
        'stats' => [
            ['label' => 'Total Schools', 'value' => '731', 'icon' => 'bank', 'color' => 'ic-cyan'],
            ['label' => 'Active', 'value' => '172', 'icon' => 'check2-circle', 'color' => 'ic-gold'],
            ['label' => 'Pending Approval', 'value' => '78', 'icon' => 'hourglass-split', 'color' => 'ic-coral'],
            ['label' => 'Inactive', 'value' => '559', 'icon' => 'slash-circle', 'color' => 'ic-slate'],
        ],
        'tableTitle' => 'All Schools',
        'columns' => ['School', 'Admin', 'Plan', 'Users', 'Status'],
        'rows' => [
            ['<strong>DPS Ismailabad</strong><div class="stat-label">care@assettechnologies.in</div>', 'Rahul Thakur', 'Enterprise', '2,459', '<span class="badge text-bg-success">Active</span>'],
            ['<strong>Montessori School</strong><div class="stat-label">admin@montessoritanuku.com</div>', 'Nuku Admin', 'Growth', '1,381', '<span class="badge text-bg-success">Active</span>'],
            ['<strong>YUG International School</strong><div class="stat-label">contact@projectworlds.ca</div>', 'Project Worlds', 'Enterprise', '599', '<span class="badge text-bg-warning">Pending</span>'],
            ['<strong>Little Angels</strong><div class="stat-label">hello@littleangels.edu</div>', 'Mary Joseph', 'Website Only', '312', '<span class="badge text-bg-warning">Pending</span>'],
            ['<strong>Bright Future</strong><div class="stat-label">admin@brightfuture.edu</div>', 'Mariam Noor', 'Starter', '154', '<span class="badge text-bg-secondary">Inactive</span>'],
        ],
    ])
@endsection
