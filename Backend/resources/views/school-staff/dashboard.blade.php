@extends('layouts.school-staff')

@section('title', 'Staff Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <section class="welcome sc-card">
        <div class="welcome-copy">
            <span class="welcome-eyebrow"><i class="bi bi-sun"></i> <span id="staffGreeting">Good morning</span></span>
            <h1 class="welcome-title">Welcome back, Anita</h1>
            <p class="welcome-text">You have 4 classes and 3 tasks on your plate today. Everything you need is right here.</p>
            <div class="welcome-meta">
                <span><i class="bi bi-calendar3"></i><span id="staffDate"></span></span>
                <span><i class="bi bi-clock"></i><span id="staffClock"></span></span>
            </div>
        </div>
        <div class="welcome-actions">
            <a class="btn btn-primary" href="{{ route('school-staff.attendance') }}"><i class="bi bi-person-check"></i>Mark attendance</a>
            <a class="btn btn-soft-staff" href="#exams"><i class="bi bi-journal-plus"></i>Enter marks</a>
        </div>
    </section>

    <section class="row g-3">
        <div class="col-6 col-xl-3">
            <div class="sc-card stat-card">
                <div class="stat-icon"><i class="bi bi-easel-fill ic-cyan"></i></div>
                <div><div class="stat-label">My Classes</div><div class="stat-value">5</div></div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="sc-card stat-card">
                <div class="stat-icon"><i class="bi bi-mortarboard-fill ic-coral"></i></div>
                <div><div class="stat-label">Students</div><div class="stat-value">168</div></div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="sc-card stat-card">
                <div class="stat-icon"><i class="bi bi-person-check-fill ic-slate"></i></div>
                <div><div class="stat-label">Attendance</div><div class="stat-value">94%</div></div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="sc-card stat-card">
                <div class="stat-icon"><i class="bi bi-list-task" style="color:var(--sc-red)"></i></div>
                <div><div class="stat-label">Pending Tasks</div><div class="stat-value">3</div></div>
            </div>
        </div>
    </section>

    <div class="row g-3">
        <div class="col-xl-8 d-flex flex-column gap-3">
            <section class="sc-card card-body" id="timetable">
                <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap mb-3">
                    <div>
                        <h2 class="card-title mb-1">Today's Schedule</h2>
                        <div class="text-muted small" id="staffScheduleDate"></div>
                    </div>
                    <div class="seg" role="group" aria-label="Schedule range">
                        <button class="active" type="button">Today</button>
                        <button type="button">Week</button>
                    </div>
                </div>

                <div class="sched-list">
                    <div class="sched-row is-live">
                        <div class="sched-time"><b>08:30</b><span>09:15</span></div>
                        <div class="sched-main">
                            <span class="sched-subject">Mathematics</span>
                            <span class="sched-meta">Grade 6 - A &middot; Room 204</span>
                        </div>
                        <span class="status-pill live">In progress</span>
                    </div>
                    <div class="sched-row">
                        <div class="sched-time"><b>09:30</b><span>10:15</span></div>
                        <div class="sched-main">
                            <span class="sched-subject">Mathematics</span>
                            <span class="sched-meta">Grade 7 - B &middot; Room 108</span>
                        </div>
                        <span class="status-pill next">Next</span>
                    </div>
                    <div class="sched-row">
                        <div class="sched-time"><b>11:00</b><span>11:45</span></div>
                        <div class="sched-main">
                            <span class="sched-subject">Science</span>
                            <span class="sched-meta">Grade 6 - A &middot; Lab 2</span>
                        </div>
                        <span class="status-pill">Upcoming</span>
                    </div>
                    <div class="sched-row">
                        <div class="sched-time"><b>01:30</b><span>02:15</span></div>
                        <div class="sched-main">
                            <span class="sched-subject">Class Meeting</span>
                            <span class="sched-meta">Grade 7 - B &middot; Room 108</span>
                        </div>
                        <span class="status-pill">Upcoming</span>
                    </div>
                </div>
            </section>

            <section class="sc-card card-body" id="attendance">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h2 class="card-title mb-1">Attendance by Class</h2>
                        <div class="text-muted small">Today's attendance snapshot</div>
                    </div>
                    <span class="badge text-bg-light">94% overall</span>
                </div>

                <div class="att-list">
                    <div class="att-row">
                        <div class="att-icon"><i class="bi bi-people"></i></div>
                        <div class="att-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="att-name">Grade 6 - A</span><b>94%</b>
                            </div>
                            <div class="staff-progress"><span style="width:94%"></span></div>
                        </div>
                        <span class="att-count">32/34</span>
                    </div>
                    <div class="att-row">
                        <div class="att-icon"><i class="bi bi-people"></i></div>
                        <div class="att-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="att-name">Grade 7 - B</span><b>91%</b>
                            </div>
                            <div class="staff-progress"><span style="width:91%"></span></div>
                        </div>
                        <span class="att-count">29/32</span>
                    </div>
                    <div class="att-row">
                        <div class="att-icon"><i class="bi bi-people"></i></div>
                        <div class="att-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="att-name">Grade 8 - A</span><b>97%</b>
                            </div>
                            <div class="staff-progress"><span style="width:97%"></span></div>
                        </div>
                        <span class="att-count">31/32</span>
                    </div>
                    <div class="att-row">
                        <div class="att-icon"><i class="bi bi-people"></i></div>
                        <div class="att-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="att-name">Grade 9 - C</span><b>89%</b>
                            </div>
                            <div class="staff-progress"><span style="width:89%"></span></div>
                        </div>
                        <span class="att-count">25/28</span>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-xl-4 d-flex flex-column gap-3">
            <section class="sc-card card-body" id="exams">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="card-title mb-0">Today's Tasks</h2>
                    <span class="badge text-bg-light" id="taskCount">3 left</span>
                </div>

                <div class="todo">
                    <label class="todo-item">
                        <input class="form-check-input" type="checkbox" checked>
                        <span class="todo-text done">Upload Grade 6 math marks</span>
                        <span class="todo-time">09:00</span>
                    </label>
                    <label class="todo-item">
                        <input class="form-check-input" type="checkbox">
                        <span class="todo-text">Prepare Grade 7 revision sheet</span>
                        <span class="todo-time">12:30</span>
                    </label>
                    <label class="todo-item">
                        <input class="form-check-input" type="checkbox">
                        <span class="todo-text">Reply to parent messages</span>
                        <span class="todo-time">02:00</span>
                    </label>
                    <label class="todo-item">
                        <input class="form-check-input" type="checkbox">
                        <span class="todo-text">Submit weekly class report</span>
                        <span class="todo-time">04:00</span>
                    </label>
                </div>
            </section>

            <section class="sc-card card-body" id="messages">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="card-title mb-0">Notices</h2>
                    <a class="staff-link" href="#messages">View all</a>
                </div>

                <div class="notice">
                    <span class="notice-icon ic-cyan"><i class="bi bi-megaphone"></i></span>
                    <div>
                        <div class="notice-title">Parent-teacher meeting</div>
                        <div class="notice-text">Saturday, 10:00 AM &middot; Main hall</div>
                    </div>
                </div>
                <div class="notice">
                    <span class="notice-icon ic-coral"><i class="bi bi-clipboard-check"></i></span>
                    <div>
                        <div class="notice-title">Submit exam question papers</div>
                        <div class="notice-text">Due Friday, 03:00 PM &middot; Exam office</div>
                    </div>
                </div>
                <div class="notice">
                    <span class="notice-icon ic-gold"><i class="bi bi-calendar-event"></i></span>
                    <div>
                        <div class="notice-title">Annual sports day</div>
                        <div class="notice-text">Next Thursday &middot; School grounds</div>
                    </div>
                </div>
            </section>

            <section class="sc-card card-body" id="leave">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="card-title mb-0">Leave Balance</h2>
                    <span class="badge text-bg-light">2026</span>
                </div>
                <div class="leave-balance">
                    <div><b>12</b><span>Casual</span></div>
                    <div><b>08</b><span>Sick</span></div>
                    <div><b>05</b><span>Earned</span></div>
                </div>
                <a class="btn btn-soft-staff w-100 mt-3" href="#leave"><i class="bi bi-plus-lg"></i>Request leave</a>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const setText = (id, value) => {
        const el = document.getElementById(id);
        if (el) el.textContent = value;
    };

    const updateStaffClock = () => {
        const now = new Date();
        const hour = now.getHours();

        setText('staffGreeting', hour < 12 ? 'Good morning' : hour < 17 ? 'Good afternoon' : 'Good evening');
        setText('staffDate', now.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: '2-digit', year: 'numeric' }));
        setText('staffScheduleDate', now.toLocaleDateString('en-US', { weekday: 'long', month: 'long', day: '2-digit', year: 'numeric' }));
        setText('staffClock', now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' }));
    };

    updateStaffClock();
    setInterval(updateStaffClock, 30000);

    document.querySelectorAll('.seg button').forEach((button) => {
        button.addEventListener('click', () => {
            button.parentElement.querySelectorAll('button').forEach((item) => item.classList.remove('active'));
            button.classList.add('active');
        });
    });

    const taskBoxes = document.querySelectorAll('.todo-item input');
    const updateTaskCount = () => {
        const left = document.querySelectorAll('.todo-item input:not(:checked)').length;
        setText('taskCount', left + ' left');
        taskBoxes.forEach((box) => box.closest('.todo-item').querySelector('.todo-text').classList.toggle('done', box.checked));
    };

    taskBoxes.forEach((box) => box.addEventListener('change', updateTaskCount));
</script>
@endpush
