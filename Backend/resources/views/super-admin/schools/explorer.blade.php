@extends('layouts.super-admin')

@section('title', 'Data Explorer')

@section('content')
    <div class="page-head">
        <h1 class="page-title mb-0"><i class="bi bi-table me-2" style="color:var(--sc-cyan)"></i>Data Explorer: <span id="schoolName">{{ request('name', 'School') }}</span></h1>
        <div class="d-flex gap-2">
            <button class="btn btn-accent" id="graphBtn"><i class="bi bi-diagram-3-fill me-2"></i>Relationship Graph</button>
            <a href="{{ route('super-admin.schools') }}" class="btn btn-primary"><i class="bi bi-arrow-left me-2"></i>Back to Schools</a>
        </div>
    </div>

    <div class="readonly-bar">
        <span><i class="bi bi-lock-fill lead-ic"></i>Read-only. Enable edit mode to modify this school's data.</span>
        <div class="d-flex gap-2"><button class="btn-hist" id="histBtn"><i class="bi bi-clock-history me-1"></i>History</button><button class="btn-locked" id="editBtn" disabled><i class="bi bi-lock-fill me-1"></i>Edit disabled in demo</button></div>
    </div>

    <div class="callout"><i class="bi bi-info-circle-fill me-1"></i>Read-only view scoped to <b id="scopeName">{{ request('name', 'School') }}</b> (ID: <span id="scopeId">{{ request()->route('school', '1') }}</span>). Only this school's tenant &amp; dependent tables are shown.</div>

    <section class="row g-3">
        <div class="col-sm-6 col-xl-3"><div class="stat-tile t-cyan"><i class="bi bi-database-fill"></i><div><div class="l">Total rows (scoped)</div><div class="v" id="sRows"></div></div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="stat-tile t-dark"><i class="bi bi-table"></i><div><div class="l">Tables with data</div><div class="v" id="sData"></div></div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="stat-tile t-slate"><i class="bi bi-bank2"></i><div><div class="l">Tenant tables</div><div class="v" id="sTenant"></div></div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="stat-tile t-gold"><i class="bi bi-diagram-3-fill"></i><div><div class="l">Dependent tables</div><div class="v" id="sDep"></div></div></div></div>
    </section>

    <section class="sc-card an-card tb-cyan">
        <div class="card-head align-items-center">
            <h2>Tables with data</h2>
            <div class="d-flex gap-2 flex-wrap align-items-center">
                <div class="type-filter" id="typeFilter"><button class="active" data-t="">All</button><button data-t="tenant">tenant</button><button data-t="dependent">dependent</button></div>
                <input class="form-control form-control-sm" id="filter" style="width:240px">
            </div>
        </div>
        <div class="table-scroll">
            <table class="table explorer-table">
                <thead><tr><th style="width:44px">#</th><th class="sortable" data-s="name">Table <i class="bi bi-arrow-down-up small"></i></th><th style="width:110px">Type</th><th class="sortable text-end" data-s="rows" style="width:110px">Rows <i class="bi bi-arrow-down small"></i></th><th style="width:90px"></th></tr></thead>
                <tbody id="tbl"></tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between p-2 px-3 border-top small text-muted"><span id="count"></span><span>Click a column header to sort</span></div>
    </section>

    <div class="modal fade" id="browseModal" tabindex="-1"><div class="modal-dialog modal-xl modal-dialog-scrollable"><div class="modal-content" style="border-radius:16px">
        <div class="modal-header"><div><h5 class="modal-title mb-0"><i class="bi bi-table me-2" style="color:var(--sc-cyan)"></i><span id="bTitle"></span></h5><small class="text-muted" id="bSub"></small></div><button class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body p-0"><div class="table-responsive"><table class="table explorer-table mb-0"><thead id="bHead"></thead><tbody id="bBody"></tbody></table></div></div>
    </div></div></div>

    <div class="modal fade" id="graphModal" tabindex="-1"><div class="modal-dialog modal-xl modal-dialog-centered"><div class="modal-content" style="border-radius:16px">
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-diagram-3-fill me-2" style="color:var(--sc-cyan)"></i>Relationship Graph</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body"><div class="graph-legend"><span style="--c:var(--sc-cyan)">School</span><span style="--c:var(--sc-slate)">Tenant table</span><span style="--c:var(--sc-gold)">Dependent table</span></div><svg id="graph" viewBox="0 0 800 520" style="width:100%;height:auto"></svg><p class="small text-muted text-center mb-0">Sample relationships — connect this to your schema's foreign keys.</p></div>
    </div></div></div>

    <div class="modal fade" id="histModal" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content" style="border-radius:16px">
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-clock-history me-2" style="color:var(--sc-cyan)"></i>Edit history</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body p-0"><table class="table explorer-table mb-0"><thead><tr><th>When</th><th>User</th><th>Table</th><th>Action</th><th>Record</th></tr></thead><tbody id="hBody"></tbody></table></div>
    </div></div></div>
@endsection

@push('scripts')
<script>
const $ = s => document.querySelector(s);

const params = new URLSearchParams(location.search);
const name = params.get("name") || @json(request('name', 'School'));
const schoolId = @json(request()->route('school', '1'));
$("#schoolName").textContent = name; $("#scopeName").textContent = name; $("#scopeId").textContent = schoolId;
const stats = {rows:51438, withData:341, tenant:377, dependent:82};
$("#sRows").textContent = stats.rows.toLocaleString("en-US"); $("#sData").textContent = stats.withData;
$("#sTenant").textContent = stats.tenant; $("#sDep").textContent = stats.dependent;
$("#filter").placeholder = `Filter ${stats.withData} tables…`;

let tables = [
  ["notification_deliverability_logs","tenant",12112],["login_logs","tenant",6542],["vehicle_trackings","dependent",6123],["notifications","dependent",3949],
  ["audits","tenant",2151],["student_fee_items","tenant",1922],["exam_marks","tenant",994],["asset_depreciation_entries","tenant",974],
  ["assessment_results","tenant",915],["exam_results","tenant",896],["kb_chatbot_messages","dependent",840],["student_attendances","tenant",711],
  ["fee_payments","tenant",640],["homework_submissions","dependent",588],["messages","dependent",540],["student_documents","tenant",502],
  ["timetable_entries","tenant",466],["library_issues","tenant",420],["users","tenant",399],["students","tenant",311],["guardians","tenant",298],
  ["student_guardians","dependent",296],["attendance_summaries","dependent",260],["payroll_items","dependent",214],["leave_requests","tenant",188],
  ["subjects","tenant",52],["transport_routes","tenant",41],["sections","tenant",36],["classes","tenant",18],["staff","tenant",7]
].map(t => ({name:t[0], type:t[1], rows:t[2]}));

let sortBy = "rows", dir = -1, type = "";
function draw() {
  const q = $("#filter").value.trim().toLowerCase();
  const list = tables.filter(t => (!type || t.type === type) && t.name.includes(q))
    .sort((a, b) => sortBy === "name" ? dir * a.name.localeCompare(b.name) : dir * (a.rows - b.rows));
  $("#count").textContent = `Showing ${list.length} of ${tables.length} loaded tables`;
  $("#tbl").innerHTML = list.map((t, i) => `<tr><td class="text-muted">${i + 1}</td><td class="tname">${t.name}</td>
    <td><span class="pill sm ${t.type === "tenant" ? "pill-solid-grey" : "pill-solid-gold"}">${t.type}</span></td>
    <td class="mono">${t.rows.toLocaleString("en-US")}</td><td class="text-end"><button class="btn-browse" data-b="${t.name}"><i class="bi bi-eye-fill"></i>Browse</button></td></tr>`).join("")
    || '<tr><td colspan="5" class="text-center text-muted py-4">No tables match.</td></tr>';
}
$("#filter").addEventListener("input", draw);
$("#typeFilter").addEventListener("click", e => { const b = e.target.closest("button"); if (!b) return; type = b.dataset.t; document.querySelectorAll("#typeFilter button").forEach(x => x.classList.toggle("active", x === b)); draw(); });
document.querySelectorAll("th.sortable").forEach(th => th.addEventListener("click", () => { const s = th.dataset.s; dir = sortBy === s ? -dir : (s === "name" ? 1 : -1); sortBy = s; draw(); }));
draw();

$("#tbl").addEventListener("click", e => {
  const b = e.target.closest("[data-b]"); if (!b) return;
  const t = tables.find(x => x.name === b.dataset.b), n = Math.min(10, t.rows), cols = ["id","school_id","reference","status","created_at"];
  $("#bTitle").textContent = t.name; $("#bSub").textContent = `Showing first ${n} of ${t.rows.toLocaleString("en-US")} rows · read-only · school_id = ${schoolId}`;
  $("#bHead").innerHTML = `<tr>${cols.map(c => `<th>${c}</th>`).join("")}</tr>`;
  $("#bBody").innerHTML = Array.from({length:n}, (_, i) => `<tr><td class="mono" style="text-align:left">${t.rows - i}</td><td>${schoolId}</td><td>${t.name.slice(0, 3).toUpperCase()}-${String(1000 + i * 7)}</td><td>${["active","active","pending","done"][i % 4]}</td><td>2026-11-${String(28 - i).padStart(2, "0")} 10:${String(10 + i * 3).padStart(2, "0")}</td></tr>`).join("");
  bootstrap.Modal.getOrCreateInstance($("#browseModal")).show();
});

const tenants = ["students","staff","exams","fee_payments","users","classes","student_documents","timetable_entries"];
const deps = [["student_guardians","students"],["attendance_summaries","students"],["exam_marks","exams"],["exam_results","exams"],["payroll_items","staff"],["notifications","users"],["student_fee_items","fee_payments"]];
$("#graphBtn").addEventListener("click", () => {
  const cx = 400, cy = 260, R1 = 150, R2 = 235, pos = {}, ang = i => i * 2 * Math.PI / tenants.length - Math.PI / 2;
  let svg = "";
  tenants.forEach((t, i) => pos[t] = [cx + R1 * Math.cos(ang(i)), cy + R1 * Math.sin(ang(i)), ang(i)]);
  const kids = {}; deps.forEach(d => (kids[d[1]] = kids[d[1]] || []).push(d[0]));
  const dnodes = []; Object.entries(kids).forEach(([p, list]) => list.forEach((d, j) => { const a = pos[p][2] + (j - (list.length - 1) / 2) * 0.3; dnodes.push([d, p, cx + R2 * Math.cos(a), cy + R2 * Math.sin(a)]); }));
  svg += tenants.map(t => `<line x1="${cx}" y1="${cy}" x2="${pos[t][0]}" y2="${pos[t][1]}" stroke="#c9d1dd"/>`).join("");
  svg += dnodes.map(d => `<line x1="${pos[d[1]][0]}" y1="${pos[d[1]][1]}" x2="${d[2]}" y2="${d[3]}" stroke="#edc47c" stroke-dasharray="4 3"/>`).join("");
  const node = (x, y, label, fill, tc) => `<g><rect x="${x - 56}" y="${y - 12}" width="112" height="24" rx="12" fill="${fill}"/><text x="${x}" y="${y + 4}" text-anchor="middle" font-size="10" font-weight="600" fill="${tc}">${label}</text></g>`;
  svg += dnodes.map(d => node(d[2], d[3], d[0], "#edc47c", "#2f3b4d")).join("");
  svg += tenants.map(t => node(pos[t][0], pos[t][1], t, "#46566b", "#fff")).join("");
  svg += `<circle cx="${cx}" cy="${cy}" r="42" fill="#2fb8e6"/><text x="${cx}" y="${cy - 2}" text-anchor="middle" font-size="12" font-weight="700" fill="#fff">schools</text><text x="${cx}" y="${cy + 13}" text-anchor="middle" font-size="10" fill="#fff">ID ${schoolId}</text>`;
  $("#graph").innerHTML = svg; bootstrap.Modal.getOrCreateInstance($("#graphModal")).show();
});

$("#histBtn").addEventListener("click", () => {
  $("#hBody").innerHTML = [["2026-11-30 10:12","Super Admin","students","UPDATE","#318"],["2026-11-27 16:40","Super Admin","fee_payments","INSERT","#640"],["2026-11-19 09:05","Raghu","users","UPDATE","#12"]]
    .map(r => `<tr>${r.map((c, i) => i === 3 ? `<td><span class="pill sm pill-cyan">${c}</span></td>` : `<td>${c}</td>`).join("")}</tr>`).join("");
  bootstrap.Modal.getOrCreateInstance($("#histModal")).show();
});
</script>
@endpush
