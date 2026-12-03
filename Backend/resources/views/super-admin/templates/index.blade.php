@extends('layouts.super-admin')

@section('title', 'Templates')

@section('content')
    @include('super-admin.partials.page-head', [
        'heading' => 'Templates',
        'badge' => 'Content',
        'icon' => 'file-earmark-richtext',
        'subtitle' => 'Reusable templates for onboarding, certificates, and communication.',
        'action' => 'New Template',
    ])

    @include('super-admin.partials.module', [
        'stats' => [
            ['label' => 'Templates', 'value' => '48', 'icon' => 'file-earmark-richtext', 'color' => 'ic-cyan'],
            ['label' => 'Published', 'value' => '39', 'icon' => 'check2-circle', 'color' => 'ic-gold'],
            ['label' => 'Drafts', 'value' => '9', 'icon' => 'pencil-square', 'color' => 'ic-coral'],
            ['label' => 'Categories', 'value' => '6', 'icon' => 'tags', 'color' => 'ic-slate'],
        ],
        'cards' => [
            ['title' => 'Onboarding Pack', 'subtitle' => 'School setup', 'icon' => 'clipboard-check', 'color' => 'ic-cyan', 'meta' => '12 templates · Updated Nov 28', 'action' => 'Open'],
            ['title' => 'Certificate Kit', 'subtitle' => 'Awards & results', 'icon' => 'award', 'color' => 'ic-gold', 'meta' => '9 templates · Updated Nov 24', 'action' => 'Open'],
            ['title' => 'Report Templates', 'subtitle' => 'Analytics', 'icon' => 'table', 'color' => 'ic-coral', 'meta' => '8 templates · Updated Nov 20', 'action' => 'Open'],
            ['title' => 'Email Templates', 'subtitle' => 'Communication', 'icon' => 'envelope-paper', 'color' => 'ic-slate', 'meta' => '10 templates · Updated Nov 18', 'action' => 'Open'],
            ['title' => 'Invoice Templates', 'subtitle' => 'Billing', 'icon' => 'receipt', 'color' => 'ic-cyan', 'meta' => '5 templates · Updated Nov 12', 'action' => 'Open'],
            ['title' => 'Landing Blocks', 'subtitle' => 'Website', 'icon' => 'layout-text-window', 'color' => 'ic-gold', 'meta' => '4 templates · Updated Nov 08', 'action' => 'Open'],
        ],
    ])
@endsection
