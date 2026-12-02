<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>School Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="{{ asset('css/superadmin.css') }}" rel="stylesheet">
</head>
<body>
<div class="app-shell">

  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="brand"><i class="bi bi-mortarboard-fill brand-mark me-2"></i>SCHOOL</div>
    <nav class="nav flex-column">
      <a class="nav-link active" href="#"><i class="bi bi-grid-1x2"></i>Dashboard</a>
      <a class="nav-link" href="#"><i class="bi bi-mortarboard"></i>Students</a>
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
