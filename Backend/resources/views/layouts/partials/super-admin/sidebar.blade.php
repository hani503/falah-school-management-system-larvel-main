@php
    $menu = [
        ['type' => 'label', 'label' => 'PLATFORM'],
        ['type' => 'link', 'route' => 'super-admin.dashboard', 'label' => 'Dashboard', 'icon' => 'speedometer2'],
        ['type' => 'link', 'route' => 'super-admin.profile', 'label' => 'My Profile', 'icon' => 'person-circle'],
        ['type' => 'link', 'route' => 'super-admin.schools', 'label' => 'Schools', 'icon' => 'bank'],
        ['type' => 'link', 'route' => 'super-admin.plans', 'label' => 'Plans', 'icon' => 'box-seam'],
        ['type' => 'link', 'route' => 'super-admin.addons', 'label' => 'Plan Add-ons', 'icon' => 'puzzle'],
        ['type' => 'link', 'route' => 'super-admin.team', 'label' => 'Team', 'icon' => 'people-fill'],
        ['type' => 'link', 'route' => 'super-admin.billing', 'label' => 'Billing', 'icon' => 'credit-card-2-front'],
        ['type' => 'link', 'route' => 'super-admin.templates', 'label' => 'Templates', 'icon' => 'file-earmark-richtext'],
        ['type' => 'link', 'route' => 'super-admin.reports', 'label' => 'Reports', 'icon' => 'bar-chart-steps', 'chev' => true],
        ['type' => 'link', 'route' => 'super-admin.settings', 'label' => 'Settings', 'icon' => 'gear-wide-connected', 'chev' => true],
        ['type' => 'link', 'route' => 'super-admin.wallet', 'label' => 'Comms Wallet', 'icon' => 'wallet2', 'chev' => true],
        ['type' => 'link', 'route' => 'super-admin.api-docs', 'label' => 'API Docs', 'icon' => 'plug'],
        ['type' => 'link', 'route' => 'super-admin.tickets', 'label' => 'Support Tickets', 'icon' => 'headset'],
        ['type' => 'link', 'route' => 'super-admin.comms', 'label' => 'Tenant Comms', 'icon' => 'megaphone'],
        ['type' => 'link', 'route' => 'super-admin.health', 'label' => 'Server & Health', 'icon' => 'hdd-stack', 'chev' => true],

        ['type' => 'label', 'label' => 'WEBSITE'],
        ['type' => 'link', 'route' => 'super-admin.landing', 'label' => 'Landing Page', 'icon' => 'megaphone-fill', 'chev' => true],

        ['type' => 'label', 'label' => 'AI & CONTENT'],
        ['type' => 'link', 'route' => 'super-admin.blog', 'label' => 'Blog', 'icon' => 'rss', 'chev' => true],
    ];
@endphp

<aside class="sidebar sidebar-scroll" id="sidebar">
    <div class="brand">
        <span><i class="bi bi-pie-chart-fill brand-mark me-2"></i>Multi School<span class="ver">v3.8.0</span></span>
        <button type="button" class="sidebar-close d-lg-none" id="sidebarClose" aria-label="Close menu">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <input class="form-control menu-search mb-2" id="menuSearch" placeholder="Search Menu...">

    <div id="menu">
        @foreach ($menu as $item)
            @if ($item['type'] === 'label')
                <div class="nav-label">{{ $item['label'] }}</div>
            @else
                <a href="{{ route($item['route']) }}"
                   class="nav-link {{ request()->routeIs($item['route']) || request()->routeIs($item['route'] . '.*') ? 'active' : '' }}"
                   data-search="{{ strtolower($item['label']) }}">
                    <i class="bi bi-{{ $item['icon'] }}"></i>{{ $item['label'] }}
                    @if (!empty($item['chev']))<i class="bi bi-chevron-left chev"></i>@endif
                </a>
            @endif
        @endforeach
    </div>

    <nav class="nav flex-column nav-bottom">
        @if (auth()->check() && in_array(auth()->user()->team_role, \App\Models\User::TEAM_ROLES, true))
            <form method="POST" action="{{ route('super-admin.logout') }}">
                @csrf
                <button class="nav-link w-100 text-start border-0 bg-transparent" type="submit">
                    <i class="bi bi-box-arrow-left"></i>Logout
                </button>
            </form>
        @else
            <a class="nav-link" href="{{ route('super-admin.login') }}">
                <i class="bi bi-box-arrow-in-right"></i>Super Admin Login
            </a>
        @endif
    </nav>
</aside>
