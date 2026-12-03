@extends('layouts.super-admin')

@section('title', 'Platform Console')

@section('content')
        <section class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge-console mb-2"><i class="bi bi-activity me-1"></i>PLATFORM CONSOLE</span>
                <h1 class="greeting mb-0"><span id="hello">Good Evening</span>, Super 👋</h1>
                <div class="text-muted small">Platform overview — <span id="now"></span></div>
            </div>
            <div class="live-feed">
                <span class="lbl"><i class="bi bi-broadcast me-1"></i>LIVE FEED</span>
                <span class="text-muted">— Anil Verma (Parent) · Dec 02, 2026 05:02 PM</span>
                <span class="lbl"><i class="bi bi-key-fill me-1"></i>User Logged In — Anil Verma</span>
            </div>
        </section>

        <section class="row g-3" id="kpis"></section>

        <div class="row g-3">
            <div class="col-xl-8">
                <section class="sc-card h-100">
                    <div class="hub-head">
                        <h2 class="card-title mb-1"><i class="bi bi-grid-3x3-gap-fill me-2 ic-cyan"></i>Platform Hub</h2>
                        <div class="text-muted small mb-3"><b class="ic-cyan" id="count">43</b> tools — everything you run the platform with, in one place</div>
                        <div class="d-flex flex-wrap gap-2">
                            <input class="form-control form-control-sm" id="toolSearch" placeholder="Search tools..." style="max-width:210px">
                            <div class="hub-filters" id="filters"></div>
                        </div>
                    </div>
                    <div class="tool-grid" id="tools"></div>
                </section>
            </div>

            <div class="col-xl-4">
                <section class="sc-card h-100">
                    <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                        <div><h2 class="card-title mb-0">Live Activity</h2><div class="text-muted small">Registrations, payments &amp; logins</div></div>
                        <button class="icon-btn" aria-label="Expand"><i class="bi bi-arrows-angle-expand"></i></button>
                    </div>
                    <div class="activity" id="activity"></div>
                </section>
            </div>
        </div>

        <!-- ===== Row: revenue / subscriptions / pending / largest ===== -->
        <div class="row g-3">
            <div class="col-md-6 col-xl-3"><section class="sc-card h-100">
                <div class="card-head"><div><h2 class="card-title mb-0" style="font-size:.8125rem">Revenue Overview</h2><div class="sub">Subscriptions — last 6 months · lifetime ₹218,023</div></div></div>
                <div class="p-3"><svg id="revChart" viewBox="0 0 330 240" style="width:100%;height:auto"></svg></div>
            </section></div>

            <div class="col-md-6 col-xl-3"><section class="sc-card h-100">
                <div class="card-head"><div><h2 class="card-title mb-0" style="font-size:.8125rem">Subscription Profile</h2><div class="sub">Active vs inactive schools</div></div></div>
                <div class="p-3">
                    <div class="donut-wrap">
                        <div class="donut">
                            <svg viewBox="0 0 100 100" width="96" height="96" style="transform:rotate(-90deg)" fill="none" stroke-width="9" stroke-linecap="round">
                                <circle cx="50" cy="50" r="42" stroke="#eef1f6"/>
                                <circle cx="50" cy="50" r="42" stroke="#1f7a52" stroke-dasharray="63.3 264"/>
                            </svg>
                            <div class="c"><b>24%</b><small>Active</small></div>
                        </div>
                        <div class="flex-fill">
                            <div class="legend-row"><span class="d" style="background:#1f7a52"></span>Active<b>172</b></div>
                            <div class="legend-row"><span class="d" style="background:var(--sc-red)"></span>Inactive<b>559</b></div>
                            <div class="legend-row"><span class="d" style="background:var(--sc-cyan)"></span>Total<b>731</b></div>
                        </div>
                    </div>
                    <div class="section-label">Platform Demographics</div>
                    <div class="row g-2">
                        <div class="col-6"><div class="demo-tile demo-cyan"><b>3,625</b><small>Students</small></div></div>
                        <div class="col-6"><div class="demo-tile demo-green"><b>458</b><small>Staff</small></div></div>
                        <div class="col-6"><div class="demo-tile demo-purple"><b>8,836</b><small>Users</small></div></div>
                        <div class="col-6"><div class="demo-tile demo-green"><b>731</b><small>Schools</small></div></div>
                    </div>
                </div>
            </section></div>

            <div class="col-md-6 col-xl-3"><section class="sc-card h-100">
                <div class="card-head"><div><h2 class="card-title mb-0" style="font-size:.8125rem"><i class="bi bi-file-earmark-text-fill ic-green me-1"></i>Pending Orders</h2><div class="sub">Awaiting verification</div></div><div class="head-actions"><button class="btn-soft">View all</button></div></div>
                <div class="list-scroll" id="pendingList"></div>
            </section></div>

            <div class="col-md-6 col-xl-3"><section class="sc-card h-100">
                <div class="card-head"><div><h2 class="card-title mb-0" style="font-size:.8125rem"><i class="bi bi-trophy-fill ic-green me-1"></i>Largest Schools</h2><div class="sub">By user count</div></div><div class="head-actions"><button class="btn-soft">View all</button><button class="btn-outline-soft"><i class="bi bi-arrows-angle-expand"></i></button></div></div>
                <div class="list-scroll" id="largestList"></div>
            </section></div>
        </div>

        <!-- ===== Row: registrations / expiring / health / errors ===== -->
        <div class="row g-3">
            <div class="col-md-6 col-xl-3"><section class="sc-card h-100">
                <div class="card-head"><div><h2 class="card-title mb-0" style="font-size:.8125rem"><i class="bi bi-building-add ic-green me-1"></i>New Registrations</h2><div class="sub">Latest schools to join</div></div><div class="head-actions"><button class="btn-soft">View all</button><button class="btn-outline-soft"><i class="bi bi-arrows-angle-expand"></i></button></div></div>
                <div class="list-scroll" id="newList"></div>
            </section></div>

            <div class="col-md-6 col-xl-3"><section class="sc-card h-100">
                <div class="card-head"><div><h2 class="card-title mb-0" style="font-size:.8125rem"><i class="bi bi-hourglass-split ic-green me-1"></i>Expiring Soon</h2><div class="sub">Renewals coming up</div></div><div class="head-actions"><button class="btn-soft">View all</button><button class="btn-outline-soft"><i class="bi bi-arrows-angle-expand"></i></button></div></div>
                <div class="list-scroll" id="expiringList"></div>
            </section></div>

            <div class="col-md-6 col-xl-3"><section class="sc-card h-100">
                <div class="card-head"><div><h2 class="card-title mb-0" style="font-size:.8125rem"><i class="bi bi-heart-pulse-fill ic-green me-1"></i>System Health</h2><div class="sub">multischoolv2</div></div><div class="head-actions"><button class="btn-soft">Health Center</button></div></div>
                <div class="p-3">
                    <div class="row g-2 mb-3">
                        <div class="col-4"><div class="health-tile ok"><b>ONLINE</b><small>Database</small></div></div>
                        <div class="col-4"><div class="health-tile"><b>163.33 MB</b><small>DB Size</small></div></div>
                        <div class="col-4"><div class="health-tile ok"><b>Optimal</b><small>Load</small></div></div>
                    </div>
                    <div class="meter-row"><span>Disk — 23.61 GB of 96.73 GB</span><b>24%</b></div><div class="meter"><span style="width:24%"></span></div>
                    <div class="meter-row"><span>RAM — 7.8 GB total</span><b>37%</b></div><div class="meter"><span style="width:37%"></span></div>
                    <div class="capacity"><span>Est. concurrent capacity</span><b>~2,500 users</b></div>
                </div>
            </section></div>

            <div class="col-md-6 col-xl-3"><section class="sc-card h-100">
                <div class="card-head"><div><h2 class="card-title mb-0" style="font-size:.8125rem"><i class="bi bi-bug-fill ic-green me-1"></i>Application Errors</h2><div class="sub">Latest from the log</div></div><div class="head-actions"><button class="btn-soft">Open logs</button></div></div>
                <div class="healthy">
                    <div class="ok-ic"><i class="bi bi-check-lg"></i></div>
                    <div class="fw-semibold ic-green small">System is healthy</div>
                    <div class="text-muted" style="font-size:.6875rem">No recent application errors found in the log.</div>
                </div>
            </section></div>
        </div>
@endsection

@push('scripts')
<script>
// ---- Greeting / clock ----
const tick = () => {
  const d = new Date(), h = d.getHours();
  hello.textContent = h < 12 ? "Good Morning" : h < 17 ? "Good Afternoon" : "Good Evening";
  now.textContent = d.toLocaleDateString("en-US", {weekday:"long", month:"long", day:"2-digit", year:"numeric"}) + " · " + d.toLocaleTimeString();
};
tick(); setInterval(tick, 1000);

// ---- KPI cards with sparklines ----
const C = {cyan:"#2fb8e6", green:"#3aa876", dgreen:"#1f7a52", purple:"#7c5cf0", red:"#e5566a", gold:"#edc47c", coral:"#f0956b", slate:"#46566b", teal:"#1fa99a"};
const spark = (pts, col, id) => {
  const w = 200, h = 55, step = w / (pts.length - 1);
  const line = pts.map((p, i) => `${i ? "L" : "M"}${(i * step).toFixed(1)},${(h - p * h).toFixed(1)}`).join(" ");
  return `<svg class="spark" viewBox="0 0 ${w} ${h}" preserveAspectRatio="none"><defs><linearGradient id="g${id}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="${col}" stop-opacity=".35"/><stop offset="1" stop-color="${col}" stop-opacity="0"/></linearGradient></defs><path d="${line} L${w},${h} L0,${h}Z" fill="url(#g${id})"/><path d="${line}" fill="none" stroke="${col}" stroke-width="2"/></svg>`;
};
const kpis = [
  ["731","Schools on Platform","bank",C.cyan,[.3,.35,.55,.5,.6,.7,.6,.75],""],
  ["172","Active Subscriptions","rocket-takeoff-fill",C.green,[.3,.4,.35,.55,.5,.7,.6,.75],""],
  ["₹500","Revenue This Month","cash-stack",C.dgreen,[.2,.4,.35,.5,.45,.65,.6,.7],'<span class="kpi-tag down">↓ 99%</span>'],
  ["3","Online Right Now","people-fill",C.purple,[.5,.55,.5,.6,.55,.6,.58,.62],'<span class="kpi-tag live">● Live</span>'],
  ["78","Pending Orders","file-earmark-text-fill",C.red,[.8,.75,.6,.5,.45,.4,.35,.3],""]
];
document.getElementById("kpis").innerHTML = kpis.map((k, i) => `
  <div class="col-6 col-lg"><div class="sc-card kpi">
    <div class="kpi-icon" style="background:${k[3]}"><i class="bi bi-${k[2]}"></i></div>${k[5]}
    <div class="kpi-value">${k[0]}</div><div class="kpi-label">${k[1]}</div>${spark(k[4], k[3], i)}
  </div></div>`).join("");

// ---- Platform Hub ----
const tools = [
 ["Schools","bank","cyan","Schools"],["Add School","plus-lg","green","Schools"],["Team","people-fill","purple","Admin"],["Support Desk","headset","red","Admin"],["Onboarding Templates","clipboard-check","gold","Content"],["Schools Report","table","teal","Schools"],["Attendance Report","clipboard2-check","gold","Schools"],
 ["Plans","box-seam","gold","Billing"],["Payments","credit-card","green","Billing"],["Payment Gateways","card-list","cyan","Billing"],["Comms Wallet","wallet2","teal","Billing"],["Comms Rates","coin","gold","Billing"],["SMS Gateways","chat-dots","purple","Server"],["Fees Report","receipt","red","Billing"],
 ["Landing Page","puzzle","purple","Website"],["Landing Templates","palette","red","Website"],["Pages","file-earmark-text","cyan","Website"],["Website Menu","list","slate","Website"],["Blog","rss","coral","Website"],["Knowledge Base","book","teal","Content"],["Sitemap","diagram-3","green","Website"],
 ["Certificate Templates","award","gold","Content"],["Canvas Designer","brush","purple","Content"],["Ready Templates","files","cyan","Content"],["App Distribution","phone","green","Server"],["AI Analytics","pie-chart-fill","red","Admin"],["Face Vectors","person-check","teal","Admin"],["Content Safety","shield-check","red","Content"],
 ["Theme Engine","paint-bucket","red","Website"],["Server Health","heart-pulse","red","Server"],["Software Updates","cloud-arrow-down","cyan","Server"],["Backup Center","database","green","Server"],["Storage Center","hdd","gold","Server"],["Infrastructure","server","slate","Server"],["Cron Monitor","clock-history","teal","Server"]
];
const cats = ["All","Schools","Billing","Website","Content","Server","Admin"];
let cat = "All";
const renderTools = () => {
  const q = toolSearch.value.toLowerCase();
  document.getElementById("tools").innerHTML = tools
    .filter(t => (cat === "All" || t[3] === cat) && t[0].toLowerCase().includes(q))
    .map(t => `<a href="#" class="tool-tile"><i class="bi bi-${t[1]}" style="background:${C[t[2]]}"></i>${t[0]}</a>`).join("");
  filters.innerHTML = cats.map(c => `<button class="${c === cat ? "active" : ""}" data-c="${c}">${c}</button>`).join("");
};
filters.addEventListener("click", e => { if (e.target.dataset.c) { cat = e.target.dataset.c; renderTools(); } });
toolSearch.addEventListener("input", renderTools);
renderTools();

// ---- Live activity ----
const acts = [["school admin (School admin)","05:53 PM"],["Amit Sharma (Teacher)","05:30 PM"],["school admin (School admin)","05:12 PM"],["Amit Sharma (Teacher)","05:05 PM"],["Anil Verma (Parent)","05:02 PM"],["Anil Verma (Parent)","05:02 PM"],["school admin (School admin)","05:02 PM"],["school admin (School admin)","05:01 PM"]];
document.getElementById("activity").innerHTML = acts.map(a => `
  <div class="activity-item"><span class="ic"><i class="bi bi-key-fill"></i></span>
    <div><div class="t">User Logged In</div><div class="s">${a[0]}</div></div>
    <div class="time">Dec 02<br>${a[1]}</div></div>`).join("");

// ---- Revenue overview (smooth line) ----
(function () {
  const labels = ["Jul","Aug","Sep","Oct","Nov","Dec"], vals = [103000,3000,17000,42000,53000,0];
  const X0 = 52, X1 = 310, Y0 = 10, Y1 = 190, MAX = 120000;
  const px = i => X0 + i * (X1 - X0) / (vals.length - 1), py = v => Y1 - v / MAX * (Y1 - Y0);
  const P = vals.map((v, i) => [px(i), py(v)]);
  let d = `M${P[0][0]},${P[0][1]}`;
  for (let i = 0; i < P.length - 1; i++) {            // Catmull-Rom → cubic Bézier
    const p0 = P[i - 1] || P[i], p1 = P[i], p2 = P[i + 1], p3 = P[i + 2] || p2;
    d += ` C${p1[0] + (p2[0] - p0[0]) / 6},${p1[1] + (p2[1] - p0[1]) / 6} ${p2[0] - (p3[0] - p1[0]) / 6},${p2[1] - (p3[1] - p1[1]) / 6} ${p2[0]},${p2[1]}`;
  }
  const grid = [0,20000,40000,60000,80000,100000,120000].map(v => `<line x1="${X0}" x2="${X1}" y1="${py(v)}" y2="${py(v)}" stroke="#eef1f6"/><text x="${X0 - 8}" y="${py(v) + 3}" text-anchor="end" font-size="9" fill="#8a94a6">${v}</text>`).join("");
  const xl = labels.map((l, i) => `<text x="${px(i)}" y="212" text-anchor="middle" font-size="9" fill="#8a94a6">${l}</text>`).join("");
  const dots = P.map(p => `<circle cx="${p[0]}" cy="${p[1]}" r="3.5" fill="#fff" stroke="#1f7a52" stroke-width="1.5"/>`).join("");
  revChart.innerHTML = `<defs><linearGradient id="rg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#3aa876" stop-opacity=".25"/><stop offset="1" stop-color="#3aa876" stop-opacity="0"/></linearGradient></defs>
    ${grid}${xl}<path d="${d} L${X1},${Y1} L${X0},${Y1}Z" fill="url(#rg)"/><path d="${d}" fill="none" stroke="#1f7a52" stroke-width="1.8"/>${dots}`;
})();

// ---- List widgets ----
const avColors = [C.cyan, C.red, C.gold, C.teal, C.purple, C.green, C.coral];
const ini = n => n.replace(/[^A-Za-z ]/g, "").split(" ").filter(Boolean).slice(0, 2).map(w => w[0].toUpperCase()).join("");
function renderList(id, rows, c1, c2) {      // row: [name, sub, right1, right2]
  document.getElementById(id).innerHTML = rows.map((r, i) => `
    <div class="li"><div class="li-av" style="background:${avColors[i % avColors.length]}">${ini(r[0])}</div>
      <div class="li-main"><div class="li-t">${r[0]}</div><div class="li-s">${r[1]}</div></div>
      <div class="li-r"><span class="${c1}">${r[2]}</span>${r[3] ? `<span class="tag ${c2}">${r[3]}</span>` : ""}</div></div>`).join("");
}
renderList("pendingList", [
  ["YUG INTERNATIONAL SCHOOL","Enterprise Plan · Nov 27, 2026","₹5,000","Pending"],
  ["Hage","Enterprise Plan · Nov 24, 2026","₹50,000","Pending"],
  ["Little Angels","ONLY WEBSITE · Nov 24, 2026","₹2,500","Pending"],
  ["Kore School","Growth Plan · Nov 23, 2026","₹1,000","Pending"],
  ["YUG INTERNATIONAL SCHOOL","ONLY WEBSITE · Nov 22, 2026","₹2,500","Pending"],
  ["YUG INTERNATIONAL SCHOOL","Enterprise Plan · Nov 20, 2026","₹10,000","Pending"]], "", "tag-pending");
renderList("largestList", [
  ["DPS Ismailabad","care@assettechnologies.in · 8146466…","2,459 users"],
  ["MONTESSORI SCHOOL & Jr. C…","admin@montessoritanuku.com · 9164…","1,381 users"],
  ["SSVP 3.0","rahulthakur01@gmail.com · 70083699…","888 users"],
  ["SUDHAKAR","cloudwaveindia@gmail.com · 92124689…","818 users"],
  ["SRI VANI HIGH SCHOOL","rahulkumarjha523166@gmail.com · 863…","602 users"],
  ["YUG INTERNATIONAL SCHOOL","contact@projectworlds.ca · 626305…","599 users"]], "tag tag-users", "");
renderList("newList", [
  ["Koilel Forces Academy","fenwickcyril@gmail.com · +2547296…","Dec 01, 2026","New"],
  ["MyAppClass","kalals90@gmail.com · +9195108822…","Dec 01, 2026","New"],
  ["SR Public School","ataur9802@gmail.com · 96783500…","Dec 01, 2026","New"],
  ["KHOKHA IDEAL ACADEMY","manikhossain@infoexbd.com · 014…","Dec 01, 2026","New"],
  ["Rukmani public school","rukmani@gmail.com · 98100000…","Nov 30, 2026","New"]], "tag tag-new", "tag-new");
renderList("expiringList", [
  ["ABC","schoolprashasan@gmail.com · 980…","Dec 04, 2026","0 days left"],
  ["Priyanshu Sangle","itzpriyanshu990@gmail.com · 9822…","Dec 05, 2026","1 day left"],
  ["gg","test@al.com · 8899778899","Dec 06, 2026","2 days left"],
  ["Boss Public Engineering Insti…","sd2704200@gmail.com · +9175510…","Dec 06, 2026","2 days left"],
  ["test school","test@school.com · 9000000000","Dec 08, 2026","4 days left"]], "tag tag-due", "text-muted fw-normal");
</script>
@endpush
