@extends('layout.app')

@section('title', 'Super Admin')
@section('page-title', 'Super Admin')

@section('content')
    <section class="row g-3">
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-building ic-cyan"></i></div><div><div class="stat-label">Schools</div><div class="stat-value">128</div></div></div></div>
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-people-fill ic-coral"></i></div><div><div class="stat-label">Active Users</div><div class="stat-value">21,904</div></div></div></div>
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-server ic-slate"></i></div><div><div class="stat-label">System Health</div><div class="stat-value">99.9%</div></div></div></div>
      <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-wallet2 ic-gold"></i></div><div><div class="stat-label">Revenue</div><div class="stat-value">$128.4k</div></div></div></div>
    </section>

    <div class="row g-3">
      <div class="col-xl-8">
        <section class="sc-card card-body h-100">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="card-title mb-0">Registered Schools</h2><span class="dots-menu">•••</span>
          </div>
          <div class="table-responsive">
            <table class="table align-middle mb-0">
              <thead><tr><th>School</th><th>Admin</th><th>Students</th><th>Teachers</th><th>Status</th></tr></thead>
              <tbody>
                <tr><td>Falah School</td><td>Falah Admin</td><td>12478</td><td>478</td><td><span class="badge text-bg-success">Active</span></td></tr>
                <tr><td>Green Valley</td><td>Sara Khan</td><td>3120</td><td>142</td><td><span class="badge text-bg-success">Active</span></td></tr>
                <tr><td>Sunrise Academy</td><td>Ahmed Ali</td><td>2874</td><td>98</td><td><span class="badge text-bg-warning">Pending</span></td></tr>
                <tr><td>Bright Future</td><td>Mariam Noor</td><td>1540</td><td>61</td><td><span class="badge text-bg-secondary">Inactive</span></td></tr>
              </tbody>
            </table>
          </div>
        </section>
      </div>

      <div class="col-xl-4">
        <section class="sc-card card-body h-100">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="card-title mb-0">System Activity</h2><span class="dots-menu">•••</span>
          </div>
          <div class="d-flex flex-column gap-3">
            <div class="d-flex align-items-center gap-2"><span class="avatar-initial">SU</span><div><div class="fw-semibold">Super Admin login</div><div class="stat-label">2 minutes ago</div></div></div>
            <div class="d-flex align-items-center gap-2"><span class="avatar-initial">GS</span><div><div class="fw-semibold">Green Valley registered</div><div class="stat-label">1 hour ago</div></div></div>
            <div class="d-flex align-items-center gap-2"><span class="avatar-initial">DB</span><div><div class="fw-semibold">Nightly backup completed</div><div class="stat-label">6 hours ago</div></div></div>
            <div class="d-flex align-items-center gap-2"><span class="avatar-initial">SA</span><div><div class="fw-semibold">Sunrise Academy approved</div><div class="stat-label">Yesterday</div></div></div>
          </div>
        </section>
      </div>
    </div>
@endsection
