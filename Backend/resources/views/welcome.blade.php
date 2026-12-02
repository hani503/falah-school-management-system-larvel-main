<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>School Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="{{ asset('css/a.css') }}" rel="stylesheet">
 
</head>
<body>
<div class="app-shell">

  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="brand"><i class="bi bi-mortarboard-fill brand-mark me-2"></i>falah school</div>
    <nav class="nav flex-column">
      <a class="nav-link active" href="#"><i class="bi bi-grid-1x2"></i>Dashboard</a>
      <a class="nav-link" href="/student"><i class="bi bi-mortarboard"></i>Students</a>
      <a class="nav-link" href="#"><i class="bi bi-easel"></i>Teachers</a>
      <a class="nav-link" href="#"><i class="bi bi-person-check"></i>Attendance</a>
      <a class="nav-link" href="#"><i class="bi bi-book"></i>Courses</a>
      <a class="nav-link" href="#"><i class="bi bi-journal-text"></i>Exam</a>
      <a class="nav-link" href="#"><i class="bi bi-cash-stack"></i>Payment</a>
    </nav>
    <nav class="nav flex-column nav-bottom">
      <a class="nav-link" href="#"><i class="bi bi-gear"></i>Settings</a>
      <a class="nav-link" href="#"><i class="bi bi-box-arrow-left"></i>Logout</a>
    </nav>
  </aside>

  <!-- Main -->
  <main class="app-content">

    <!-- Top bar -->
    <header class="topbar d-flex align-items-center justify-content-between gap-3">
      <h1 class="page-title mb-0">Dashboard</h1>
      <input class="form-control search-box" type="search" placeholder="Search for students/teachers/documents...">
      <div class="d-flex align-items-center gap-3">
        <span class="position-relative">
          <i class="bi bi-bell fs-5 text-muted"></i>
          <span class="badge badge-notify rounded-pill position-absolute top-0 start-100 translate-middle">4</span>
        </span>
        <span class="avatar-initial" style="width:36px;height:36px;">AD</span>
      </div>
    </header>

    <!-- Stats -->
    <section class="row g-3">
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-mortarboard-fill ic-cyan"></i></div><div><div class="stat-label">Students</div><div class="stat-value">12478</div></div></div></div>
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-easel-fill ic-coral"></i></div><div><div class="stat-label">Teachers</div><div class="stat-value">478</div></div></div></div>
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-people-fill ic-slate"></i></div><div><div class="stat-label">Parents</div><div class="stat-value">8908</div></div></div></div>
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-wallet2 ic-gold"></i></div><div><div class="stat-label">Earnings</div><div class="stat-value">$42.8k</div></div></div></div>
    </section>

    <div class="row g-3">
      <!-- Left column -->
      <div class="col-xl-9 d-flex flex-column gap-3">

        <!-- Total earnings -->
        <section class="sc-card card-body">
          <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h2 class="card-title mb-0">Total Earnings</h2>
            <div class="d-flex align-items-center gap-3 small">
              <span><span class="chart-legend-dot dot-earnings"></span>Earnings</span>
              <span><span class="chart-legend-dot dot-expense"></span>Expense</span>
              <span class="dots-menu">•••</span>
            </div>
          </div>
          <div class="text-end mb-2"><button class="btn-year">2022 <i class="bi bi-chevron-down"></i></button></div>
          <div class="bar-chart">
            <div class="bar-axis"><span>40K</span><span>30K</span><span>20K</span><span>10K</span><span>0</span></div>
            <div class="bar-plot"><div class="grid-lines"></div><div class="bar-groups" id="bars"></div></div>
          </div>
        </section>

        <div class="row g-3">
          <!-- Top performer -->
          <div class="col-lg-7">
            <section class="sc-card card-body h-100">
              <div class="d-flex justify-content-between align-items-center">
                <h2 class="card-title mb-0">Top Performer</h2><span class="dots-menu">•••</span>
              </div>
              <ul class="nav nav-tabs mt-3">
                <li class="nav-item"><a class="nav-link active" href="#">Week</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Month</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Year</a></li>
              </ul>
              <table class="table align-middle mb-0">
                <thead><tr><th>Photo</th><th>Name</th><th>ID Number</th><th>Standard</th><th>Rank</th></tr></thead>
                <tbody>
                  <tr><td><span class="avatar-initial">ES</span></td><td>Enos Schimel</td><td class="text-muted">ID : 4278</td><td>6th Class</td><td class="rank-cell"><div class="rank-text">98.68%</div><div class="rank-bar"></div></td></tr>
                  <tr><td><span class="avatar-initial">CB</span></td><td>Cayla Bergnaum</td><td class="text-muted">ID : 2347</td><td>8th Class</td><td class="rank-cell"><div class="rank-text">98.22%</div><div class="rank-bar"></div></td></tr>
                  <tr><td><span class="avatar-initial">KH</span></td><td>Kathryn Hahn</td><td class="text-muted">ID : 5940</td><td>5th Class</td><td class="rank-cell"><div class="rank-text">97.00%</div><div class="rank-bar"></div></td></tr>
                </tbody>
              </table>
            </section>
          </div>

          <!-- Attendance -->
          <div class="col-lg-5">
            <section class="sc-card card-body h-100">
              <div class="d-flex justify-content-between align-items-center">
                <h2 class="card-title mb-0">Attendance</h2><span class="dots-menu">•••</span>
              </div>
              <div class="d-flex justify-content-center my-3">
                <svg class="attendance-ring" viewBox="0 0 170 170" fill="none" stroke-linecap="round">
                  <circle cx="85" cy="85" r="78" class="ring-outer" stroke-width="2" stroke-dasharray="460 31" transform="rotate(-90 85 85)"/>
                  <circle cx="85" cy="85" r="54" class="ring-inner" stroke-width="2" stroke-dasharray="290 49" transform="rotate(-90 85 85)"/>
                  <circle cx="85" cy="7" r="5" fill="#2f3b4d" stroke="none"/>
                  <circle cx="85" cy="31" r="4" fill="#edc47c" stroke="none"/>
                  <text x="85" y="92" text-anchor="middle" fill="#8a94a6" font-size="22" stroke="none">👥</text>
                </svg>
              </div>
              <div class="d-flex justify-content-around text-center">
                <div><div class="stat-label">Students</div><div class="stat-students">84%</div></div>
                <div><div class="stat-label">Teachers</div><div class="stat-teachers">91%</div></div>
              </div>
            </section>
          </div>
        </div>
      </div>

      <!-- Right column -->
      <div class="col-xl-3 d-flex flex-column gap-3">
        <section class="sc-card card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="card-title mb-0">Events Calendar</h2><span class="dots-menu">•••</span>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-6"><div class="event-chip"><div class="text-muted"><span class="date-dot-cyan">●</span> 08 Jan, 2023</div><div class="fw-semibold mt-1">School Annual Function</div></div></div>
            <div class="col-6"><div class="event-chip"><div class="text-muted"><span class="date-dot-red">●</span> 27 Jan, 2023</div><div class="fw-semibold mt-1">Sport Competition</div></div></div>
          </div>
          <div class="calendar">
            <div class="cal-head d-flex justify-content-between align-items-center mb-2">
              <button type="button"><i class="bi bi-chevron-left"></i></button>
              <span>January 2023</span>
              <button type="button"><i class="bi bi-chevron-right"></i></button>
            </div>
            <div class="grid dow mb-1"><span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span></div>
            <div class="grid" id="days"></div>
          </div>
        </section>

        <section class="promo-card">
          <p class="fw-semibold mb-3" style="max-width:70%">Join the community and find out more…</p>
          <button class="btn btn-light-card">Explore now</button>
        </section>
      </div>
    </div>
  </main>
</div>

<script>
  // Chart data (in K)
  const months = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
  const earn   = [33,26,18,26,5,22,41,19,33,26,18,22];
  const exp    = [18,20,7,22,16,14,22,28,16,22,12,28];
  const px = v => (v / 40 * 200) + "px";
  document.getElementById("bars").innerHTML = months.map((m, i) => `
    <div class="bar-group">
      <div class="bar-pair"><span class="bar-earnings" style="height:${px(earn[i])}"></span><span class="bar-expense" style="height:${px(exp[i])}"></span></div>
      <div class="bar-label">${m}</div>
    </div>`).join("");

  // Calendar: January 2023 starts on a Sunday
  const days = document.getElementById("days");
  for (let d = 1; d <= 31; d++) {
    const cls = d === 8 ? "today" : d === 19 ? "selected" : d === 27 ? "event" : "";
    days.insertAdjacentHTML("beforeend", `<span class="day ${cls}">${d}</span>`);
  }
</script>
</body>
</html>
