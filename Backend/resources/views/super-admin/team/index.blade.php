@extends('layouts.super-admin')

@section('title', 'Superadmin Team')

@section('content')
    <section class="sc-card">
        <div class="p-4 pb-3">
            <div class="page-head mb-3">
                <h1 class="page-title mb-0">Superadmin Team<span class="count" id="total"></span></h1>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-cyan btn-sm" data-bs-toggle="modal" data-bs-target="#guideModal"><i class="bi bi-question-circle-fill me-1"></i>Quick Guide</button>
                    <a href="{{ route('super-admin.team.create') }}" class="btn btn-accent btn-sm"><i class="bi bi-plus-circle-fill me-1"></i>Add Team Member</a>
                </div>
            </div>
            <div class="tabs-line mb-3" id="tabs"></div>
            <div class="search-row">
                <div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span><input class="form-control" id="q" placeholder="Search name or email…"></div>
                <select class="form-select" id="sort">
                    <option value="">Sort</option>
                    <option value="new">Newest first</option>
                    <option value="old">Oldest first</option>
                    <option value="az">Name A–Z</option>
                    <option value="za">Name Z–A</option>
                </select>
                <button class="btn btn-primary px-4" id="go">Search</button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table plan-table">
                <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Schools</th><th>Created</th><th class="text-end">Actions</th></tr></thead>
                <tbody id="rows"></tbody>
            </table>
        </div>
        <div class="text-center text-muted small p-4 d-none" id="empty"><i class="bi bi-person-x fs-3 d-block mb-1"></i>No team members match your search.</div>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-3 border-top">
            <small class="text-muted" id="range"></small>
            <ul class="pagination pagination-sm" id="pager"></ul>
        </div>
    </section>

    <div class="modal fade" id="guideModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content guide-card" style="border-radius:16px">
                <div class="modal-header"><h5 class="modal-title">Permissions Guide</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="blk"><h4><span class="dot-slate"></span>Root Superadmin</h4>Full control over the entire ecosystem. Can manage billing, servers and all global settings.</div>
                    <div class="blk"><h4><span class="dot-gold"></span>Group Admin</h4>For multi-branch owners, regional managers, franchise partners and support staff.
                        <ul>
                            <li>Access only to assigned schools.</li>
                            <li>Gets the Branch Overview dashboard comparing those schools.</li>
                            <li>Cannot create or delete schools.</li>
                            <li>Cannot access Platform Settings.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="delModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:16px">
                <div class="modal-header border-0"><h5 class="modal-title"><i class="bi bi-trash3-fill text-danger me-2"></i>Delete team member</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body pt-0 small" id="delText"></div>
                <div class="modal-footer border-0"><button class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-danger" id="delOk">Delete</button></div>
            </div>
        </div>
    </div>

    <div class="toast-container position-fixed bottom-0 end-0 p-3"><div class="toast text-bg-success border-0" id="toast"><div class="toast-body"><i class="bi bi-check-circle-fill me-1"></i><span id="toastMsg"></span></div></div></div>
@endsection

@push('scripts')
<script>
const $ = s => document.querySelector(s);

let team = [
    {id:37646, name:"Ogbuanu Chidozie Chidi Abuja", email:"glohewsofficial@gmail.com", role:"root", created:"2026-10-21"},
    {id:37862, name:"Probe User 042", email:"probe.user.042@example.invalid", role:"root", created:"2026-11-30"},
    {id:7730,  name:"Raghav Raghuvanshi", email:"raghava@yahoomail.com", role:"root", created:"2026-08-08"},
    {id:28932, name:"Raghu", email:"raghu@gmail.com", role:"root", created:"2026-08-20"},
    {id:37664, name:"rem", email:"ww@mailinator.com", role:"root", created:"2026-10-23"},
    {id:37860, name:"SA-PLAT-PROBE", email:"sa-plat-probe@example.test", role:"root", created:"2026-11-30"},
    {id:1,     name:"Super Admin", email:"superadmin@example.com", role:"root", created:null, me:true},
    {id:36508, name:"uday karmakar", email:"uday@gmail.com", role:"root", created:"2026-09-14"},
    {id:35798, name:"Vikash", email:"vikash@gmail.com", role:"root", created:"2026-09-04"},
    {id:34120, name:"Neha Kapoor", email:"neha.kapoor@example.com", role:"root", created:"2026-07-12"},
    {id:37010, name:"Priya Nair", email:"priya.nair@sunriseschools.in", role:"group", schools:3, created:"2026-11-02"},
    {id:36844, name:"Mohammed Faisal", email:"faisal@greenvalley.edu", role:"group", schools:5, created:"2026-10-19"},
    {id:36120, name:"Anita Desai", email:"anita.desai@brightfuture.org", role:"group", schools:2, created:"2026-09-28"},
    {id:35511, name:"Rohan Mehta", email:"rohan@kidzonefranchise.com", role:"group", schools:8, created:"2026-08-30"},
    {id:34905, name:"Sunita Rao", email:"sunita.rao@southregion.in", role:"group", schools:4, created:"2026-08-11"},
    {id:33702, name:"Arjun Patel", email:"arjun.patel@patelgroup.in", role:"group", schools:6, created:"2026-07-22"},
    {id:32258, name:"Lakshmi Iyer", email:"lakshmi@supportdesk.in", role:"group", schools:1, created:"2026-07-05"},
    {id:31090, name:"Kabir Singh", email:"kabir.singh@franchise.in", role:"group", schools:3, created:"2026-06-18"}
];
let tab = "all", page = 1, delId = null;
const PER = 10;
const fmt = d => d ? new Date(d).toLocaleDateString("en-GB", {day:"2-digit", month:"short", year:"numeric"}) : "N/A";
const tabDefs = [["all","All",()=>true],["root","Root",m=>m.role==="root"],["group","Group Admin",m=>m.role==="group"]];
const editUrl = @json(route('super-admin.team.create'));

function render() {
    $("#total").textContent = team.length + " total";
    $("#tabs").innerHTML = tabDefs.map(t => `<button data-t="${t[0]}" class="${tab===t[0]?"active":""}">${t[1]}<small>${team.filter(t[2]).length}</small></button>`).join("");
    const q = $("#q").value.trim().toLowerCase(), by = $("#sort").value;
    let list = team.filter(tabDefs.find(t => t[0] === tab)[2]).filter(m => (m.name + " " + m.email).toLowerCase().includes(q));
    if (by) list = [...list].sort((a,b) => by==="az" ? a.name.localeCompare(b.name) : by==="za" ? b.name.localeCompare(a.name)
                     : by==="new" ? new Date(b.created||0) - new Date(a.created||0) : new Date(a.created||0) - new Date(b.created||0));
    const pages = Math.max(1, Math.ceil(list.length / PER)); page = Math.min(page, pages);
    const slice = list.slice((page - 1) * PER, page * PER);
    $("#empty").classList.toggle("d-none", list.length > 0);
    $("#range").textContent = list.length ? `Showing ${(page-1)*PER + 1}–${(page-1)*PER + slice.length} of ${list.length}` : "";
    $("#pager").innerHTML = pages < 2 ? "" : Array.from({length: pages}, (_, i) => `<li class="page-item ${i+1===page?"active":""}"><a class="page-link" href="#" data-p="${i+1}">${i+1}</a></li>`).join("");
    $("#rows").innerHTML = slice.map(m => `<tr class="${m.email.endsWith(".invalid") ? "flag" : ""}">
        <td class="pid">#${m.id}</td>
        <td class="pname">${m.name}${m.me ? ' <span class="pill pill-solid-cyan sm ms-1">You</span>' : ""}</td>
        <td class="email">${m.email}</td>
        <td>${m.role === "root" ? '<span class="pill pill-solid-grey">Root</span>' : '<span class="pill pill-solid-gold">Group Admin</span>'}</td>
        <td class="muted-sm">${m.role === "root" ? "Global Access" : m.schools + " school" + (m.schools > 1 ? "s" : "")}</td>
        <td class="text-muted">${fmt(m.created)}</td>
        <td class="text-end"><div class="dropdown"><button class="btn-manage dropdown-toggle" data-bs-toggle="dropdown">Manage</button>
            <ul class="dropdown-menu dropdown-menu-end plan-menu">
                <li><a class="dropdown-item" href="${editUrl}?edit=${m.id}"><i class="bi bi-pencil-square"></i>Edit Member</a></li>
                <li><a class="dropdown-item" href="#" data-reset="${m.id}"><i class="bi bi-key-fill"></i>Send Password Reset</a></li>
                ${m.role === "group" ? `<li><a class="dropdown-item" href="#"><i class="bi bi-bank2"></i>Assigned Schools (${m.schools})</a></li>` : ""}
                <li><hr class="dropdown-divider"></li>
                <li>${m.me ? '<span class="dropdown-item danger disabled"><i class="bi bi-trash3-fill"></i>Delete<i class="bi bi-lock-fill ms-auto text-muted"></i></span>'
                           : `<a class="dropdown-item danger" href="#" data-del="${m.id}"><i class="bi bi-trash3-fill"></i>Delete</a>`}</li>
            </ul></div></td></tr>`).join("");
}
const toast = msg => { $("#toastMsg").textContent = msg; bootstrap.Toast.getOrCreateInstance($("#toast")).show(); };
$("#tabs").addEventListener("click", e => { const b = e.target.closest("button"); if (b) { tab = b.dataset.t; page = 1; render(); } });
$("#pager").addEventListener("click", e => { const a = e.target.closest("[data-p]"); if (a) { e.preventDefault(); page = +a.dataset.p; render(); } });
["input","change"].forEach(ev => { $("#q").addEventListener(ev, () => { page = 1; render(); }); });
$("#sort").addEventListener("change", render); $("#go").addEventListener("click", () => { page = 1; render(); });
$("#rows").addEventListener("click", e => {
    const r = e.target.closest("[data-reset]"), d = e.target.closest("[data-del]");
    if (r) { e.preventDefault(); toast(`Password reset email sent to ${team.find(m => m.id === +r.dataset.reset).email}`); }
    if (d) { e.preventDefault(); const m = team.find(x => x.id === +d.dataset.del); delId = m.id;
        $("#delText").innerHTML = `Remove <b>${m.name}</b> (${m.email}) from the superadmin team? They will lose access immediately.`;
        bootstrap.Modal.getOrCreateInstance($("#delModal")).show(); }
});
$("#delOk").addEventListener("click", () => {
    team = team.filter(m => m.id !== delId); bootstrap.Modal.getInstance($("#delModal")).hide(); render(); toast("Team member deleted.");
});
render();
</script>
@endpush
