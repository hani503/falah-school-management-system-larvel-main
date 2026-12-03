@extends('layouts.app')

@section('title', 'Teachers')
@section('page-title', 'Teachers')

@section('content')
    <section class="row g-3">
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-easel-fill ic-cyan"></i></div><div><div class="stat-label">Total Teachers</div><div class="stat-value">478</div></div></div></div>
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-person-check-fill ic-slate"></i></div><div><div class="stat-label">Active Today</div><div class="stat-value">431</div></div></div></div>
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-calendar2-check ic-coral"></i></div><div><div class="stat-label">On Leave</div><div class="stat-value">12</div></div></div></div>
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-star-fill ic-gold"></i></div><div><div class="stat-label">Avg. Rating</div><div class="stat-value">4.7</div></div></div></div>
    </section>

    <section class="sc-card card-body">
      <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="card-title mb-0">Teacher Directory</h2>
        <button class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Add Teacher</button>
      </div>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead><tr><th>Teacher</th><th>Employee ID</th><th>Subject</th><th>Classes</th><th>Phone</th><th>Status</th></tr></thead>
          <tbody>
            <tr><td><span class="avatar-initial me-2">SK</span>Sara Khan</td><td class="text-muted">T-1001</td><td>Mathematics</td><td>8</td><td>+1 603-555-0101</td><td><span class="badge text-bg-success">Active</span> <a href="http://">edit</a></td></tr>
            <tr><td><span class="avatar-initial me-2">AA</span>Ahmed Ali</td><td class="text-muted">T-1002</td><td>Physics</td><td>6</td><td>+1 603-555-0102</td><td><span class="badge text-bg-success">Active</span></td></tr>
            <tr><td><span class="avatar-initial me-2">MN</span>Mariam Noor</td><td class="text-muted">T-1003</td><td>English</td><td>7</td><td>+1 603-555-0103</td><td><span class="badge text-bg-warning">On Leave</span></td></tr>
            <tr><td><span class="avatar-initial me-2">RH</span>Rashid Hasan</td><td class="text-muted">T-1004</td><td>Biology</td><td>5</td><td>+1 603-555-0104</td><td><span class="badge text-bg-success">Active</span></td></tr>
            <tr><td><span class="avatar-initial me-2">FK</span>Fatima Karim</td><td class="text-muted">T-1005</td><td>History</td><td>4</td><td>+1 603-555-0105</td><td><span class="badge text-bg-secondary">Inactive</span></td></tr>
          </tbody>
        </table>
      </div>
    </section>
@endsection
