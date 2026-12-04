@extends('layouts.super-admin')

@section('title', 'Subscription Plans')

@section('content')
    <section class="sc-card">
        <div class="p-4 pb-3">
            <div class="page-head mb-3">
                <h1 class="page-title mb-0">Subscription Plans<span class="count" id="total"></span></h1>
                <a href="{{ route('super-admin.plans.create') }}" class="btn btn-accent"><i class="bi bi-plus-circle-fill me-2"></i>Add New Plan</a>
            </div>
            <div class="tabs-line mb-3" id="tabs"></div>
            <div class="search-row">
                <div class="input-group"><span class="input-group-text"><i class="bi bi-search"></i></span><input class="form-control" id="q" placeholder="Search plans…"></div>
                <select class="form-select" id="sort">
                    <option value="id">Newest first</option>
                    <option value="name">Name A–Z</option>
                    <option value="price">Price: low to high</option>
                    <option value="schools">Most schools</option>
                </select>
                <button class="btn btn-primary px-4" id="go">Search</button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table plan-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Plan Name</th>
                        <th>Type</th>
                        <th>Visibility</th>
                        <th>Schools</th>
                        <th>Capacity</th>
                        <th>Storage</th>
                        <th>Monthly Price</th>
                        <th>Yearly Price</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="rows"></tbody>
            </table>
        </div>
        <div class="text-center text-muted small p-4 d-none" id="empty"><i class="bi bi-inbox fs-3 d-block mb-1"></i>No plans match your search.</div>
    </section>

    <div class="modal fade" id="delModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:16px">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><i class="bi bi-trash3-fill text-danger me-2"></i>Move schools &amp; delete</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body pt-0">
                    <p class="small" id="delText"></p>
                    <label class="form-label small fw-semibold">Move schools to</label>
                    <select class="form-select" id="delTarget"></select>
                </div>
                <div class="modal-footer border-0">
                    <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-danger" id="delOk">Move &amp; delete</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
const $ = s => document.querySelector(s);

let plans = [
    {id:29, name:"Base with Limit", type:"paid", pub:true,  schools:1,   cap:"Up to 150 students",    gb:1, m:499,   y:4990},
    {id:28, name:"ONLY WEBSITE", type:"paid", pub:true,  schools:2,   cap:"Up to 5,000 students",  gb:1, m:2500,  y:7500},
    {id:10, name:"Per Student — Pay As You Grow", type:"paid", pub:true, schools:14, cap:"Billed per student", gb:5, m:12, y:120, per:true},
    {id:8,  name:"Basic Plan", type:"paid", pub:false, schools:10,  cap:"Up to 5,000 students",  gb:1, m:10000, y:100000},
    {id:3,  name:"Enterprise Plan", type:"paid", pub:true, schools:65, cap:"Up to 15,000 students", gb:5, m:5000,  y:50000},
    {id:2,  name:"Growth Plan", type:"paid", pub:true,  schools:50,  cap:"Up to 5,000 students",  gb:3, m:1000,  y:10000},
    {id:1,  name:"Trial Plan", type:"trial", days:30, pub:true, schools:592, cap:"Up to 10,000 students", gb:1, m:0, y:0, popular:false}
];
let tab = "all";
const money = n => "₹" + n.toLocaleString("en-IN", {minimumFractionDigits:2, maximumFractionDigits:2});
const tabDefs = [["all","All",p=>true],["paid","Paid",p=>p.type==="paid"],["trial","Trial",p=>p.type==="trial"],["popular","Popular",p=>p.popular],["unused","Unused",p=>p.schools===0]];
const editUrl = @json(route('super-admin.plans.create'));

function render() {
    $("#total").textContent = plans.length + " total";
    $("#tabs").innerHTML = tabDefs.map(t => `<button data-t="${t[0]}" class="${tab===t[0]?"active":""}">${t[1]}<small>${plans.filter(t[2]).length}</small></button>`).join("");
    const q = $("#q").value.trim().toLowerCase(), by = $("#sort").value;
    const def = tabDefs.find(t => t[0] === tab)[2];
    const list = plans.filter(def).filter(p => p.name.toLowerCase().includes(q))
        .sort((a,b) => by==="name" ? a.name.localeCompare(b.name) : by==="price" ? a.m-b.m : by==="schools" ? b.schools-a.schools : b.id-a.id);
    $("#empty").classList.toggle("d-none", list.length > 0);
    $("#rows").innerHTML = list.map(p => `<tr>
        <td class="pid">#${p.id}</td><td class="pname">${p.name}</td>
        <td>${p.type==="trial" ? `<span class="pill pill-solid-cyan"><i class="bi bi-magic"></i>Trial · ${p.days} days</span>` : `<span class="pill pill-solid-green">Paid</span>`}</td>
        <td>${p.pub ? `<span class="pill pill-solid-green"><i class="bi bi-globe2"></i>Public</span>` : `<span class="pill pill-solid-grey"><i class="bi bi-eye-slash-fill"></i>Hidden</span>`}</td>
        <td><span class="pill pill-dark"><i class="bi bi-bank2"></i>${p.schools}</span></td>
        <td><span class="pill pill-solid-cyan">${p.cap}</span></td>
        <td class="text-muted">${p.gb} GB</td>
        <td class="price">${money(p.m)}${p.per ? " <small>/student</small>" : ""}</td>
        <td class="price">${money(p.y)}${p.per ? " <small>/student</small>" : ""}</td>
        <td class="text-end"><div class="dropdown"><button class="btn-manage dropdown-toggle" data-bs-toggle="dropdown">Manage</button>
            <ul class="dropdown-menu dropdown-menu-end plan-menu">
                <li><a class="dropdown-item" href="${editUrl}?edit=${p.id}"><i class="bi bi-pencil-square"></i>Edit Plan</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-bank2"></i>View Schools (${p.schools})</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item danger" href="#" data-del="${p.id}"><i class="bi bi-trash3-fill"></i>${p.schools ? "Move Schools &amp; Delete" : "Delete"}${p.schools ? '<i class="bi bi-lock-fill ms-auto text-muted"></i>' : ""}</a></li>
            </ul></div></td></tr>`).join("");
}
$("#tabs").addEventListener("click", e => { const b = e.target.closest("button"); if (b) { tab = b.dataset.t; render(); } });
$("#q").addEventListener("input", render); $("#sort").addEventListener("change", render); $("#go").addEventListener("click", render);

let delId = null;
$("#rows").addEventListener("click", e => {
    const a = e.target.closest("[data-del]"); if (!a) return; e.preventDefault();
    const p = plans.find(x => x.id === +a.dataset.del); delId = p.id;
    $("#delText").innerHTML = p.schools ? `<b>${p.name}</b> has <b>${p.schools}</b> school${p.schools>1?"s":""}. Choose a plan to move them to before deleting.` : `Delete <b>${p.name}</b>? This can't be undone.`;
    $("#delTarget").innerHTML = plans.filter(x => x.id !== p.id).map(x => `<option value="${x.id}">${x.name}</option>`).join("");
    $("#delTarget").parentElement.classList.toggle("d-none", !p.schools);
    bootstrap.Modal.getOrCreateInstance($("#delModal")).show();
});
$("#delOk").addEventListener("click", () => {
    const p = plans.find(x => x.id === delId), t = plans.find(x => x.id === +$("#delTarget").value);
    if (t && p.schools) t.schools += p.schools;
    plans = plans.filter(x => x.id !== delId);
    bootstrap.Modal.getInstance($("#delModal")).hide(); render();
});
render();
</script>
@endpush
