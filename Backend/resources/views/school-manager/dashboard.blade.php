@extends($isPreview ? 'layouts.super-admin' : 'layouts.app')

@section('title', $school->name . ' Dashboard')
@section('page-title', 'School Dashboard')

@section('content')
    <div class="container-fluid px-0">
        @if ($isPreview)
            <div class="alert alert-info d-flex justify-content-between align-items-center gap-3">
                <span><i class="bi bi-eye me-2"></i>Super-admin preview for <strong>{{ $school->name }}</strong></span>
                <a class="btn btn-sm btn-outline-primary flex-shrink-0" href="{{ route('super-admin.schools') }}">Back to schools</a>
            </div>
        @endif

        <section class="sc-card card-body mb-3">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <p class="text-muted small mb-1">{{ $isPreview ? 'School overview' : 'Welcome to your school workspace' }}</p>
                    <h2 class="card-title mb-1">{{ $school->name }}</h2>
                    <p class="text-muted mb-0">Administrator: {{ $school->admin_name }} · {{ $school->admin_email }}</p>
                </div>
                <span class="badge rounded-pill text-bg-{{ $school->status === 'active' ? 'success' : ($school->status === 'suspended' ? 'danger' : 'secondary') }} px-3 py-2">
                    {{ ucfirst($school->status) }}
                </span>
            </div>
        </section>

        <section class="row g-3 mb-3">
            <div class="col-6 col-xl-3">
                <div class="sc-card stat-card">
                    <div class="stat-icon"><i class="bi bi-database ic-cyan"></i></div>
                    <div><div class="stat-label">Database rows</div><div class="stat-value">{{ number_format($school->db_rows) }}</div></div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="sc-card stat-card">
                    <div class="stat-icon"><i class="bi bi-award ic-coral"></i></div>
                    <div><div class="stat-label">Subscription plan</div><div class="stat-value fs-6">{{ $school->resolvedPlanName() }}</div></div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="sc-card stat-card">
                    <div class="stat-icon"><i class="bi bi-wallet2 ic-gold"></i></div>
                    <div><div class="stat-label">Payment</div><div class="stat-value fs-6">{{ ucfirst($school->payment_status) }}</div></div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="sc-card stat-card">
                    <div class="stat-icon"><i class="bi bi-calendar-check ic-slate"></i></div>
                    <div>
                        <div class="stat-label">Subscription expires</div>
                        <div class="stat-value fs-6">{{ $school->subscription_expires_at?->format('d M, Y') ?? 'Not set' }}</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="row g-3">
            <div class="col-xl-7">
                <div class="sc-card card-body h-100">
                    <h2 class="card-title mb-3">School details</h2>
                    <dl class="row mb-0">
                        <dt class="col-sm-5 text-muted fw-normal">Admin contact</dt>
                        <dd class="col-sm-7">{{ $school->admin_email }}</dd>
                        <dt class="col-sm-5 text-muted fw-normal">Phone</dt>
                        <dd class="col-sm-7">{{ $school->admin_phone ?: 'Not provided' }}</dd>
                        <dt class="col-sm-5 text-muted fw-normal">Billing period</dt>
                        <dd class="col-sm-7">{{ ucfirst($school->billing_period) }}</dd>
                        <dt class="col-sm-5 text-muted fw-normal">Registered</dt>
                        <dd class="col-sm-7">{{ $school->registered_at?->format('d M, Y') ?? 'Not set' }}</dd>
                        <dt class="col-sm-5 text-muted fw-normal">Onboarding template</dt>
                        <dd class="col-sm-7">{{ $school->onboarding_template ?: 'Not selected' }}</dd>
                    </dl>
                </div>
            </div>
            <div class="col-xl-5">
                <div class="sc-card card-body h-100">
                    <h2 class="card-title mb-2">Getting started</h2>
                    <p class="text-muted small">Your school workspace is ready. Use the navigation to manage school operations.</p>
                    @if ($isPreview)
                        <a class="btn btn-outline-primary btn-sm" href="{{ route('super-admin.schools.edit', $school) }}">
                            <i class="bi bi-pencil-square me-1"></i>Edit school settings
                        </a>
                    @else
                        <div class="d-flex flex-wrap gap-2">
                            <a class="btn btn-outline-primary btn-sm" href="{{ route('school-manager.students') }}"><i class="bi bi-mortarboard me-1"></i>Students</a>
                            <a class="btn btn-outline-primary btn-sm" href="{{ route('school-manager.teachers') }}"><i class="bi bi-easel me-1"></i>Teachers</a>
                            <a class="btn btn-outline-primary btn-sm" href="{{ route('school-manager.attendance') }}"><i class="bi bi-person-check me-1"></i>Attendance</a>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    </div>
@endsection
