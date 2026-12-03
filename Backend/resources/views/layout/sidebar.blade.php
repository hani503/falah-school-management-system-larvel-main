@php
    $mainLinks = [
        ['route' => 'dashboard',  'label' => 'Dashboard',  'icon' => 'grid-1x2'],
        ['route' => 'students',   'label' => 'Students',   'icon' => 'mortarboard'],
        ['route' => 'teachers',   'label' => 'Teachers',   'icon' => 'easel'],
        ['route' => 'attendance', 'label' => 'Attendance', 'icon' => 'person-check'],
        ['route' => 'courses',    'label' => 'Courses',    'icon' => 'book'],
        ['route' => 'exam',       'label' => 'Exam',       'icon' => 'journal-text'],
        ['route' => 'payment',    'label' => 'Payment',    'icon' => 'cash-stack'],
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
        <a class="nav-link {{ request()->routeIs('settings') ? 'active' : '' }}" href="{{ route('settings') }}">
            <i class="bi bi-gear"></i>Settings
        </a>
        <a class="nav-link" href="{{ route('logout') }}">
            <i class="bi bi-box-arrow-left"></i>Logout
        </a>
    </nav>
</aside>
