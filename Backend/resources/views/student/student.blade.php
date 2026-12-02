<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Students</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('css/student.css') }}" rel="stylesheet">
</head>
<body>
<div class="app-shell">

  <aside class="sidebar sidebar-scroll">
    <div class="brand"><i class="bi bi-mortarboard-fill brand-mark me-2"></i>SCHOOL</div>
    <nav class="nav flex-column">
      <a class="nav-link" href="#"><i class="bi bi-grid-1x2"></i>Dashboard</a>
      <a class="nav-link active" href="#"><i class="bi bi-mortarboard"></i>Students</a>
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

  <main class="app-content">

    <header class="topbar d-flex align-items-center justify-content-between gap-3">
      <h1 class="page-title mb-0">Students</h1>
      <input class="form-control search-box" type="search" placeholder="Search for students/teachers/documents...">
      <div class="d-flex align-items-center gap-3">
        <span class="position-relative">
          <i class="bi bi-bell fs-5 text-muted"></i>
          <span class="badge badge-notify rounded-pill position-absolute top-0 start-100 translate-middle">4</span>
        </span>
        <span class="avatar-initial" style="width:36px;height:36px;">AD</span>
      </div>
    </header>

    <div class="row g-3">

      <!-- Students list -->
      <div class="col-xl-4">
        <section class="sc-card list-card h-100">
          <div class="px-pad d-flex justify-content-between align-items-center mb-3">
            <h2 class="card-title mb-0">Students</h2><span class="dots-menu">•••</span>
          </div>
          <div class="px-pad mb-2">
            <input class="form-control" id="studentSearch" placeholder="Search for students or ID">
          </div>
          <table class="table student-table">
            <thead><tr><th>Photo</th><th>Name</th><th>Student ID</th><th>Year</th></tr></thead>
            <tbody id="students"></tbody>
          </table>
        </section>
      </div>

      <!-- Student detail -->
      <div class="col-xl-8">
        <div class="profile-banner">
          <div class="profile-avatar" id="pAvatar">TB</div>
          <div>
            <h2 id="pName">Trisha Berge</h2>
            <small id="pMeta">Class VI &nbsp;|&nbsp; Students ID : F-6522</small>
          </div>
        </div>

        <div class="profile-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="card-title mb-0">Basic Details</h3><span class="dots-menu">•••</span>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-6 col-md-3"><div class="detail-label">Gender</div><div class="detail-value">Female</div></div>
            <div class="col-6 col-md-3"><div class="detail-label">Date of Birth</div><div class="detail-value">29-04-2004</div></div>
            <div class="col-6 col-md-3"><div class="detail-label">Religion</div><div class="detail-value">Christian</div></div>
            <div class="col-6 col-md-3"><div class="detail-label">Blood Group</div><div class="detail-value">B+</div></div>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-md-4"><div class="detail-label">Address</div><div class="detail-value">1962 Harrison StreetSan<br>Francisco, CA 94103</div></div>
            <div class="col-6 col-md-4"><div class="detail-label">Father</div><div class="detail-value">Richard Berge<br>+1603-965-4668</div></div>
            <div class="col-6 col-md-4"><div class="detail-label">Mother</div><div class="detail-value">Maren Berge<br>+1660-687-7027</div></div>
          </div>

          <div class="tab-panel">
            <div class="tab-bar" id="tabs">
              <button class="active">Progress</button><button>Attendance</button><button>Fees History</button><button>School Bus</button>
            </div>
            <div class="chip-row" id="chips"></div>
            <svg class="line-chart" id="chart" viewBox="0 0 700 230"></svg>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>

<script>
// ---------- Students ----------
const students = [
  ["Amara Olson","Class V","E-8547",2019],["Julie Von","Class IV","D-4512",2020],["Jocelyn Walker","Class II","C-9514",2016],
  ["Jaiden Zulauf","Class V","E-8221",2019],["Trisha Berge","Class VI","F-6522",2018],["Morris Mayert","Class VIII","H-2787",2016],
  ["Ronny Kemmer","Class II","I-3746",2021],["Bianka Tromp","Class II","B-1587",2021],["Gregg Quigley","Class V","E-2712",2019],
  ["Carissa Gottlieb","Class VII","G-9510",2017]
];
const initials = n => n.split(" ").map(w => w[0]).join("");
let selected = 4;
const tbody = document.getElementById("students");
function renderStudents() {
  const q = studentSearch.value.toLowerCase();
  tbody.innerHTML = students.map((s, i) => ({s, i}))
    .filter(({s}) => s[0].toLowerCase().includes(q) || s[2].toLowerCase().includes(q))
    .map(({s, i}) => `<tr data-i="${i}" class="${i === selected ? "selected" : ""}">
      <td><span class="avatar-initial">${initials(s[0])}</span></td>
      <td>${s[0]}<span class="sub">${s[1]}</span></td><td class="sid">${s[2]}</td><td>${s[3]}</td></tr>`).join("");
}
tbody.addEventListener("click", e => {
  const tr = e.target.closest("tr"); if (!tr) return;
  selected = +tr.dataset.i; const s = students[selected];
  pName.textContent = s[0]; pAvatar.textContent = initials(s[0]);
  pMeta.innerHTML = `${s[1]} &nbsp;|&nbsp; Students ID : ${s[2]}`;
  renderStudents();
});
studentSearch.addEventListener("input", renderStudents);
renderStudents();

// ---------- Tabs ----------
tabs.addEventListener("click", e => {
  if (e.target.tagName !== "BUTTON") return;
  [...tabs.children].forEach(b => b.classList.toggle("active", b === e.target));
});

// ---------- Progress chart ----------
const subjects = {
  Maths:   {c:"#2fb8e6", d:[55,70,62,75,68,72]},
  Science: {c:"#e5566a", d:[43,79,67,90,51,80]},
  English: {c:"#edc47c", d:[40,58,72,65,80,70]},
  History: {c:"#3aa876", d:[62,50,66,58,74,85]}
};
subjects.All = {c:"#46566b", d:subjects.Science.d.map((_, i) => Math.round(["Maths","Science","English","History"].reduce((a, k) => a + subjects[k].d[i], 0) / 4))};
let current = "Science", hover = 1;

chips.innerHTML = ["All","Maths","Science","English","History"].map(k =>
  `<button class="chip" data-k="${k}">${k === "All" ? "" : `<span class="d" style="background:${subjects[k].c}"></span>`}${k}</button>`).join("");
chips.addEventListener("click", e => { const b = e.target.closest(".chip"); if (b) { current = b.dataset.k; drawChart(); } });

function drawChart() {
  [...chips.children].forEach(b => b.classList.toggle("active", b.dataset.k === current));
  const {c, d} = subjects[current];
  const X0 = 60, X1 = 680, Y0 = 30, Y1 = 180, step = (X1 - X0) / (d.length - 1);
  const x = i => X0 + i * step, y = v => Y1 - v / 100 * (Y1 - Y0);
  const line = d.map((v, i) => `${i ? "L" : "M"}${x(i)},${y(v)}`).join(" ");
  const grid = [0,25,50,75,100].map(v => `<line x1="${X0}" x2="${X1}" y1="${y(v)}" y2="${y(v)}" stroke="#eef1f6"/><text x="${X0 - 12}" y="${y(v) + 3}" text-anchor="end">${v}%</text>`).join("");
  const labels = d.map((_, i) => `<text x="${x(i)}" y="210" text-anchor="middle">Test ${i + 1}</text>`).join("");
  const hits = d.map((v, i) => `<circle cx="${x(i)}" cy="${y(v)}" r="14" fill="transparent" data-i="${i}"/>`).join("");
  const hx = x(hover), hy = y(d[hover]);
  chart.innerHTML = `${grid}${labels}
    <defs><linearGradient id="area" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="${c}" stop-opacity=".18"/><stop offset="1" stop-color="${c}" stop-opacity="0"/></linearGradient></defs>
    <path d="${line} L${X1},${Y1} L${X0},${Y1}Z" fill="url(#area)"/>
    <path d="${line}" fill="none" stroke="${c}" stroke-width="1.8"/>
    <line x1="${hx}" x2="${hx}" y1="${hy}" y2="${Y1}" stroke="${c}" stroke-opacity=".5"/>
    <circle cx="${hx}" cy="${hy}" r="4" fill="${c}"/>
    <g class="tip"><rect x="${hx - 18}" y="${hy - 40}" width="36" height="24" rx="6"/><text x="${hx}" y="${hy - 24}" text-anchor="middle">${d[hover]}%</text></g>${hits}`;
}
chart.addEventListener("mouseover", e => { if (e.target.dataset.i) { hover = +e.target.dataset.i; drawChart(); } });
drawChart();
</script>
</body>
</html>