<header class="topbar d-flex align-items-center justify-content-between gap-2">
    <div class="d-flex align-items-center gap-2">
        <button type="button" class="sidebar-toggle" id="sidebarToggle"
                aria-label="Toggle menu" aria-controls="sidebar" aria-expanded="false">
            <i class="bi bi-list"></i>
        </button>
        <span class="d-none d-md-inline text-muted small">
            <i class="bi bi-globe2 me-1"></i>English <i class="bi bi-caret-down-fill small"></i>
        </span>
    </div>

    <div class="d-flex align-items-center gap-2 gap-sm-3">
        <button class="icon-btn" aria-label="Settings"><i class="bi bi-gear-fill"></i></button>
        <button class="icon-btn bg-transparent" aria-label="Apps"><i class="bi bi-grid-3x3"></i></button>
        @php
            $isTeamAdmin = auth()->check() && in_array(auth()->user()->team_role, \App\Models\User::TEAM_ROLES, true);
        @endphp
        <a class="avatar-initial text-decoration-none" style="width:36px;height:36px;background:var(--sc-red)"
           href="{{ $isTeamAdmin ? route('super-admin.profile') : route('super-admin.login') }}"
           aria-label="{{ $isTeamAdmin ? 'Profile for ' . auth()->user()->name : 'Super Admin login' }}">
            {{ $isTeamAdmin ? mb_strtoupper(mb_substr(auth()->user()->name, 0, 2)) : 'SA' }}
        </a>
    </div>
</header>
