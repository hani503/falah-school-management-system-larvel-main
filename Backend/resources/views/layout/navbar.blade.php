<header class="topbar d-flex align-items-center gap-3">
    <button type="button" class="sidebar-toggle" id="sidebarToggle"
            aria-label="Toggle menu" aria-controls="sidebar" aria-expanded="false">
        <i class="bi bi-list"></i>
    </button>

    <h1 class="page-title mb-0">@yield('page-title', 'Dashboard')</h1>

    <input class="form-control search-box ms-auto" type="search"
           placeholder="Search for students/teachers/documents...">

    <div class="d-flex align-items-center gap-3 flex-shrink-0">
        <span class="position-relative">
            <i class="bi bi-bell fs-5 text-muted"></i>
            <span class="badge badge-notify rounded-pill position-absolute top-0 start-100 translate-middle">4</span>
        </span>
        <span class="avatar-initial" style="width:36px;height:36px;">AD</span>
    </div>
</header>
