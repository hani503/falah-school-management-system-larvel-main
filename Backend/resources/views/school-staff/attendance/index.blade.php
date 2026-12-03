@extends('layouts.school-staff')

@section('title', 'Attendance')
@section('page-title', 'Attendance')

@section('content')
    <section class="row g-3">
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-person-check-fill ic-cyan"></i></div><div><div class="stat-label">Present</div><div class="stat-value">1,842</div></div></div></div>
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-person-x-fill ic-coral"></i></div><div><div class="stat-label">Absent</div><div class="stat-value">96</div></div></div></div>
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-clock-history ic-slate"></i></div><div><div class="stat-label">Late</div><div class="stat-value">38</div></div></div></div>
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-graph-up-arrow ic-gold"></i></div><div><div class="stat-label">Rate</div><div class="stat-value">92.6%</div></div></div></div>
    </section>

    <section class="sc-card card-body">
      <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="card-title mb-0">Today&rsquo;s Attendance</h2>
        <div class="d-flex gap-2">
          <input type="date" class="form-control" value="{{ date('Y-m-d') }}">
          <button class="btn btn-primary">Save</button>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead><tr><th>Student</th><th>Student ID</th><th>Class</th><th>Status</th><th>Mark</th></tr></thead>
          <tbody>
            <tr><td><span class="avatar-initial me-2">AO</span>Amara Olson</td><td class="text-muted">E-8547</td><td>Class V</td><td><span class="badge text-bg-success">Present</span></td><td><input class="form-check-input" type="checkbox" checked></td></tr>
            <tr><td><span class="avatar-initial me-2">JV</span>Julie Von</td><td class="text-muted">D-4512</td><td>Class IV</td><td><span class="badge text-bg-success">Present</span></td><td><input class="form-check-input" type="checkbox" checked></td></tr>
            <tr><td><span class="avatar-initial me-2">JW</span>Jocelyn Walker</td><td class="text-muted">C-9514</td><td>Class II</td><td><span class="badge text-bg-danger">Absent</span></td><td><input class="form-check-input" type="checkbox"></td></tr>
            <tr><td><span class="avatar-initial me-2">JZ</span>Jaiden Zulauf</td><td class="text-muted">E-8221</td><td>Class V</td><td><span class="badge text-bg-warning">Late</span></td><td><input class="form-check-input" type="checkbox" checked></td></tr>
            <tr><td><span class="avatar-initial me-2">TB</span>Trisha Berge</td><td class="text-muted">F-6522</td><td>Class VI</td><td><span class="badge text-bg-success">Present</span></td><td><input class="form-check-input" type="checkbox" checked></td></tr>
          </tbody>
        </table>
      </div>
    </section>
@endsection
