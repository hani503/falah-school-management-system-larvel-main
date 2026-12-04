@extends('layouts.super-admin')

@section('title', 'Add New Subscription Plan')

@section('content')
    <div class="page-head">
        <h1 class="page-title mb-0">Add New Subscription Plan</h1>
        <a href="{{ route('super-admin.plans') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to plans</a>
    </div>

    <form id="planForm" class="sc-card plan-form needs-validation" novalidate>
        <div class="form-card-head"><i class="bi bi-card-checklist me-2"></i>Plan Details</div>
        <div class="p-4">

            <div class="mb-4">
                <label class="form-label" for="name">Plan Name <span class="req">*</span></label>
                <input class="form-control" id="name" placeholder="e.g., Starter, Growth" required>
                <div class="invalid-feedback">Please enter a plan name.</div>
            </div>

            <label class="form-label">Billing Model <span class="req">*</span></label>
            <div><div class="model-seg" id="modelSeg"></div></div>
            <div class="table-responsive">
                <table class="table table-bordered model-table">
                    <thead><tr><th style="width:110px">Model</th><th>What the school pays</th><th style="width:34%">What happens at the seat limit</th></tr></thead>
                    <tbody id="modelRows"></tbody>
                </table>
            </div>
            <p class="form-hint"><i class="bi bi-lightbulb-fill" style="color:var(--sc-gold)"></i> Per-student and Hybrid recompute seats from the live roll at renewal, so they do <b>not</b> use the overage ledger — that would bill the same students twice.</p>

            <div class="row g-3 mb-3">
                <div class="col-md-4" data-for="flat per tiered">
                    <label class="form-label" for="maxStudents"><span id="maxLbl">Max Students</span> <span class="req">*</span></label>
                    <input type="number" min="1" class="form-control" id="maxStudents" placeholder="e.g., 200" required>
                    <div class="invalid-feedback">Required.</div>
                </div>
                <div class="col-md-4" data-for="hybrid">
                    <label class="form-label" for="bucket">Included Students <span class="req">*</span></label>
                    <input type="number" min="1" class="form-control" id="bucket" placeholder="e.g., 200" required>
                    <div class="form-text">Base price covers this many students.</div>
                </div>
                <div class="col-md-4" data-for="hybrid">
                    <label class="form-label" for="hMax">Max Students (abuse ceiling)</label>
                    <input type="number" min="1" class="form-control" id="hMax" placeholder="e.g., 5000">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="storage">Storage Limit (MB) <span class="req">*</span></label>
                    <input type="number" min="1" class="form-control" id="storage" value="1024" required>
                    <div class="form-text" id="gbHint">1024 MB = 1 GB</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="trialDays">Trial Duration (Days)</label>
                    <input type="number" min="1" class="form-control" id="trialDays" value="14" disabled>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6"><label class="form-label" for="pm"><span id="pmLbl">Monthly Price (₹)</span> <span class="req">*</span></label>
                    <input type="number" step="0.01" min="0" class="form-control" id="pm" placeholder="e.g., 999.00" required><div class="invalid-feedback">Required.</div></div>
                <div class="col-md-6"><label class="form-label" for="py"><span id="pyLbl">Yearly Price (₹)</span> <span class="req">*</span></label>
                    <input type="number" step="0.01" min="0" class="form-control" id="py" placeholder="e.g., 9999.00" required><div class="invalid-feedback">Required.</div></div>
                <div class="col-md-6" data-for="hybrid"><label class="form-label" for="um">Unit rate above bucket — monthly (₹ / student) <span class="req">*</span></label>
                    <input type="number" step="0.01" min="0" class="form-control" id="um" placeholder="e.g., 12.00" required></div>
                <div class="col-md-6" data-for="hybrid"><label class="form-label" for="uy">Unit rate above bucket — yearly (₹ / student) <span class="req">*</span></label>
                    <input type="number" step="0.01" min="0" class="form-control" id="uy" placeholder="e.g., 120.00" required></div>
            </div>

            <div class="form-check form-switch toggle-lg mb-2" data-for="flat" id="overageWrap">
                <input class="form-check-input" type="checkbox" id="overage"><label class="form-check-label" for="overage"><i class="bi bi-arrow-up-right-circle me-1" style="color:var(--sc-cyan)"></i>Allow overage</label>
                <div class="form-text">Off (default): admission is blocked once Max Students is reached. On: the school keeps working and the extra students appear as a line item on their next invoice. Never applies to trial plans.</div>
            </div>

            <div class="hr-soft"></div>

            <h2 class="form-section">Add-ons Offered <small>(optional)</small></h2>
            <p class="form-hint">Schools on this plan can buy these at checkout. Tick <b>Included</b> to bundle one free with the plan instead. Manage the catalogue under <a href="{{ route('super-admin.addons') }}">Plan Add-ons</a>.</p>
            <div class="row g-2 mb-2" id="addons"></div>

            <div class="hr-soft"></div>

            <div class="mb-3">
                <label class="form-label" for="desc">Description</label>
                <textarea class="form-control" id="desc" rows="3" placeholder="Enter a short description of the plan"></textarea>
            </div>

            <div class="hr-soft"></div>

            <div class="d-flex justify-content-between align-items-end flex-wrap gap-2">
                <h2 class="form-section mb-0">Module Permissions <small>(Optional)</small></h2>
                <div class="small"><a href="#" id="permAll" class="text-decoration-none fw-semibold" style="color:var(--sc-cyan)">Select all</a> · <a href="#" id="permNone" class="text-decoration-none text-muted">Clear</a></div>
            </div>
            <p class="form-hint mt-1">Core modules are automatically enabled and cannot be removed.</p>
            <div class="perm-grid mb-2" id="perms"></div>

            <div class="hr-soft"></div>

            <div class="row g-3 toggle-lg">
                <div class="col-md-4"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="isTrial"><label class="form-check-label" for="isTrial" style="color:var(--sc-cyan)"><i class="bi bi-magic me-1"></i>Mark as "Trial Plan"?</label></div></div>
                <div class="col-md-4"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="isPopular"><label class="form-check-label" for="isPopular" style="color:#1f7a52"><i class="bi bi-star-fill me-1"></i>Mark as "Most Popular"?</label></div></div>
                <div class="col-md-4"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="isPublic" checked><label class="form-check-label" for="isPublic"><i class="bi bi-globe2 me-1" style="color:var(--sc-slate)"></i>Visible to schools (Public)</label></div></div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('super-admin.plans') }}" class="btn btn-light">Cancel</a>
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check2-circle me-1"></i>Save Plan</button>
        </div>
    </form>

    <div class="toast-container position-fixed bottom-0 end-0 p-3"><div class="toast text-bg-success border-0" id="toast"><div class="toast-body"><i class="bi bi-check-circle-fill me-1"></i><span id="toastMsg">Plan saved.</span></div></div></div>
@endsection

@push('scripts')
<script>
const $ = s => document.querySelector(s), $$ = s => [...document.querySelectorAll(s)];

const models = {
    flat:   {label:"Flat", icon:"box-seam", pays:"One price, whatever the roll.", limit:'<span class="t-red">Admission is blocked.</span> Unless you switch on <i>Allow overage</i> below, in which case extras are billed next renewal.'},
    per:    {label:"Per student", icon:"mortarboard-fill", pays:"Unit rate × active students, recalculated every cycle. No standing fee.", limit:'<span class="t-green">Never blocked</span> — the bill simply grows. Set Max Students only as an abuse ceiling.'},
    tiered: {label:"Tiered + seat packs", icon:"layers-fill", pays:"Base price for a bucket of seats. To grow, the school buys <b>seat-pack add-ons</b>.", limit:'<span class="t-red">Admission is blocked</span> — that is the prompt to buy a pack. Offer a <i>Seats</i> add-on below, or the school has no way to grow.'},
    hybrid: {label:"Hybrid", icon:"diagram-2-fill", pays:"Base price covers N students, then a unit rate for each one above.", limit:'<span class="t-green">Never blocked</span> — students above the included bucket are billed at the unit rate.'}
};
let model = "flat";
$("#modelSeg").innerHTML = Object.entries(models).map(([k, m]) => `<button type="button" data-m="${k}"><i class="bi bi-${m.icon}"></i>${m.label}</button>`).join("");
$("#modelRows").innerHTML = Object.entries(models).map(([k, m]) => `<tr data-m="${k}"><td><b>${m.label.split(" ")[0]}</b></td><td>${m.pays}</td><td>${m.limit}</td></tr>`).join("");

function applyModel() {
    $$("#modelSeg button").forEach(b => b.classList.toggle("active", b.dataset.m === model));
    $$("#modelRows tr").forEach(r => r.classList.toggle("on", r.dataset.m === model));
    $$("[data-for]").forEach(el => {
        const show = el.dataset.for.split(" ").includes(model);
        el.classList.toggle("d-none", !show);
        el.querySelectorAll("input").forEach(i => { i.disabled = !show; });
    });
    $("#maxLbl").textContent = model === "per" ? "Max Students (abuse ceiling)" : model === "tiered" ? "Seats in base bucket" : "Max Students";
    $("#pmLbl").textContent = model === "per" ? "Rate per student / month (₹)" : model === "hybrid" ? "Base monthly price (₹)" : "Monthly Price (₹)";
    $("#pyLbl").textContent = model === "per" ? "Rate per student / year (₹)"  : model === "hybrid" ? "Base yearly price (₹)"  : "Yearly Price (₹)";
    applyTrial();
}
$("#modelSeg").addEventListener("click", e => { const b = e.target.closest("button"); if (b) { model = b.dataset.m; applyModel(); } });

function applyTrial() {
    const t = $("#isTrial").checked;
    $("#trialDays").disabled = !t;
    const ov = $("#overage"); if (t) ov.checked = false;
    ov.disabled = t || model !== "flat";
}
$("#isTrial").addEventListener("change", applyTrial);

$("#storage").addEventListener("input", e => {
    const mb = +e.target.value || 0;
    $("#gbHint").textContent = `${mb} MB = ${(mb / 1024).toFixed(mb % 1024 ? 2 : 0)} GB`;
});

const addons = [
    ["[Showcase] WhatsApp Channel","Channel",299,2990],["[Showcase] Priority Support","Flat",999,9990],
    ["[Showcase] Online Exams Module","Module",399,3990],["[Showcase] Transport Module","Module",499,4990],
    ["Accounts & Finance (accounts) Module","Module",99,990],["Hostel","Module",500,6000],
    ["Seat Pack — 100 students","Seats",500,5000],["Study Center","Module",50,500]
];
const inr = n => "₹" + n.toLocaleString("en-IN", {minimumFractionDigits:2});
$("#addons").innerHTML = addons.map((a, i) => `<div class="col-md-6"><div class="addon-card" id="ad${i}">
    <div class="form-check ps-0 d-flex align-items-center gap-2"><input class="form-check-input m-0" type="checkbox" id="ac${i}" data-i="${i}"><label for="ac${i}" class="nm">${a[0]}</label><span class="pill pill-solid-cyan ms-1">${a[1]}</span></div>
    <div class="pr">${inr(a[2])}/mo · ${inr(a[3])}/yr</div>
    <div class="inc form-check"><input class="form-check-input" type="checkbox" id="ai${i}" disabled><label for="ai${i}" class="form-check-label">Included free with this plan</label></div></div></div>`).join("");
$("#addons").addEventListener("change", e => {
    if (!e.target.id.startsWith("ac")) return;
    const i = e.target.dataset.i, inc = $("#ai" + i);
    $("#ad" + i).classList.toggle("on", e.target.checked);
    inc.disabled = !e.target.checked; if (!e.target.checked) inc.checked = false;
});

const perms = [["School Website","globe2"],["Homework","pencil-square"],["Library Management","book-half"],["Transport","bus-front-fill"],["Hostel","building"],["Inventory","boxes"],
    ["Asset Management","gem"],["AI Assistant & Analytics","robot"],["Knowledge Base & Chatbot","chat-square-text-fill"],["Study Center","laptop"],["Live Classes","camera-video-fill"],["Accounts & Finance","calculator-fill"],
    ["Front Office","building-fill"],["Lead Management","funnel-fill"],["Communications","megaphone-fill"],["Online Examinations","ui-checks"],["Biometric Attendance","fingerprint"],["CBC / Competency Academics","bullseye"],
    ["Holistic Progress Card","person-arms-up"],["Student Health Records","heart-pulse-fill"],["Apps Center","grid-3x3-gap-fill"],["Parent–Teacher Meetings","people-fill"],["Lesson Planner","journal-check"],["Digital Evaluation (OSM)","pen-fill"],
    ["QR Code Attendance","qr-code"],["Assessment","clipboard-check-fill"],["Surveys & Feedback","bar-chart-fill"],["Student–Teacher Chat","chat-dots-fill"],["Compliance & Governance","shield-check"],["CCTV / Live Surveillance","camera-reels-fill"],
    ["Engagement & Creatives","palette-fill"],["Alumni","mortarboard-fill"],["Classroom Management","easel-fill"],["Lab Management","beaker"],["Canteen & Cashless Campus","egg-fried"],["Online Courses","play-btn-fill"]];
$("#perms").innerHTML = perms.map((p, i) => `<label><input class="form-check-input m-0" type="checkbox" name="perm" value="${p[0]}" id="p${i}"><i class="bi bi-${p[1]}"></i>${p[0]}</label>`).join("");
const setAll = v => $$("[name=perm]").forEach(c => c.checked = v);
$("#permAll").addEventListener("click", e => { e.preventDefault(); setAll(true); });
$("#permNone").addEventListener("click", e => { e.preventDefault(); setAll(false); });

$("#planForm").addEventListener("submit", e => {
    e.preventDefault();
    const f = e.target;
    if (!f.checkValidity()) { f.classList.add("was-validated"); f.querySelector(":invalid").scrollIntoView({behavior:"smooth", block:"center"}); return; }
    const plan = {
        name: $("#name").value.trim(), billing_model: model,
        max_students: +$("#maxStudents").value || null, included_students: +$("#bucket").value || null,
        storage_mb: +$("#storage").value, trial_days: $("#isTrial").checked ? +$("#trialDays").value : null,
        monthly_price: +$("#pm").value, yearly_price: +$("#py").value,
        unit_rate_monthly: +$("#um").value || null, unit_rate_yearly: +$("#uy").value || null,
        allow_overage: $("#overage").checked, description: $("#desc").value.trim(),
        addons: addons.map((a, i) => ({name: a[0], offered: $("#ac" + i).checked, included: $("#ai" + i).checked})).filter(a => a.offered),
        modules: $$("[name=perm]:checked").map(c => c.value),
        is_trial: $("#isTrial").checked, is_popular: $("#isPopular").checked, is_public: $("#isPublic").checked
    };
    console.log("Plan payload →", plan);
    $("#toastMsg").textContent = `Plan “${plan.name}” saved.`;
    bootstrap.Toast.getOrCreateInstance($("#toast")).show();
    f.classList.remove("was-validated");
});

applyModel();
</script>
@endpush
