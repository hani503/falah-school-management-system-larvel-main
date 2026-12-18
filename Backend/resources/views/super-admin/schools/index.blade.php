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

            @if (session('admin_setup_link'))
                <div class="alert alert-warning mb-3">
                    <div class="fw-semibold mb-1">One-time password setup link</div>
                    <div class="small mb-2">Click the field to select the link, then copy and share it privately with the school admin.</div>
                    <input class="form-control form-control-sm" type="text" readonly
                           value="{{ session('admin_setup_link') }}"
                           aria-label="One-time school admin password setup link"
                           onclick="this.select()">
                </div>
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
                                            <a class="dropdown-item" href="{{ route('super-admin.schools.explorer', $school) }}">
                                                <i class="bi bi-table"></i>Data Explorer
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('super-admin.schools.billing', $school) }}">
                                                <i class="bi bi-file-earmark-text-fill"></i>Billing
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('super-admin.schools.dashboard', $school) }}">
                                                <i class="bi bi-box-arrow-in-right"></i>Login to Dashboard
                                            </a>
                                        </li>
                                        @if ($school->status === 'active')
                                            <li>
                                                <a class="dropdown-item" href="{{ route('schools.public', $school->slug) }}" target="_blank" rel="noopener">
                                                    <i class="bi bi-globe2"></i>Public Website
                                                </a>
                                            </li>
                                        @endif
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
                                                    <i class="bi bi-key-fill"></i>Generate Password Setup Link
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

let tab = "all", page = 1, termId = null;
const PER = 10, today = new Date();
const fmt = d => { const x = new Date(d); return x.toLocaleDateString("en-GB", {day:"2-digit", month:"short"}) + ", " + x.getFullYear(); };
const statusPill = {active:'<span class="pill pill-solid-cyan">Active</span>', inactive:'<span class="pill pill-grey">Inactive</span>', suspended:'<span class="pill pill-solid-red">Suspended</span>', expiring:'<span class="pill pill-solid-gold">Expiring</span>'};
const tabDefs = [["all","All"],["active","Active"],["inactive","Inactive"],["suspended","Suspended"],["expiring","Expiring"]];
const editUrl = @json(route('super-admin.schools.create'));
const schoolBase = @json(url('/super-admin/schools'));

[...new Set(schools.map(s => s.plan))].sort().forEach(p => $("#fPlan").insertAdjacentHTML("beforeend", `<option>${p}</option>`));

function render() {
    $("#total").textContent = totals.all + " total";
    $("#tabs").innerHTML = tabDefs.map(t => `<button data-t="${t[0]}" class="${tab===t[0]?"active":""}">${t[1]}<small>${totals[t[0]]}</small></button>`).join("");
    const q = $("#q").value.trim().toLowerCase(), plan = $("#fPlan").value, reg = $("#fReg").value, by = $("#sort").value;
    let list = schools.filter(s => (tab === "all" || s.status === tab) && (s.name + " " + s.email).toLowerCase().includes(q) && (!plan || s.plan === plan)
        && (!reg || (reg === "year" ? new Date(s.reg).getFullYear() === today.getFullYear() : (today - new Date(s.reg)) / 864e5 <= +reg)));
    if (by) list.sort((a,b) => by==="az" ? a.name.localeCompare(b.name) : by==="rows" ? b.rows - a.rows : by==="new" ? new Date(b.reg) - new Date(a.reg) : new Date(a.reg) - new Date(b.reg));
    const pages = Math.max(1, Math.ceil(list.length / PER)); page = Math.min(page, pages);
    const slice = list.slice((page-1)*PER, page*PER);
    $("#empty").classList.toggle("d-none", list.length > 0);
    $("#range").textContent = list.length ? `Showing ${(page-1)*PER+1}–${(page-1)*PER+slice.length} of ${list.length}` : "";
    $("#pager").innerHTML = pages < 2 ? "" : Array.from({length: pages}, (_, i) => `<li class="page-item ${i+1===page?"active":""}"><a class="page-link" href="#" data-p="${i+1}">${i+1}</a></li>`).join("");
    $("#rows").innerHTML = slice.map(s => `<tr>
        <td class="pid">#${s.id}</td>
        <td class="school-cell"><b>${s.name}</b><small><i class="bi bi-envelope"></i>${s.email}</small></td>
        <td><span class="pill pill-cyan">${s.plan}</span></td><td>${statusPill[s.status]}</td>
        <td class="rows">${s.rows.toLocaleString("en-US")}</td><td class="text-muted">${fmt(s.reg)}</td><td class="text-muted">${fmt(s.sub)}</td>
        <td class="text-end"><div class="dropdown"><button class="btn-manage dropdown-toggle" data-bs-toggle="dropdown">Manage</button>
            <ul class="dropdown-menu dropdown-menu-end plan-menu">
                <li><a class="dropdown-item" href="${schoolBase}/${s.id}/analytics?name=${encodeURIComponent(s.name)}"><i class="bi bi-graph-up-arrow"></i>Analytics</a></li>
                <li><a class="dropdown-item" href="${schoolBase}/${s.id}/backups?name=${encodeURIComponent(s.name)}"><i class="bi bi-database-fill"></i>Backups</a></li>
                <li><a class="dropdown-item" href="${schoolBase}/${s.id}/explorer?name=${encodeURIComponent(s.name)}"><i class="bi bi-table"></i>Data Explorer</a></li>
                <li><a class="dropdown-item" href="${schoolBase}/${s.id}/billing?name=${encodeURIComponent(s.name)}"><i class="bi bi-file-earmark-text-fill"></i>Billing</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#" data-login="${s.id}"><i class="bi bi-box-arrow-in-right"></i>Login to Dashboard</a></li>
                <li><a class="dropdown-item" href="${editUrl}?edit=${s.id}"><i class="bi bi-pencil-square"></i>Edit Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item warn" href="#" data-reset="${s.id}"><i class="bi bi-key-fill"></i>Generate Password Setup Link</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item danger" href="#" data-term="${s.id}"><i class="bi bi-trash3-fill"></i>Terminate Account</a></li>
            </ul></div></td></tr>`).join("");
}
const toast = m => { $("#toastMsg").textContent = m; bootstrap.Toast.getOrCreateInstance($("#toast")).show(); };
const find = id => schools.find(s => s.id === +id);
$("#tabs").addEventListener("click", e => { const b = e.target.closest("button"); if (b) { tab = b.dataset.t; page = 1; render(); } });
$("#pager").addEventListener("click", e => { const a = e.target.closest("[data-p]"); if (a) { e.preventDefault(); page = +a.dataset.p; render(); } });
["q","fPlan","fReg","sort"].forEach(id => $("#" + id).addEventListener(id === "q" ? "input" : "change", () => { page = 1; render(); }));
$("#go").addEventListener("click", () => { page = 1; render(); });

$("#rows").addEventListener("click", e => {
    const a = e.target.closest("[data-login],[data-reset],[data-term]"); if (!a) return; e.preventDefault();
    if (a.dataset.login) toast(`Opening ${find(a.dataset.login).name} dashboard…`);
    if (a.dataset.reset) toast(`Password setup link generated for ${find(a.dataset.reset).email}`);
    if (a.dataset.term) { const s = find(a.dataset.term); termId = s.id;
        $("#termText").innerHTML = `This permanently removes <b>${s.name}</b> and its database. This cannot be undone.`;
        $("#termInput").value = ""; $("#termOk").disabled = true; bootstrap.Modal.getOrCreateInstance($("#termModal")).show(); }
});

termInput?.addEventListener('input', (event) => {
    termOk.disabled = event.target.value.trim().replace('#', '') !== termId;
});
</script>
@endpush
