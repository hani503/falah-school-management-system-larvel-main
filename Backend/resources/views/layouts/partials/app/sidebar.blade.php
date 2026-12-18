@php
    $mainLinks = [
        ['route' => 'school-manager.dashboard',  'label' => 'Dashboard',  'icon' => 'grid-1x2'],
        ['route' => 'school-manager.students',   'label' => 'Students',   'icon' => 'mortarboard'],
        ['route' => 'school-manager.teachers',   'label' => 'Teachers',   'icon' => 'easel'],
        ['route' => 'school-manager.attendance', 'label' => 'Attendance', 'icon' => 'person-check'],
        ['route' => 'school-manager.courses',    'label' => 'Courses',    'icon' => 'book'],
        ['route' => 'school-manager.exam',       'label' => 'Exam',       'icon' => 'journal-text'],
        ['route' => 'school-manager.payment',    'label' => 'Payment',    'icon' => 'cash-stack'],
    ];
@endphp

<aside class="sidebar" id="sidebar">
    <div class="brand">
        <span><i class="bi bi-mortarboard-fill brand-mark me-2"></i>falah school</span>
        <button type="button" class="sidebar-close d-lg-none" id="sidebarClose" aria-label="Close menu">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <nav class="nav flex-column">
        @foreach ($mainLinks as $link)
            <a class="nav-link {{ request()->routeIs($link['route']) ? 'active' : '' }}"
               href="{{ route($link['route']) }}">
                <i class="bi bi-{{ $link['icon'] }}"></i>{{ $link['label'] }}
            </a>
        @endforeach
    </nav>

    <nav class="nav flex-column nav-bottom">
        <a class="nav-link {{ request()->routeIs('school-manager.profile*') ? 'active' : '' }}" href="{{ route('school-manager.profile') }}">
            <i class="bi bi-person-circle"></i>My Profile
        </a>
        <a class="nav-link {{ request()->routeIs('school-manager.settings') ? 'active' : '' }}" href="{{ route('school-manager.settings') }}">
            <i class="bi bi-gear"></i>Settings
        </a>
        <form method="POST" action="{{ route('school-manager.logout') }}">
            @csrf
            <button class="nav-link w-100 text-start border-0 bg-transparent" type="submit">
                <i class="bi bi-box-arrow-left"></i>Logout
            </button>
        </form>
    </nav>
</aside>
