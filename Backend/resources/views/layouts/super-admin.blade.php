<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Platform Console') &middot; Super Admin</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/a.css') }}" rel="stylesheet">
    <link href="{{ asset('css/layout.css') }}" rel="stylesheet">
    <link href="{{ asset('css/platform-console.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body class="platform-console">

<div class="app-shell">
    @include('layouts.partials.super-admin.sidebar')

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <main class="app-content">
        @include('layouts.partials.super-admin.navbar')

        @yield('content')

        @include('layouts.partials.app.footer', ['footerBrand' => 'Multi School Platform'])
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app-layout.js') }}"></script>

@stack('scripts')

</body>
</html>
