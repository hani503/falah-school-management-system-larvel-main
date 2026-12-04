<aside class="sidebar sidebar-scroll" id="sidebar">
    <div class="brand">
        <span><i class="bi bi-mortarboard-fill brand-mark me-2"></i>falah school</span>
        <button type="button" class="sidebar-close d-lg-none" id="sidebarClose" aria-label="Close menu">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="sidebar-role">
        <i class="bi bi-person-badge"></i>
        <span>School Staff</span>
    </div>

    <nav class="nav flex-column">
        <a class="nav-link {{ request()->routeIs('school-staff.dashboard') ? 'active' : '' }}"
           href="{{ route('school-staff.dashboard') }}">
            <i class="bi bi-grid-1x2"></i>Dashboard
        </a>
        <a class="nav-link" href="#my-classes"><i class="bi bi-easel"></i>My Classes</a>
        <a class="nav-link" href="#students"><i class="bi bi-mortarboard"></i>Students</a>
        <a class="nav-link {{ request()->routeIs('school-staff.attendance') ? 'active' : '' }}"
           href="{{ route('school-staff.attendance') }}">
            <i class="bi bi-person-check"></i>Attendance
        </a>
        <a class="nav-link" href="#timetable"><i class="bi bi-calendar3"></i>Timetable</a>
        <a class="nav-link" href="#exams"><i class="bi bi-journal-text"></i>Exams &amp; Marks</a>
        <a class="nav-link" href="#leave"><i class="bi bi-calendar-x"></i>Leave</a>
        <a class="nav-link" href="#messages"><i class="bi bi-chat-dots"></i>Messages</a>
    </nav>

    <nav class="nav flex-column nav-bottom">
        <a class="nav-link" href="#settings"><i class="bi bi-gear"></i>Settings</a>
        <a class="nav-link" href="{{ route('school-staff.logout') }}">
            <i class="bi bi-box-arrow-left"></i>Logout
        </a>
    </nav>
</aside>
