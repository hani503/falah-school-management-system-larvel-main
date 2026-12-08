@extends('layouts.super-admin')

@section('title', 'Manage Schools')

@section('content')
    <section class="sc-card">
        <div class="p-4 pb-3">
            <div class="page-head mb-3">
                <h1 class="page-title mb-0">Manage Schools<span class="count" id="total"></span></h1>
                <a href="{{ route('super-admin.schools.create') }}" class="btn btn-accent btn-sm"><i class="bi bi-plus-circle-fill me-1"></i>Add New School</a>
            </div>
            <div class="tabs-line mb-3" id="tabs"></div>
            <div class="search-row">
                <div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span><input class="form-control" id="q" placeholder="Search name or email…"></div>
                <select class="form-select" id="fPlan"><option value="">Plan</option></select>
                <select class="form-select" id="fReg"><option value="">Registered</option><option value="30">Last 30 days</option><option value="90">Last 90 days</option><option value="year">This year</option></select>
                <select class="form-select" id="sort"><option value="">Sort</option><option value="new">Newest first</option><option value="old">Oldest first</option><option value="az">Name A–Z</option><option value="rows">Most DB rows</option></select>
                <button class="btn btn-primary px-4" id="go">Search</button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table plan-table">
                <thead><tr><th>ID</th><th>School Details</th><th>Plan</th><th>Status</th>
                    <th>DB Rows <i class="bi bi-info-circle-fill text-muted" data-bs-toggle="tooltip" title="Total rows stored in this school's database"></i></th>
                    <th>Registered</th><th>Subscription</th><th class="text-end">Actions</th></tr></thead>
                <tbody id="rows"></tbody>
            </table>
        </div>
        <div class="text-center text-muted small p-4 d-none" id="empty"><i class="bi bi-bank2 fs-3 d-block mb-1"></i>No schools match your filters.</div>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-3 border-top">
            <small class="text-muted" id="range"></small>
            <ul class="pagination pagination-sm" id="pager"></ul>
        </div>
    </section>

    <div class="modal fade" id="termModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:16px">
                <div class="modal-header border-0"><h5 class="modal-title"><i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>Terminate account</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body pt-0 small"><p id="termText"></p><label class="form-label fw-semibold">Type the school ID to confirm</label><input class="form-control" id="termInput" autocomplete="off"></div>
                <div class="modal-footer border-0"><button class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-danger" id="termOk" disabled>Terminate</button></div>
            </div>
        </div>
    </div>

    <div class="toast-container position-fixed bottom-0 end-0 p-3"><div class="toast text-bg-success border-0" id="toast"><div class="toast-body"><i class="bi bi-check-circle-fill me-1"></i><span id="toastMsg"></span></div></div></div>
@endsection

@push('scripts')
<script>
const $ = s => document.querySelector(s);

const totals = {all:734, active:174, inactive:19, suspended:535, expiring:45};
let schools = [
    [1,  "YUG INTERNATIONAL SCHOOL","contact@projectworlds.com","Enterprise Plan","active",35975,"2026-02-25","2027-02-26"],
    [618,"SRI VANI HIGH SCHOOL","rahulkumarjha523166@gmail.com","Trial Plan","active",8363,"2026-10-09","2027-10-09"],
    [346,"MONTESSORI SCHOOL & Jr. COLLEGE","admin@montessoritanuku.com","Basic Plan","active",6532,"2026-08-09","2027-10-08"],
    [172,"SUDHAKAR","cloudwaveindia@gmail.com","Trial Plan","active",6430,"2026-07-08","2030-09-19"],
    [469,"DPS Ismailabad","care@assettechnologies.in","Trial Plan","active",4850,"2026-09-04","2027-03-31"],
    [470,"UV International School","uv@gmail.com","Growth Plan","active",3146,"2026-09-04","2027-09-04"],
    [429,"General Raj School","asset22c@gmail.com","Trial Plan","active",2195,"2026-08-27","2027-04-27"],
    [702,"Little Angels Public School","little.angels@gmail.com","Growth Plan","active",1820,"2026-11-18","2027-11-18"],
    [695,"Kore School","info@koreschool.in","Growth Plan","expiring",1402,"2026-01-12","2026-12-20"],
    [688,"Hage International","hage@hageintl.org","Enterprise Plan","active",12410,"2026-02-02","2027-02-02"],
    [640,"Bright Future School","admin@brightfuture.org","Basic Plan","inactive",980,"2026-03-15","2026-09-15"],
    [511,"Koilel Forces Academy","fenwickcyril@gmail.com","Trial Plan","suspended",210,"2026-10-02","2026-11-01"],
    [455,"SR Public School","ataur9802@gmail.com","Trial Plan","suspended",340,"2026-09-01","2026-10-01"],
    [402,"MyAppClass","kalals90@gmail.com","Trial Plan","expiring",520,"2026-11-20","2026-12-19"]
].map(a => ({id:a[0], name:a[1], email:a[2], plan:a[3], status:a[4], rows:a[5], reg:a[6], sub:a[7]}));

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
                <li><a class="dropdown-item warn" href="#" data-reset="${s.id}"><i class="bi bi-key-fill"></i>Security Reset</a></li>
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
    if (a.dataset.reset) toast(`Security reset email sent to ${find(a.dataset.reset).email}`);
    if (a.dataset.term) { const s = find(a.dataset.term); termId = s.id;
        $("#termText").innerHTML = `This permanently removes <b>${s.name}</b> and its database. This cannot be undone.`;
        $("#termInput").value = ""; $("#termOk").disabled = true; bootstrap.Modal.getOrCreateInstance($("#termModal")).show(); }
});
$("#termInput").addEventListener("input", e => { $("#termOk").disabled = e.target.value.trim().replace("#","") !== String(termId); });
$("#termOk").addEventListener("click", () => {
    schools = schools.filter(s => s.id !== termId); bootstrap.Modal.getInstance($("#termModal")).hide(); render(); toast("School terminated.");
});
document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
render();
</script>
@endpush
