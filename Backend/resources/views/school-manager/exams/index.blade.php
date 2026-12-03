@extends('layouts.app')

@section('title', 'Exam')
@section('page-title', 'Exam')

@section('content')
    <section class="row g-3">
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-journal-text ic-cyan"></i></div><div><div class="stat-label">Upcoming</div><div class="stat-value">6</div></div></div></div>
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-hourglass-split ic-coral"></i></div><div><div class="stat-label">In Progress</div><div class="stat-value">2</div></div></div></div>
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-check2-circle ic-slate"></i></div><div><div class="stat-label">Completed</div><div class="stat-value">24</div></div></div></div>
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-award-fill ic-gold"></i></div><div><div class="stat-label">Results Published</div><div class="stat-value">18</div></div></div></div>
    </section>

    <section class="sc-card card-body">
      <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="card-title mb-0">Exam Schedule</h2>
        <button class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Schedule Exam</button>
      </div>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead><tr><th>Exam</th><th>Subject</th><th>Class</th><th>Date</th><th>Duration</th><th>Status</th></tr></thead>
          <tbody>
            <tr><td>Mid Term</td><td>Mathematics</td><td>Class VI</td><td>12 Dec 2026</td><td>2 hours</td><td><span class="badge text-bg-warning">Upcoming</span></td></tr>
            <tr><td>Mid Term</td><td>Physics</td><td>Class VIII</td><td>13 Dec 2026</td><td>2 hours</td><td><span class="badge text-bg-warning">Upcoming</span></td></tr>
            <tr><td>Unit Test</td><td>English</td><td>Class V</td><td>Today</td><td>1 hour</td><td><span class="badge text-bg-info">In Progress</span></td></tr>
            <tr><td>Final Term</td><td>Biology</td><td>Class VII</td><td>28 Nov 2026</td><td>3 hours</td><td><span class="badge text-bg-success">Completed</span></td></tr>
            <tr><td>Final Term</td><td>History</td><td>Class VI</td><td>26 Nov 2026</td><td>3 hours</td><td><span class="badge text-bg-success">Completed</span></td></tr>
          </tbody>
        </table>
      </div>
    </section>
@endsection
