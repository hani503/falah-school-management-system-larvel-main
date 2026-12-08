@extends('layouts.super-admin')

@section('title', 'Add New School')

@section('content')
    <div class="page-head">
        <div><h1 class="page-title mb-1">Add New School</h1><p class="page-sub">Provision a new tenant — school, admin account &amp; subscription in one step</p></div>
        <a href="{{ route('super-admin.schools') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to Schools</a>
    </div>

    <div class="row g-3 align-items-start">
        <div class="col-lg-8">
            <form id="schoolForm" class="plan-form school-form needs-validation d-flex flex-column gap-3" novalidate>
                <section class="sc-card">
                    <div class="step-head"><span class="step-num">1</span><div><h3>School &amp; Admin Details</h3><small>The school's name and the person who will run it.</small></div></div>
                    <div class="p-4"><div class="row g-3">
                        <div class="col-md-6"><label class="form-label" for="sName">School Name <span class="req">*</span></label><input class="form-control" id="sName" placeholder="e.g. Sunrise International School" required><div class="invalid-feedback">Required.</div></div>
                        <div class="col-md-6"><label class="form-label" for="aName">School Admin Name <span class="req">*</span></label><input class="form-control" id="aName" placeholder="Full name of the principal / owner" required><div class="invalid-feedback">Required.</div></div>
                        <div class="col-md-6"><label class="form-label" for="aEmail">School Admin Email <span class="req">*</span></label><input type="email" class="form-control" id="aEmail" placeholder="Login credentials go to this address" required><div class="invalid-feedback">Enter a valid email.</div></div>
                        <div class="col-md-6"><label class="form-label" for="aPhone">School / Admin Mobile Number</label><input type="tel" class="form-control" id="aPhone" placeholder="e.g. +1 234 567 8900" pattern="[0-9+\- \(\)]{7,20}"><div class="invalid-feedback">Enter a valid number.</div></div>
                    </div></div>
                </section>

                <section class="sc-card">
                    <div class="step-head"><span class="step-num">2</span><div><h3>Subscription</h3><small>Pick the plan and the initial billing period.</small></div></div>
                    <div class="p-4"><div class="row g-3">
                        <div class="col-md-6"><label class="form-label" for="plan">Subscription Plan <span class="req">*</span></label>
                            <select class="form-select" id="plan" required><option value="">— Select a plan —</option></select>
                            <div class="invalid-feedback">Please pick a plan.</div><div class="form-text" id="planHint"></div></div>
                        <div class="col-md-6"><label class="form-label">Initial Subscription Period <span class="req">*</span></label>
                            <div><div class="period-seg" id="period"><button type="button" data-v="monthly" class="active"><i class="bi bi-calendar me-1"></i>Monthly</button><button type="button" data-v="yearly"><i class="bi bi-calendar3 me-1"></i>Yearly</button></div></div></div>
                        <div class="col-md-6"><label class="form-label" for="expiry">Custom Expiration Date <span class="opt">(optional)</span></label>
                            <input type="date" class="form-control" id="expiry">
                            <div class="form-text">Leave empty to auto-calculate from the Monthly/Yearly choice. Set a date to override.</div></div>
                        <div class="col-md-6 d-flex align-items-end"><span class="expiry-preview" id="expiryPreview"></span></div>
                    </div></div>
                </section>

                <section class="sc-card">
                    <div class="step-head"><span class="step-num">3</span><div><h3>Onboarding <span class="fw-normal text-muted" style="font-size:.8125rem">(optional)</span></h3><small>Pre-seed the new school with a ready-made academic structure.</small></div></div>
                    <div class="p-4"><label class="form-label" for="tpl">Onboarding Template</label>
                        <select class="form-select" id="tpl"><option value="">— None (admin sets up manually) —</option><option>CBSE (K–12, India)</option><option>ICSE / ISC</option><option>State Board</option><option>IB (International Baccalaureate)</option><option>Cambridge (IGCSE / A-Level)</option></select>
                        <div class="form-text">Pre-seeds classes, subjects, grades and fee types; the school inherits the template's region. Leave as "None" to let the school admin run the onboarding wizard themselves.</div></div>
                </section>

                <section class="sc-card">
                    <div class="step-head"><span class="step-num">4</span><div><h3>Billing</h3><small>Record what this school is charged and what has been paid. The school goes live either way.</small></div></div>
                    <div class="p-4">
                        <label class="form-label">Payment <span class="req">*</span></label>
                        <div class="pay-grid" id="pay"></div>
                        <div class="row g-3 mt-1 d-none" id="payExtra">
                            <div class="col-md-6 d-none" id="amtWrap"><label class="form-label" for="amt">Amount received (₹)</label><input type="number" min="0" step="0.01" class="form-control" id="amt" placeholder="e.g. 2500.00"><div class="invalid-feedback">Enter the amount received.</div></div>
                            <div class="col-md-6"><label class="form-label" for="method">Payment method</label><select class="form-select" id="method"><option>Bank transfer</option><option>UPI</option><option>Cash</option><option>Card</option><option>Cheque</option></select></div>
                        </div>
                    </div>
                </section>

                <div class="sticky-bar">
                    <span><i class="bi bi-info-circle-fill me-1"></i>The admin account is created instantly with a generated password.</span>
                    <button class="btn btn-primary px-4" type="submit"><i class="bi bi-plus-circle-fill me-2"></i>Create School</button>
                </div>
            </form>
        </div>

        <div class="col-lg-4"><div class="side-sticky">
            <aside class="sc-card side-card">
                <h2><i class="bi bi-magic me-1"></i>What happens when you click create</h2>
                <div class="side-item"><i class="bi bi-buildings-fill"></i><span><b>A new tenant is provisioned</b> — the school gets its own isolated space with a unique URL slug.</span></div>
                <div class="side-item"><i class="bi bi-person-fill-gear"></i><span><b>The admin account is created</b> with a secure generated password sent to the admin email.</span></div>
                <div class="side-item"><i class="bi bi-rocket-takeoff-fill"></i><span><b>The plan is activated</b> and the expiry date is set from the billing period you chose.</span></div>
                <div class="side-item"><i class="bi bi-flower2"></i><span><b>Onboarding template (if chosen)</b> pre-fills classes, subjects, grades and fee types so the school starts ready-to-use.</span></div>
                <div class="side-item"><i class="bi bi-file-earmark-text-fill"></i><span><b>An invoice is issued</b> (unless you choose "Don't bill now"), with any payment you received recorded against it.</span></div>
            </aside>
            <aside class="sc-card side-card">
                <h2><i class="bi bi-lightbulb me-1"></i>After creation</h2>
                <div class="side-item"><i class="bi bi-globe2"></i><span>Open the school's <b>Edit</b> page to attach a <b>custom domain</b>, pick a login design and set feature switches.</span></div>
                <div class="side-item"><i class="bi bi-phone-fill"></i><span>Configure <b>mobile app branding</b> (logo &amp; colors) from the same Edit page.</span></div>
            </aside>
        </div></div>
    </div>

    <div class="toast-container position-fixed bottom-0 end-0 p-3"><div class="toast text-bg-success border-0" id="toast"><div class="toast-body"><i class="bi bi-check-circle-fill me-1"></i><span id="toastMsg"></span></div></div></div>
@endsection

@push('scripts')
<script>
const $ = s => document.querySelector(s), $$ = s => [...document.querySelectorAll(s)];

const plans = [{n:"Trial Plan", m:0, y:0, trial:30},{n:"Growth Plan", m:1000, y:10000},{n:"Basic Plan", m:10000, y:100000},{n:"Enterprise Plan", m:5000, y:50000},{n:"ONLY WEBSITE", m:2500, y:7500},{n:"Base with Limit", m:499, y:4990},{n:"Per Student — Pay As You Grow", m:12, y:120, per:true}];
plans.forEach((p, i) => $("#plan").insertAdjacentHTML("beforeend", `<option value="${i}">${p.n}</option>`));
const inr = n => "₹" + n.toLocaleString("en-IN", {minimumFractionDigits:2});
let period = "monthly", payment = "";

function update() {
    const p = plans[$("#plan").value];
    $("#planHint").textContent = !p ? "" : p.trial ? `Free trial · ${p.trial} days` : `${inr(p.m)}${p.per ? "/student" : ""} per month · ${inr(p.y)}${p.per ? "/student" : ""} per year`;
    let end;
    if ($("#expiry").value) end = new Date($("#expiry").value);
    else { end = new Date(); if (p && p.trial) end.setDate(end.getDate() + p.trial); else if (period === "yearly") end.setFullYear(end.getFullYear() + 1); else end.setMonth(end.getMonth() + 1); }
    $("#expiryPreview").innerHTML = `<i class="bi bi-calendar-check me-1"></i>Expires on ${end.toLocaleDateString("en-GB", {day:"2-digit", month:"short", year:"numeric"})}`;
}
$("#plan").addEventListener("change", update); $("#expiry").addEventListener("input", update);
$("#period").addEventListener("click", e => { const b = e.target.closest("button"); if (!b) return; period = b.dataset.v; $$("#period button").forEach(x => x.classList.toggle("active", x === b)); update(); });
$("#expiry").min = new Date().toISOString().slice(0, 10);
update();

const pay = [["paid","Paid in full","Money already received for this period."],["part","Part paid","Some received; the rest stays due on the invoice."],["unpaid","Not paid yet","Invoice now, collect later. The school still goes live."],["free","Complimentary (free)","Free. A ₹0 invoice is kept so there is a record."],["none","Don't bill now","No invoice now. You can bill later from Billing → Invoices."]];
$("#pay").innerHTML = pay.map(p => `<button type="button" class="pay-opt" data-v="${p[0]}"><b>${p[1]}</b><small>${p[2]}</small></button>`).join("");
$("#pay").addEventListener("click", e => {
    const b = e.target.closest("button"); if (!b) return; payment = b.dataset.v;
    $$(".pay-opt").forEach(x => x.classList.toggle("on", x === b));
    $("#payExtra").classList.toggle("d-none", !["paid","part"].includes(payment));
    $("#amtWrap").classList.toggle("d-none", payment !== "part"); $("#amt").required = payment === "part";
    $("#pay").style.outline = "";
});

$("#schoolForm").addEventListener("submit", e => {
    e.preventDefault();
    const f = e.target; let ok = f.checkValidity();
    if (!payment) { ok = false; $("#pay").style.outline = "2px solid var(--sc-red)"; $("#pay").style.outlineOffset = "4px"; }
    if (!ok) { f.classList.add("was-validated"); (f.querySelector(":invalid") || $("#pay")).scrollIntoView({behavior:"smooth", block:"center"}); return; }
    const school = {name: $("#sName").value.trim(), admin_name: $("#aName").value.trim(), admin_email: $("#aEmail").value.trim(), phone: $("#aPhone").value.trim() || null,
        plan: plans[$("#plan").value].n, period, custom_expiry: $("#expiry").value || null, onboarding_template: $("#tpl").value || null,
        payment, amount_received: payment === "part" ? +$("#amt").value : null, payment_method: ["paid","part"].includes(payment) ? $("#method").value : null};
    console.log("New school payload →", school);
    $("#toastMsg").textContent = `School “${school.name}” created. Login details sent to ${school.admin_email}.`;
    bootstrap.Toast.getOrCreateInstance($("#toast")).show();
    f.reset(); f.classList.remove("was-validated"); payment = ""; $$(".pay-opt").forEach(x => x.classList.remove("on")); $("#payExtra").classList.add("d-none"); update();
});
</script>
@endpush
