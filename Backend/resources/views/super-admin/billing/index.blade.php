@extends('layouts.super-admin')

@section('title', 'Billing')

@section('content')
    @include('super-admin.partials.page-head', [
        'heading' => 'Billing',
        'badge' => 'Billing',
        'icon' => 'credit-card-2-front',
        'subtitle' => 'Invoices, payments, and subscription revenue.',
        'action' => 'New Invoice',
    ])

    @include('super-admin.partials.module', [
        'stats' => [
            ['label' => 'Lifetime Revenue', 'value' => '₹218,023', 'icon' => 'cash-stack', 'color' => 'ic-cyan'],
            ['label' => 'Invoices', 'value' => '1,284', 'icon' => 'receipt', 'color' => 'ic-gold'],
            ['label' => 'Pending', 'value' => '78', 'icon' => 'hourglass-split', 'color' => 'ic-coral'],
            ['label' => 'Refunds', 'value' => '6', 'icon' => 'arrow-counterclockwise', 'color' => 'ic-slate'],
        ],
        'tableTitle' => 'Recent Invoices',
        'columns' => ['Invoice', 'School', 'Amount', 'Date', 'Status'],
        'rows' => [
            ['INV-2026-1042', 'YUG International School', '₹10,000', 'Nov 27, 2026', '<span class="badge text-bg-success">Paid</span>'],
            ['INV-2026-1041', 'Hage', '₹50,000', 'Nov 24, 2026', '<span class="badge text-bg-warning">Pending</span>'],
            ['INV-2026-1040', 'Little Angels', '₹2,500', 'Nov 24, 2026', '<span class="badge text-bg-warning">Pending</span>'],
            ['INV-2026-1039', 'Kore School', '₹1,000', 'Nov 23, 2026', '<span class="badge text-bg-success">Paid</span>'],
            ['INV-2026-1038', 'DPS Ismailabad', '₹10,000', 'Nov 20, 2026', '<span class="badge text-bg-danger">Overdue</span>'],
        ],
    ])
@endsection
