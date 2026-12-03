@extends('layouts.super-admin')

@section('title', 'Server & Health')

@section('content')
    @include('super-admin.partials.page-head', [
        'heading' => 'Server & Health',
        'badge' => 'Infrastructure',
        'icon' => 'hdd-stack',
        'subtitle' => 'multischoolv2 — live infrastructure and service status.',
    ])

    <section class="row g-3">
        <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-database-check ic-cyan"></i></div><div><div class="stat-label">Database</div><div class="stat-value">Online</div></div></div></div>
        <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-lightning-charge-fill ic-coral"></i></div><div><div class="stat-label">Load</div><div class="stat-value">Optimal</div></div></div></div>
        <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-hdd-fill ic-slate"></i></div><div><div class="stat-label">DB Size</div><div class="stat-value">163 MB</div></div></div></div>
        <div class="col-6 col-xl-3"><div class="sc-card stat-card"><div class="stat-icon"><i class="bi bi-people-fill ic-gold"></i></div><div><div class="stat-label">Capacity</div><div class="stat-value">~2,500</div></div></div></div>
    </section>

    <div class="row g-3">
        <div class="col-xl-6">
            <section class="sc-card card-body h-100">
                <h2 class="card-title mb-3">Resource Usage</h2>
                <div class="meter-row"><span>Disk — 23.61 GB of 96.73 GB</span><b>24%</b></div><div class="meter"><span style="width:24%"></span></div>
                <div class="meter-row"><span>RAM — 7.8 GB total</span><b>37%</b></div><div class="meter"><span style="width:37%"></span></div>
                <div class="meter-row"><span>CPU — 8 vCPU</span><b>18%</b></div><div class="meter"><span style="width:18%"></span></div>
                <div class="capacity mt-2"><span>Est. concurrent capacity</span><b>~2,500 users</b></div>
            </section>
        </div>

        <div class="col-xl-6">
            <section class="sc-card card-body h-100">
                <h2 class="card-title mb-3">Services</h2>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>Service</th><th>Status</th><th>Uptime</th></tr></thead>
                        <tbody>
                            <tr><td>Web Application</td><td><span class="badge text-bg-success">Operational</span></td><td>99.99%</td></tr>
                            <tr><td>Database</td><td><span class="badge text-bg-success">Operational</span></td><td>99.98%</td></tr>
                            <tr><td>Queue Workers</td><td><span class="badge text-bg-success">Operational</span></td><td>99.95%</td></tr>
                            <tr><td>Mail Service</td><td><span class="badge text-bg-warning">Degraded</span></td><td>99.42%</td></tr>
                            <tr><td>Backup Jobs</td><td><span class="badge text-bg-success">Operational</span></td><td>100%</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
@endsection
