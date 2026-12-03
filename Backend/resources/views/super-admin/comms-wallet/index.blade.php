@extends('layouts.super-admin')

@section('title', 'Comms Wallet')

@section('content')
    @include('super-admin.partials.page-head', [
        'heading' => 'Comms Wallet',
        'badge' => 'Billing',
        'icon' => 'wallet2',
        'subtitle' => 'Communication credits and transaction history.',
        'action' => 'Top Up Wallet',
    ])

    @include('super-admin.partials.module', [
        'stats' => [
            ['label' => 'Wallet Balance', 'value' => '₹84,500', 'icon' => 'wallet2', 'color' => 'ic-cyan'],
            ['label' => 'Spent This Month', 'value' => '₹12,300', 'icon' => 'arrow-up-circle', 'color' => 'ic-gold'],
            ['label' => 'SMS Credits', 'value' => '42,800', 'icon' => 'chat-dots', 'color' => 'ic-coral'],
            ['label' => 'Email Credits', 'value' => '18,400', 'icon' => 'envelope', 'color' => 'ic-slate'],
        ],
        'tableTitle' => 'Recent Transactions',
        'columns' => ['Transaction', 'School', 'Amount', 'Type', 'Date'],
        'rows' => [
            ['TXN-9001', 'DPS Ismailabad', '₹5,000', '<span class="badge text-bg-success">Top Up</span>', 'Nov 28, 2026'],
            ['TXN-9002', 'Montessori School', '₹1,200', '<span class="badge text-bg-danger">SMS Usage</span>', 'Nov 27, 2026'],
            ['TXN-9003', 'YUG International School', '₹2,500', '<span class="badge text-bg-success">Top Up</span>', 'Nov 26, 2026'],
            ['TXN-9004', 'Little Angels', '₹800', '<span class="badge text-bg-danger">Email Usage</span>', 'Nov 25, 2026'],
            ['TXN-9005', 'Kore School', '₹3,000', '<span class="badge text-bg-success">Top Up</span>', 'Nov 23, 2026'],
        ],
    ])
@endsection
