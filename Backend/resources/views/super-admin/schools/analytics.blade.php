@extends('layouts.super-admin')

@section('title', 'School Analytics')

@section('content')
    <div class="page-head">
        <div>
            <a href="{{ route('super-admin.schools') }}" class="small text-muted text-decoration-none no-print"><i class="bi bi-arrow-left me-1"></i>Back to Schools</a>
            <h1 class="page-title mb-0 mt-1">Analytics for: <span id="schoolName">{{ isset($school) ? $school->name : request('name', 'School') }}</span></h1>
        </div>
        <div class="d-flex gap-2 no-print">
            <button class="btn btn-slate-red" id="exPdf"><i class="bi bi-file-earmark-pdf-fill me-2"></i>Export PDF</button>
            <button class="btn btn-primary" id="exXls"><i class="bi bi-file-earmark-excel-fill me-2"></i>Export Excel</button>
        </div>
    </div>

    <section class="row g-3">
        <div class="col-6 col-xl-3"><div class="kpi-box kpi-slate"><div class="l">Total Students</div><div class="v" id="kStudents"></div></div></div>
        <div class="col-6 col-xl-3"><div class="kpi-box kpi-cyan"><div class="l">Total Staff</div><div class="v" id="kStaff"></div></div></div>
        <div class="col-6 col-xl-3"><div class="kpi-box kpi-gold"><div class="l">Total Fees collected</div><div class="v" id="kCollected"></div></div></div>
        <div class="col-6 col-xl-3"><div class="kpi-box kpi-red"><div class="l">Fee Due</div><div class="v" id="kDue"></div></div></div>
    </section>

    <div class="row g-3">
        <div class="col-xl-4 d-flex flex-column gap-3">
            <section class="sc-card an-card tb-red">
                <div class="card-head"><h2>Subscription &amp; Limits</h2></div>
                <div class="p-4">
                    <div class="plan-line mb-1">Current Plan: <b id="planName"></b></div>
                    <div class="mb-3">Subscription ends on: <b id="planEnds"></b></div>
                    <hr class="hr-soft my-3">
                    <div class="plan-line mb-1" style="font-size:1.15rem">Student Limit</div>
                    <div class="mb-3"><b id="limUsed"></b> out of <b id="limMax"></b> students used.</div>
                    <div class="limit-bar"><span id="limBar"></span></div>
                </div>
                <div class="foot no-print"><a href="{{ route('super-admin.plans') }}" class="btn btn-accent">Manage Subscription</a></div>
            </section>

            <section class="sc-card an-card tb-dark">
                <div class="card-head"><h2>Module Setup Status</h2></div>
                <div class="px-4 py-2" id="modules"></div>
            </section>
        </div>

        <div class="col-xl-5 d-flex flex-column gap-3">
            <section class="sc-card an-card tb-coral">
                <div class="card-head"><h2>New Student Admissions (Last 12 Months)</h2></div>
                <div class="p-3 chart-box">
                    <div class="legend-inline"><span><span class="sw" style="background:#d9f1fa;border:1px solid var(--sc-cyan)"></span>New Students</span></div>
                    <svg id="admChart" viewBox="0 0 560 300"></svg>
                </div>
            </section>

            <section class="sc-card an-card tb-gold">
                <div class="card-head"><h2>Financial Health (Paid vs Due)</h2></div>
                <div class="p-3 chart-box text-center">
                    <div class="legend-inline" id="finLegend"></div>
                    <div class="mx-auto" style="max-width:240px"><svg id="finChart" viewBox="0 0 200 200"></svg></div>
                    <div class="small text-muted mt-2">Total Invoiced: <span id="finTotal"></span></div>
                </div>
            </section>
        </div>

        <div class="col-xl-3 d-flex flex-column gap-3">
            <section class="sc-card an-card tb-slate">
                <div class="card-head"><h2>Avg Attendance (30 Days)</h2></div>
                <div class="p-4 text-center">
                    <div class="big-pct" id="attPct"></div>
                    <div class="text-muted my-2" id="attTxt"></div>
                    <div class="thin-bar"><span id="attBar"></span></div>
                </div>
            </section>

            <section class="sc-card an-card tb-cyan">
                <div class="card-head"><h2>User Breakdown</h2></div>
                <div class="p-3 chart-box text-center">
                    <div class="legend-inline" id="userLegend"></div>
                    <div class="mx-auto" style="max-width:190px"><svg id="userChart" viewBox="0 0 200 200"></svg></div>
                </div>
            </section>

            <section class="sc-card an-card tb-dark">
                <div class="card-head"><h2>Storage Breakdown (MB)</h2></div>
                <div class="p-3 chart-box text-center">
                    <div class="legend-inline" id="storLegend"></div>
                    <div class="mx-auto" style="max-width:210px"><svg id="storChart" viewBox="0 0 200 200"></svg></div>
                </div>
            </section>
        </div>
    </div>

    <section class="sc-card cal-card">
        <div class="form-card-head">School Calendar</div>
        <div class="cal-toolbar">
            <div class="d-flex gap-2">
                <div class="fc-view">
                    <button id="prev" aria-label="Previous month"><i class="bi bi-chevron-left"></i></button>
                    <button id="next" aria-label="Next month"><i class="bi bi-chevron-right"></i></button>
                </div>
                <button class="fc-btn cyan" id="todayBtn">today</button>
            </div>
            <h3 id="calTitle"></h3>
            <div class="fc-view" id="viewSeg"><button class="active" data-v="month">month</button><button data-v="list">list</button></div>
        </div>
        <div id="calBody"></div>
    </section>
@endsection

@push('scripts')
<script>
const $ = s => document.querySelector(s), $$ = s => document.querySelectorAll(s);

const P = {slate:"#46566b", dark:"#2f3b4d", cyan:"#2fb8e6", gold:"#edc47c", coral:"#f0956b", red:"#e5566a", grey:"#8a94a6", light:"#c9d1dd"};
const params = new URLSearchParams(location.search);
const data = {
  name: params.get("name") || @json(isset($school) ? $school->name : request('name', 'YUG INTERNATIONAL SCHOOL')),
  students: 311, staff: 7, collected: 1451800, due: 5078501, discount: 87100,
  plan: @json(isset($school) ? $school->resolvedPlanName() : 'Enterprise Plan'),
  ends: @json(isset($school) && $school->subscription_expires_at ? $school->subscription_expires_at->format('Y-m-d') : '2027-02-26'),
  limit: @json(isset($school) && $school->plan?->max_students ? $school->plan->max_students : 15000),
  attendance: {present: 0, total: 475},
  admissions: [0, 280, 0, 0, 0, 0, 0, 0, 0, 0, 18, 12],
  users: [["student",311,P.slate],["parent",298,P.red],["teacher",5,P.cyan],["accountant",1,P.gold],["librarian",1,P.coral],["receptionist",1,P.grey],["school_admin",1,P.dark]],
  storage: [["Student Docs",312,P.cyan],["Logos",104,P.gold]],
  modules: [["Academic Session","Configured"],["Classes & Sections","Configured"],["Subjects","Configured"],["Payment Gateway","Configured"],["Fees Assigned","Done"]]
};
const inr = n => "₹" + n.toLocaleString("en-IN");

$("#schoolName").textContent = data.name;
$("#kStudents").textContent = data.students; $("#kStaff").textContent = data.staff;
$("#kCollected").textContent = inr(data.collected); $("#kDue").textContent = inr(data.due);
$("#planName").textContent = data.plan;
$("#planEnds").textContent = new Date(data.ends).toLocaleDateString("en-GB", {day:"numeric", month:"long", year:"numeric"});
$("#limUsed").textContent = data.students; $("#limMax").textContent = data.limit.toLocaleString("en-US");
const pctUsed = Math.round(data.students / data.limit * 100);
$("#limBar").style.width = Math.max(pctUsed, 2) + "%"; $("#limBar").textContent = pctUsed + "%";
$("#modules").innerHTML = data.modules.map(m => `<div class="status-row"><span>${m[0]}</span><span class="pill pill-solid-cyan"><i class="bi bi-check-lg"></i>${m[1]}</span></div>`).join("");
const attPct = Math.round(data.attendance.present / data.attendance.total * 100) || 0;
$("#attPct").textContent = attPct + "%"; $("#attTxt").textContent = `Present: ${data.attendance.present} / ${data.attendance.total}`; $("#attBar").style.width = attPct + "%";

const legend = (el, items) => $(el).innerHTML = items.map(i => `<span><span class="sw" style="background:${i[2]}"></span>${i[0]}</span>`).join("");
function donut(el, items, thick) {
  const R = 100 - thick / 2, C = 2 * Math.PI * R, total = items.reduce((a, i) => a + i[1], 0); let off = 0;
  $(el).innerHTML = `<g transform="rotate(-90 100 100)">` + items.map(i => {
    const len = i[1] / total * C, seg = `<circle cx="100" cy="100" r="${R}" fill="none" stroke="${i[2]}" stroke-width="${thick}" stroke-dasharray="${len} ${C - len}" stroke-dashoffset="${-off}"><title>${i[0]}: ${i[1].toLocaleString("en-IN")}</title></circle>`;
    off += len; return seg; }).join("") + `</g>`;
}
function smooth(P2) {
  let d = `M${P2[0][0]},${P2[0][1]}`;
  for (let i = 0; i < P2.length - 1; i++) { const a = P2[i-1] || P2[i], b = P2[i], c = P2[i+1], e = P2[i+2] || c;
    d += ` C${b[0] + (c[0]-a[0])/6},${b[1] + (c[1]-a[1])/6} ${c[0] - (e[0]-b[0])/6},${c[1] - (e[1]-b[1])/6} ${c[0]},${c[1]}`; }
  return d;
}

(function () {
  const X0 = 44, X1 = 546, Y0 = 14, Y1 = 220, MAX = 300, n = data.admissions.length;
  const x = i => X0 + i * (X1 - X0) / (n - 1), y = v => Y1 - Math.min(v, MAX) / MAX * (Y1 - Y0);
  const months = data.admissions.map((_, i) => new Date(2026, i, 1).toLocaleDateString("en-US", {month:"short", year:"numeric"}));
  const pts = data.admissions.map((v, i) => [x(i), y(v)]);
  const grid = [0,100,200,300].map(v => `<line x1="${X0}" x2="${X1}" y1="${y(v)}" y2="${y(v)}" stroke="#e6ebf2"/><text x="${X0-8}" y="${y(v)+3}" text-anchor="end">${v}</text>`).join("")
    + months.map((m, i) => `<line x1="${x(i)}" x2="${x(i)}" y1="${Y0}" y2="${Y1}" stroke="#eef1f6"/><text transform="translate(${x(i)},${Y1+14}) rotate(-45)" text-anchor="end">${m}</text>`).join("");
  const line = smooth(pts);
  $("#admChart").innerHTML = `${grid}<path d="${line} L${X1},${Y1} L${X0},${Y1}Z" fill="${P.cyan}" fill-opacity=".18"/><path d="${line}" fill="none" stroke="${P.cyan}" stroke-width="1.6"/>`
    + pts.map((p, i) => `<circle cx="${p[0]}" cy="${p[1]}" r="3" fill="#fff" stroke="${P.cyan}"><title>${months[i]}: ${data.admissions[i]} new students</title></circle>`).join("");
})();

const fin = [["Collected", data.collected, P.cyan], ["Due", data.due, P.red], ["Discount", data.discount, P.gold]];
legend("#finLegend", fin); donut("#finChart", fin, 34);
$("#finTotal").textContent = inr(data.collected + data.due + data.discount);
legend("#userLegend", data.users); donut("#userChart", data.users, 50);
legend("#storLegend", data.storage); donut("#storChart", data.storage, 34);

const events = [["2026-12-12","Half-yearly exams begin","exam"],["2026-12-19","Parent–teacher meeting","event"],["2026-12-25","Christmas Day","holiday"],["2026-12-31","Winter break begins","holiday"],["2027-01-03","School reopens","event"],["2027-01-26","Republic Day","holiday"]];
const evMap = {}; events.forEach(e => (evMap[e[0]] = evMap[e[0]] || []).push(e));
const iso = d => `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,"0")}-${String(d.getDate()).padStart(2,"0")}`;
let view = new Date(new Date().getFullYear(), new Date().getMonth(), 1), mode = "month";
function drawCal() {
  $("#calTitle").textContent = view.toLocaleDateString("en-US", {month:"long", year:"numeric"});
  $$("#viewSeg button").forEach(b => b.classList.toggle("active", b.dataset.v === mode));
  if (mode === "list") {
    const m = events.filter(e => e[0].startsWith(iso(view).slice(0, 7)));
    $("#calBody").innerHTML = `<div class="cal-list">${m.length ? m.map(e => `<div class="li"><span class="li-av ev-${e[2]}" style="${e[2]==="exam" ? "color:var(--sc-slate-dark)" : ""}">${+e[0].slice(8)}</span><div class="li-main"><div class="li-t">${e[1]}</div><div class="li-s">${new Date(e[0]).toLocaleDateString("en-GB", {weekday:"long", day:"numeric", month:"long"})}</div></div></div>`).join("") : '<div class="text-muted small py-4 text-center">No events this month.</div>'}</div>`;
    return;
  }
  const first = new Date(view.getFullYear(), view.getMonth(), 1), start = new Date(first); start.setDate(1 - first.getDay());
  const weeks = Math.ceil((first.getDay() + new Date(view.getFullYear(), view.getMonth() + 1, 0).getDate()) / 7), todayIso = iso(new Date());
  let cells = ["Sun","Mon","Tue","Wed","Thu","Fri","Sat"].map(d => `<div class="fc-dow">${d}</div>`).join("");
  for (let i = 0; i < weeks * 7; i++) { const d = new Date(start); d.setDate(start.getDate() + i); const k = iso(d);
    cells += `<div class="fc-cell ${d.getMonth() !== view.getMonth() ? "other" : ""} ${k === todayIso ? "today" : ""}">${d.getDate()}${(evMap[k] || []).map(e => `<span class="fc-ev ev-${e[2]}" title="${e[1]}">${e[1]}</span>`).join("")}</div>`; }
  $("#calBody").innerHTML = `<div class="fc-grid">${cells}</div>`;
}
$("#prev").onclick = () => { view.setMonth(view.getMonth() - 1); drawCal(); };
$("#next").onclick = () => { view.setMonth(view.getMonth() + 1); drawCal(); };
$("#todayBtn").onclick = () => { const t = new Date(); view = new Date(t.getFullYear(), t.getMonth(), 1); drawCal(); };
$("#viewSeg").onclick = e => { const b = e.target.closest("button"); if (b) { mode = b.dataset.v; drawCal(); } };
drawCal();

$("#exPdf").onclick = () => window.print();
$("#exXls").onclick = () => {
  const rows = [["Metric","Value"],["School",data.name],["Total students",data.students],["Total staff",data.staff],["Fees collected",data.collected],["Fee due",data.due],["Discount",data.discount],
    ["Plan",data.plan],["Subscription ends",data.ends],["Student limit",data.limit],["Attendance % (30 days)",attPct],[],["Month","New admissions"],
    ...data.admissions.map((v, i) => [new Date(2026, i, 1).toLocaleDateString("en-US", {month:"short", year:"numeric"}), v]),[],["User role","Count"],...data.users.map(u => [u[0], u[1]])];
  const csv = "\ufeff" + rows.map(r => r.map(c => `"${String(c).replace(/"/g, '""')}"`).join(",")).join("\n");
  const a = Object.assign(document.createElement("a"), {href: URL.createObjectURL(new Blob([csv], {type:"text/csv;charset=utf-8"})), download: `analytics-${data.name.replace(/\W+/g, "-").toLowerCase()}.csv`});
  a.click(); URL.revokeObjectURL(a.href);
};
</script>
@endpush
