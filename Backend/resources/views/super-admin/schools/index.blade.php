@extends('layouts.super-admin')

@section('title', 'Manage Schools')

@section('content')
    <section class="sc-card">
        <div class="p-4 pb-3">
            <div class="page-head mb-3">
                <h1 class="page-title mb-0">
                    Manage Schools
                    <span class="count">{{ $counts['all'] }} total</span>
                </h1>
                <a href="{{ route('super-admin.schools.create') }}" class="btn btn-accent btn-sm">
                    <i class="bi bi-plus-circle-fill me-1"></i>Add New School
                </a>
            </div>

            @if (session('status'))
                <div class="alert alert-success py-2 px-3 mb-3">{{ session('status') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger py-2 px-3 mb-3">{{ session('error') }}</div>
            @endif

            <div class="tabs-line mb-3">
                @foreach (['all' => 'All', 'active' => 'Active', 'inactive' => 'Inactive', 'suspended' => 'Suspended', 'expiring' => 'Expiring'] as $key => $label)
                    <a href="{{ route('super-admin.schools', array_merge(request()->except('page'), ['tab' => $key])) }}"
                       class="{{ ($filters['tab'] ?? 'all') === $key ? 'active' : '' }}">
                        {{ $label }}<small>{{ $counts[$key] ?? 0 }}</small>
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('super-admin.schools') }}" class="search-row">
                <input type="hidden" name="tab" value="{{ $filters['tab'] ?? 'all' }}">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input class="form-control" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search name or email…">
                </div>
                <select class="form-select" name="plan" onchange="this.form.submit()">
                    <option value="">Plan</option>
                    @foreach ($planOptions as $planOption)
                        <option value="{{ $planOption }}" @selected(($filters['plan'] ?? '') === $planOption)>{{ $planOption }}</option>
                    @endforeach
                </select>
                <select class="form-select" name="reg" onchange="this.form.submit()">
                    <option value="">Registered</option>
                    <option value="30" @selected(($filters['reg'] ?? '') === '30')>Last 30 days</option>
                    <option value="90" @selected(($filters['reg'] ?? '') === '90')>Last 90 days</option>
                    <option value="year" @selected(($filters['reg'] ?? '') === 'year')>This year</option>
                </select>
                <select class="form-select" name="sort" onchange="this.form.submit()">
                    <option value="new" @selected(($filters['sort'] ?? 'new') === 'new')>Newest first</option>
                    <option value="old" @selected(($filters['sort'] ?? '') === 'old')>Oldest first</option>
                    <option value="az" @selected(($filters['sort'] ?? '') === 'az')>Name A–Z</option>
                    <option value="rows" @selected(($filters['sort'] ?? '') === 'rows')>Most DB rows</option>
                </select>
                <button class="btn btn-primary px-4" type="submit">Search</button>
                @if (($filters['q'] ?? '') !== '' || ($filters['plan'] ?? '') !== '' || ($filters['reg'] ?? '') !== '')
                    <a href="{{ route('super-admin.schools', ['tab' => $filters['tab'] ?? 'all', 'sort' => $filters['sort'] ?? 'new']) }}"
                       class="btn btn-light">Clear</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="table plan-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>School Details</th>
                        <th>Plan</th>
                        <th>Status</th>
                        <th>DB Rows <i class="bi bi-info-circle-fill text-muted" data-bs-toggle="tooltip" title="Total rows stored in this school's database"></i></th>
                        <th>Registered</th>
                        <th>Subscription</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($schools as $school)
                        @php
                            $statusPill = match ($school->status) {
                                'active' => '<span class="pill pill-solid-cyan">Active</span>',
                                'inactive' => '<span class="pill pill-grey">Inactive</span>',
                                'suspended' => '<span class="pill pill-solid-red">Suspended</span>',
                                'expiring' => '<span class="pill pill-solid-gold">Expiring</span>',
                                default => '<span class="pill pill-grey">'.e(ucfirst($school->status)).'</span>',
                            };
                        @endphp
                        <tr>
                            <td class="pid">#{{ $school->id }}</td>
                            <td class="school-cell">
                                <b>{{ $school->name }}</b>
                                <small><i class="bi bi-envelope"></i>{{ $school->admin_email }}</small>
                            </td>
                            <td>
                                <span class="pill pill-cyan">{{ $school->resolvedPlanName() }}</span>
                            </td>
                            <td>{!! $statusPill !!}</td>
                            <td class="rows">{{ number_format($school->db_rows) }}</td>
                            <td class="text-muted">{{ $school->registered_at ? $school->registered_at->format('d M, Y') : 'N/A' }}</td>
                            <td class="text-muted">{{ $school->subscription_expires_at ? $school->subscription_expires_at->format('d M, Y') : 'N/A' }}</td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button class="btn-manage dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Manage
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end plan-menu">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('super-admin.schools.analytics', $school) }}">
                                                <i class="bi bi-graph-up-arrow"></i>Analytics
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('super-admin.schools.backups', $school) }}">
                                                <i class="bi bi-database-fill"></i>Backups
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('super-admin.billing') }}">
                                                <i class="bi bi-file-earmark-text-fill"></i>Billing
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('school-manager.dashboard') }}">
                                                <i class="bi bi-box-arrow-in-right"></i>Login to Dashboard
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('super-admin.schools.edit', $school) }}">
                                                <i class="bi bi-pencil-square"></i>Edit Settings
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form method="POST" action="{{ route('super-admin.schools.security-reset', $school) }}">
                                                @csrf
                                                <button type="submit" class="dropdown-item warn">
                                                    <i class="bi bi-key-fill"></i>Security Reset
                                                </button>
                                            </form>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <button type="button"
                                                    class="dropdown-item danger"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#termModal"
                                                    data-school-id="{{ $school->id }}"
                                                    data-school-name="{{ $school->name }}"
                                                    data-delete-url="{{ route('super-admin.schools.destroy', $school) }}">
                                                <i class="bi bi-trash3-fill"></i>Terminate Account
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted small py-4">
                                <i class="bi bi-bank2 fs-3 d-block mb-1"></i>
                                No schools match your filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($schools->total() > 0)
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-3 border-top">
                <small class="text-muted">
                    Showing {{ $schools->firstItem() }}–{{ $schools->lastItem() }} of {{ $schools->total() }}
                </small>
                @if ($schools->hasPages())
                    {{ $schools->links() }}
                @endif
            </div>
        @endif
    </section>

    <div class="modal fade" id="termModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="#" class="modal-content" id="termForm" style="border-radius:16px">
                @csrf
                @method('DELETE')
                <div class="modal-header border-0">
                    <h5 class="modal-title"><i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>Terminate account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body pt-0 small">
                    <p id="termText"></p>
                    <label class="form-label fw-semibold" for="termInput">Type the school ID to confirm</label>
                    <input class="form-control" id="termInput" autocomplete="off">
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger" id="termOk" disabled>Terminate</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => new bootstrap.Tooltip(el));

let termId = null;
const termModal = document.getElementById('termModal');
const termInput = document.getElementById('termInput');
const termOk = document.getElementById('termOk');

termModal?.addEventListener('show.bs.modal', (event) => {
    const trigger = event.relatedTarget;
    if (!trigger) return;
    termId = String(trigger.dataset.schoolId || '');
    document.getElementById('termForm').action = trigger.dataset.deleteUrl || '#';
    const name = trigger.dataset.schoolName || '';
    const termText = document.getElementById('termText');
    termText.textContent = '';
    termText.append('This permanently removes ');
    const strong = document.createElement('b');
    strong.textContent = name;
    termText.append(strong, ' and its database. This cannot be undone.');
    termInput.value = '';
    termOk.disabled = true;
});

termInput?.addEventListener('input', (event) => {
    termOk.disabled = event.target.value.trim().replace('#', '') !== termId;
});
</script>
@endpush
