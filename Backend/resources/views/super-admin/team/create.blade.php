@extends('layouts.super-admin')

@section('title', 'Add Superadmin Team Member')

@section('content')
    <div class="page-head">
        <h1 class="page-title mb-0">Add Superadmin Team Member</h1>
        <a href="{{ route('super-admin.team') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to team</a>
    </div>

    <div class="row g-3 align-items-start">
        <div class="col-lg-8">
            <form id="memberForm" class="sc-card plan-form needs-validation" novalidate>
                <div class="form-card-head"><i class="bi bi-person-plus-fill me-2"></i>Account Details</div>
                <div class="p-4">
                    <div class="mb-3">
                        <label class="form-label" for="fullName">Full Name</label>
                        <input class="form-control" id="fullName" placeholder="Enter Full Name" autocomplete="off" required>
                        <div class="invalid-feedback">Please enter the full name.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="email">Email Address</label>
                        <input type="email" class="form-control" id="email" placeholder="Enter Email" autocomplete="off" required>
                        <div class="invalid-feedback">Please enter a valid email address.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="pw">Password</label>
                        <div class="input-group has-validation">
                            <input type="password" class="form-control" id="pw" placeholder="Enter Password" autocomplete="new-password" required>
                            <button class="btn btn-outline-secondary" type="button" id="showPw" aria-label="Show password"><i class="bi bi-eye"></i></button>
                            <div class="invalid-feedback">Password does not meet the rules below.</div>
                        </div>
                        <div class="form-text">Min 8 characters, must include uppercase and numbers.</div>
                        <div class="rules" id="rules"></div>
                    </div>

                    <div class="hr-soft"></div>

                    <label class="form-label">Admin Type</label>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6"><label class="type-opt on" data-t="root"><input class="form-check-input" type="radio" name="adminType" value="root" checked>
                            <span class="ic" style="background:var(--sc-slate)"><i class="bi bi-shield-fill-check"></i></span><span><b>Root Superadmin</b><small>Global Access</small></span></label></div>
                        <div class="col-md-6"><label class="type-opt" data-t="group"><input class="form-check-input" type="radio" name="adminType" value="group">
                            <span class="ic" style="background:var(--sc-gold);color:var(--sc-slate-dark)"><i class="bi bi-diagram-3-fill"></i></span><span><b>Group Admin</b><small>Scoped to selected branches</small></span></label></div>
                    </div>

                    <div id="schoolWrap" class="d-none">
                        <label class="form-label">Assigned Schools <span class="req">*</span> <small class="text-muted fw-normal" id="pickCount">0 selected</small></label>
                        <input class="form-control form-control-sm mb-2" id="schoolSearch" placeholder="Search schools…">
                        <div class="school-pick" id="schoolList"></div>
                        <div class="text-danger small mt-1 d-none" id="schoolErr">Select at least one school for a Group Admin.</div>
                    </div>
                </div>
                <div class="form-actions">
                    <a href="{{ route('super-admin.team') }}" class="btn btn-light">Cancel</a>
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check2-circle me-1"></i>Create Account</button>
                </div>
            </form>
        </div>

        <div class="col-lg-4">
            <aside class="sc-card guide-card">
                <div class="card-head"><h2 class="card-title mb-0" style="font-size:.9rem">Permissions Guide</h2></div>
                <div class="p-3">
                    <div class="blk active" id="g-root"><h4><span class="dot-slate"></span>Root Superadmin</h4>Full control over the entire ecosystem. Can manage billing, servers and all global settings.</div>
                    <div class="blk" id="g-group"><h4><span class="dot-gold"></span>Group Admin</h4>For multi-branch owners, regional managers, franchise partners and support staff.
                        <ul>
                            <li>Access only to assigned schools.</li>
                            <li>Gets the Branch Overview dashboard comparing those schools.</li>
                            <li>Cannot create or delete schools.</li>
                            <li>Cannot access Platform Settings.</li>
                        </ul>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    <div class="toast-container position-fixed bottom-0 end-0 p-3"><div class="toast text-bg-success border-0" id="toast"><div class="toast-body"><i class="bi bi-check-circle-fill me-1"></i><span id="toastMsg"></span></div></div></div>
@endsection

@push('scripts')
<script>
const $ = s => document.querySelector(s), $$ = s => [...document.querySelectorAll(s)];

const rules = [["At least 8 characters", v => v.length >= 8], ["One uppercase letter", v => /[A-Z]/.test(v)], ["One number", v => /\d/.test(v)]];
function checkPw() {
    const v = $("#pw").value;
    $("#rules").innerHTML = rules.map(r => { const ok = r[1](v); return `<span class="rule ${ok ? "ok" : ""}"><i class="bi bi-${ok ? "check-circle-fill" : "circle"}"></i>${r[0]}</span>`; }).join("");
    $("#pw").setCustomValidity(rules.every(r => r[1](v)) ? "" : "weak");
}
$("#pw").addEventListener("input", checkPw); checkPw();
$("#showPw").addEventListener("click", () => {
    const show = $("#pw").type === "password"; $("#pw").type = show ? "text" : "password";
    $("#showPw i").className = "bi bi-" + (show ? "eye-slash" : "eye");
});

const schools = ["Sunrise Public School","Green Valley Academy","Bright Future School","DPS Ismailabad","Montessori School & Jr. College","SSVP 3.0","Sri Vani High School","Little Angels","Kore School","Hage International","Koilel Forces Academy","SR Public School"];
$("#schoolList").innerHTML = schools.map(s => `<label><input class="form-check-input m-0" type="checkbox" name="school" value="${s}"><span>${s}</span></label>`).join("");
const type = () => $("[name=adminType]:checked").value;
function applyType() {
    const t = type();
    $$(".type-opt").forEach(o => o.classList.toggle("on", o.dataset.t === t));
    $("#g-root").classList.toggle("active", t === "root"); $("#g-group").classList.toggle("active", t === "group");
    $("#schoolWrap").classList.toggle("d-none", t !== "group");
}
$$("[name=adminType]").forEach(r => r.addEventListener("change", applyType));
$("#schoolList").addEventListener("change", () => { $("#pickCount").textContent = $$("[name=school]:checked").length + " selected"; $("#schoolErr").classList.add("d-none"); });
$("#schoolSearch").addEventListener("input", e => {
    const q = e.target.value.toLowerCase();
    $$("#schoolList label").forEach(l => l.classList.toggle("d-none", !l.textContent.toLowerCase().includes(q)));
});

$("#memberForm").addEventListener("submit", e => {
    e.preventDefault();
    const f = e.target, picked = $$("[name=school]:checked").map(c => c.value);
    const needSchools = type() === "group" && picked.length === 0;
    $("#schoolErr").classList.toggle("d-none", !needSchools);
    if (!f.checkValidity() || needSchools) { f.classList.add("was-validated"); (f.querySelector(":invalid") || $("#schoolErr")).scrollIntoView({behavior:"smooth", block:"center"}); return; }
    const member = {name: $("#fullName").value.trim(), email: $("#email").value.trim(), password: $("#pw").value, role: type(), schools: type() === "group" ? picked : "global"};
    console.log("Team member payload →", {...member, password: "••••••••"});
    $("#toastMsg").textContent = `Account created for ${member.name}.`;
    bootstrap.Toast.getOrCreateInstance($("#toast")).show();
    f.reset(); f.classList.remove("was-validated"); checkPw(); applyType(); $("#pickCount").textContent = "0 selected";
});
applyType();
</script>
@endpush
