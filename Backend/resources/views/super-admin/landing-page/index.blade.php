@extends('layouts.super-admin')

@section('title', 'Landing Page')

@section('content')
    @include('super-admin.partials.page-head', [
        'heading' => 'Landing Page',
        'badge' => 'Website',
        'icon' => 'megaphone-fill',
        'subtitle' => 'Public website pages and landing content.',
        'action' => 'New Page',
    ])

    @include('super-admin.partials.module', [
        'stats' => [
            ['label' => 'Pages', 'value' => '14', 'icon' => 'file-earmark-text', 'color' => 'ic-cyan'],
            ['label' => 'Published', 'value' => '11', 'icon' => 'check2-circle', 'color' => 'ic-gold'],
            ['label' => 'Visits Today', 'value' => '3.2k', 'icon' => 'graph-up-arrow', 'color' => 'ic-coral'],
            ['label' => 'Templates', 'value' => '6', 'icon' => 'palette', 'color' => 'ic-slate'],
        ],
        'tableTitle' => 'Website Pages',
        'columns' => ['Page', 'Path', 'Last Updated', 'Status'],
        'rows' => [
            ['<strong>Home</strong><div class="stat-label">Main landing page</div>', '/', 'Nov 28, 2026', '<span class="badge text-bg-success">Published</span>'],
            ['<strong>Pricing</strong><div class="stat-label">Plans and add-ons</div>', '/pricing', 'Nov 24, 2026', '<span class="badge text-bg-success">Published</span>'],
            ['<strong>Features</strong><div class="stat-label">Platform capabilities</div>', '/features', 'Nov 20, 2026', '<span class="badge text-bg-success">Published</span>'],
            ['<strong>Contact</strong><div class="stat-label">Sales enquiries</div>', '/contact', 'Nov 18, 2026', '<span class="badge text-bg-success">Published</span>'],
            ['<strong>Changelog</strong><div class="stat-label">Release notes</div>', '/changelog', 'Nov 12, 2026', '<span class="badge text-bg-warning">Draft</span>'],
        ],
    ])
@endsection
