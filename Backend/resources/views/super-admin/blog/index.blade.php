@extends('layouts.super-admin')

@section('title', 'Blog')

@section('content')
    @include('super-admin.partials.page-head', [
        'heading' => 'Blog',
        'badge' => 'AI & Content',
        'icon' => 'rss',
        'subtitle' => 'Articles, product updates, and school success stories.',
        'action' => 'New Post',
    ])

    @include('super-admin.partials.module', [
        'stats' => [
            ['label' => 'Posts', 'value' => '64', 'icon' => 'rss', 'color' => 'ic-cyan'],
            ['label' => 'Published', 'value' => '51', 'icon' => 'check2-circle', 'color' => 'ic-gold'],
            ['label' => 'Drafts', 'value' => '13', 'icon' => 'pencil-square', 'color' => 'ic-coral'],
            ['label' => 'Views', 'value' => '18.4k', 'icon' => 'eye', 'color' => 'ic-slate'],
        ],
        'tableTitle' => 'Blog Posts',
        'columns' => ['Post', 'Author', 'Category', 'Date', 'Status'],
        'rows' => [
            ['<strong>How schools can automate attendance</strong>', 'Super Admin', 'Product', 'Nov 28, 2026', '<span class="badge text-bg-success">Published</span>'],
            ['<strong>Introducing AI-powered analytics</strong>', 'Rahul Thakur', 'Product', 'Nov 24, 2026', '<span class="badge text-bg-success">Published</span>'],
            ['<strong>5 ways to improve parent engagement</strong>', 'Mariam Noor', 'Education', 'Nov 20, 2026', '<span class="badge text-bg-success">Published</span>'],
            ['<strong>Platform update — November 2026</strong>', 'Super Admin', 'Updates', 'Nov 15, 2026', '<span class="badge text-bg-success">Published</span>'],
            ['<strong>Preparing for the new academic year</strong>', 'Mariam Noor', 'Education', 'Draft', '<span class="badge text-bg-warning">Draft</span>'],
        ],
    ])
@endsection
