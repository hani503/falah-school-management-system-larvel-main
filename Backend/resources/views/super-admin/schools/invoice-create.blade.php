@extends('layouts.super-admin')

@section('title', 'New Invoice')

@section('content')
    <div class="page-head"><h1 class="page-title mb-0">New Invoice</h1><a href="#" id="back" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back</a></div>

    <form id="invForm" class="plan-form" novalidate>
        <div class="row g-3 align-items-start">
            <div class="col-lg-8 d-flex flex-column gap-3">
                <section class="sc-card p-4"><div class="row g-3">
                    <div class="col-md-6"><label class="form-label">School <span class="req">*</span></label>
                        <div class="combo"><input class="form-control" id="schoolSearch" placeholder="Search school…" autocomplete="off"><div class="combo-list" id="schoolList"></div></div>
                        <div class="invalid-feedback d-block d-none" id="schoolErr">Pick a school.</div></div>
                    <div class="col-md-6"><label class="form-label" for="tax">Tax Treatment</label>
                        <select class="form-select" id="tax"><option value="usual">The school's usual preset</option><option value="none">No tax</option><option value="gst_in">GST 18% — price includes tax</option><option value="gst_ex">GST 18% — added on top</option><option value="zero">Export / zero-rated</option></select></div>
                </div></section>

                <section class="sc-card">
                    <div class="card-head align-items-center"><h2 class="card-title mb-0" style="font-size:1rem">Lines</h2>
                        <div class="d-flex gap-2 flex-wrap"><button type="button" class="btn-hist" data-renew="monthly"><i class="bi bi-arrow-repeat me-1"></i>Plan renewal (monthly)</button><button type="button" class="btn-hist" data-renew="yearly"><i class="bi bi-arrow-repeat me-1"></i>Plan renewal (yearly)</button><button type="button" class="btn btn-outline-secondary btn-sm" id="addLine"><i class="bi bi-plus-lg me-1"></i>Add line</button></div></div>
                    <div class="table-responsive"><table class="table lines-table"><thead><tr><th>Description</th><th style="width:150px">Type</th><th style="width:90px">Qty</th><th style="width:140px">Price (₹)</th><th style="width:130px">Discount (₹)</th><th style="width:44px"></th></tr></thead><tbody id="lines"></tbody></table></div>
                    <div class="p-3 small text-muted border-top">Prices are what you charge. Whether tax is inside the price or added on top comes from the tax treatment. Discount is a flat ₹ amount per line.</div>
                </section>

                <section class="sc-card p-4">
                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3"><label class="form-label" for="issue">Issue Date</label><input type="date" class="form-control" id="issue"><div class="form-text">Empty = today</div></div>
                        <div class="col-6 col-md-3"><label class="form-label" for="due">Due Date</label><input type="date" class="form-control" id="due"><div class="form-text">Empty = payment terms</div></div>
                        <div class="col-6 col-md-3"><label class="form-label" for="from">Service From</label><input type="date" class="form-control" id="from"></div>
                        <div class="col-6 col-md-3"><label class="form-label" for="to">Service To</label><input type="date" class="form-control" id="to"></div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label" for="notes">Notes <small>(printed on the invoice)</small></label><textarea class="form-control" id="notes" rows="3"></textarea></div>
                        <div class="col-md-6"><label class="form-label" for="internal">Internal Note <small>(never printed)</small></label><textarea class="form-control" id="internal" rows="3"></textarea></div>
                    </div>
                </section>
            </div>

            <div class="col-lg-4"><aside class="sc-card sticky-side">
                <div class="card-head"><h2 class="card-title mb-0" style="font-size:1rem">Totals</h2></div>
                <div class="p-4">
                    <div id="totals"></div>
                    <div class="err-text my-3" id="lineErr"><i class="bi bi-exclamation-circle-fill"></i>Add at least one line.</div>
                    <button type="button" class="btn btn-accent w-100 py-2 mb-2" id="issueBtn"><i class="bi bi-send-fill me-2"></i>Save &amp; Issue</button>
                    <button type="button" class="btn-block-outline" id="draftBtn"><i class="bi bi-floppy-fill me-2"></i>Save as Draft</button>
                    <p class="small text-muted mt-3 mb-0">A draft has no number and can be changed. Issuing gives it the next number and locks it.</p>
                </div>
            </aside></div>
        </div>
    </form>

    <div class="toast-container position-fixed bottom-0 end-0 p-3"><div class="toast text-bg-success border-0" id="toast"><div class="toast-body"><i class="bi bi-check-circle-fill me-1"></i><span id="toastMsg"></span></div></div></div>
@endsection

@push('scripts')
<script>
const $ = s => document.querySelector(s);

const schools = [[1,"YUG INTERNATIONAL SCHOOL","Enterprise Plan"],[618,"SRI VANI HIGH SCHOOL","Trial Plan"],[346,"MONTESSORI SCHOOL & Jr. COLLEGE","Basic Plan"],[172,"SUDHAKAR","Trial Plan"],[469,"DPS Ismailabad","Trial Plan"],[470,"UV International School","Growth Plan"],[429,"General Raj School","Trial Plan"]];
const planPrice = {"Enterprise Plan":[5000,50000],"Basic Plan":[10000,100000],"Growth Plan":[1000,10000],"Trial Plan":[0,0]};
const store = { get: (k, d) => { try { return JSON.parse(localStorage.getItem(k)) ?? d; } catch { return d; } }, set: (k, v) => { try { localStorage.setItem(k, JSON.stringify(v)); } catch {} } };
const toast = m => { $("#toastMsg").textContent = m; bootstrap.Toast.getOrCreateInstance($("#toast")).show(); };
const inr = n => "₹" + n.toLocaleString("en-IN", {minimumFractionDigits:2, maximumFractionDigits:2});
const params = new URLSearchParams(location.search);
const routeId = @json(request()->route('school', null));
let school = schools.find(s => String(s[0]) === String(routeId || params.get("school_id"))) || null;
$("#back").href = school ? `{{ url('/super-admin/schools') }}/${school[0]}/billing?name=${encodeURIComponent(school[1])}` : "{{ route('super-admin.schools') }}";

const input = $("#schoolSearch"), list = $("#schoolList");
const drawList = () => { const q = input.value.toLowerCase(); const m = schools.filter(s => s[1].toLowerCase().includes(q));
  list.innerHTML = m.map(s => `<div data-id="${s[0]}">${s[1]}<small>#${s[0]} · ${s[2]}</small></div>`).join("") || '<div class="text-muted">No schools found</div>'; list.classList.add("show"); };
input.addEventListener("focus", () => { input.select(); drawList(); }); input.addEventListener("input", () => { school = null; drawList(); });
list.addEventListener("mousedown", e => { const d = e.target.closest("[data-id]"); if (!d) return; school = schools.find(s => s[0] === +d.dataset.id); input.value = school[1]; list.classList.remove("show"); $("#schoolErr").classList.add("d-none"); });
document.addEventListener("click", e => { if (!e.target.closest(".combo")) { list.classList.remove("show"); if (school) input.value = school[1]; } });
if (school) input.value = school[1];

const types = ["Plan renewal","Add-on","Setup / onboarding","Other"];
let rows = [];
const blank = (o = {}) => ({desc:"", type:"Other", qty:1, price:"", disc:"", ...o});
function drawLines() {
  $("#lines").innerHTML = rows.map((r, i) => `<tr data-i="${i}">
    <td><input class="form-control" data-f="desc" value="${r.desc.replace(/"/g, "&quot;")}" placeholder="e.g. Growth Plan (Monthly)"></td>
    <td><select class="form-select" data-f="type">${types.map(t => `<option ${t === r.type ? "selected" : ""}>${t}</option>`).join("")}</select></td>
    <td><input type="number" min="1" class="form-control" data-f="qty" value="${r.qty}"></td>
    <td><input type="number" min="0" step="0.01" class="form-control" data-f="price" value="${r.price}"></td>
    <td><input type="number" min="0" step="0.01" class="form-control" data-f="disc" value="${r.disc}" placeholder="0"></td>
    <td><button type="button" class="rm" data-rm="${i}" aria-label="Remove line"><i class="bi bi-x-lg"></i></button></td></tr>`).join("");
  totals();
}
$("#lines").addEventListener("input", e => { const tr = e.target.closest("tr"); if (!tr) return; rows[+tr.dataset.i][e.target.dataset.f] = e.target.value; totals(); });
$("#lines").addEventListener("click", e => { const b = e.target.closest("[data-rm]"); if (!b) return; rows.splice(+b.dataset.rm, 1); if (!rows.length) rows.push(blank()); drawLines(); });
$("#addLine").onclick = () => { rows.push(blank()); drawLines(); };
document.querySelectorAll("[data-renew]").forEach(b => b.addEventListener("click", () => {
  if (!school) { $("#schoolErr").classList.remove("d-none"); input.focus(); return; }
  const yearly = b.dataset.renew === "yearly", p = planPrice[school[2]] || [0, 0];
  const line = blank({desc:`${school[2]} (${yearly ? "Yearly" : "Monthly"})`, type:"Plan renewal", price:p[yearly ? 1 : 0]});
  if (rows.length === 1 && !rows[0].desc && !rows[0].price) rows[0] = line; else rows.push(line); drawLines();
}));

const taxModes = {none:[0,false,"No tax"], gst_in:[.18,true,"GST 18% (included)"], gst_ex:[.18,false,"GST 18%"], zero:[0,false,"Zero-rated"], usual:[0,false,"No tax"]};
function calc() {
  const [rate, inc, label] = taxModes[$("#tax").value];
  const gross = rows.reduce((a, r) => a + (+r.qty || 0) * (+r.price || 0), 0), disc = rows.reduce((a, r) => a + (+r.disc || 0), 0), net = Math.max(gross - disc, 0);
  const tax = inc ? net - net / (1 + rate) : net * rate, total = inc ? net : net + tax;
  return {gross, disc, net, tax, total, label, valid: rows.some(r => r.desc.trim() && +r.price > 0 && +r.qty > 0)};
}
function totals() {
  const c = calc();
  $("#totals").innerHTML = `<div class="tot-row"><span>Subtotal</span><b>${inr(c.gross)}</b></div><div class="tot-row"><span>Discount</span><b>−${inr(c.disc)}</b></div><div class="tot-row"><span>${c.label}</span><b>${inr(c.tax)}</b></div><div class="tot-row grand"><span>Total</span><span>${inr(c.total)}</span></div>`;
  $("#lineErr").classList.toggle("d-none", c.valid);
}
$("#tax").addEventListener("change", totals);

function save(status) {
  const c = calc(); let ok = true;
  if (!school) { $("#schoolErr").classList.remove("d-none"); ok = false; }
  if (!c.valid) { $("#lineErr").classList.remove("d-none"); ok = false; }
  const d = id => $(id).value;
  if (d("#due") && d("#issue") && d("#due") < d("#issue")) { toast("Due date can't be before the issue date."); ok = false; }
  if (d("#to") && d("#from") && d("#to") < d("#from")) { toast("Service To can't be before Service From."); ok = false; }
  if (!ok) return;
  const all = store.get("invoices", []), seq = store.get("invoice_seq", 0) + (status === "issued" ? 1 : 0);
  if (status === "issued") store.set("invoice_seq", seq);
  const issue = d("#issue") || new Date().toISOString().slice(0, 10);
  const inv = {uid:"i" + Date.now(), school:school[0], status, number: status === "issued" ? `INV-${new Date().getFullYear()}-${String(seq).padStart(4, "0")}` : null, issue, due:d("#due") || null, total:c.total,
    tax_treatment:$("#tax").value, from:d("#from") || null, to:d("#to") || null, notes:d("#notes"), internal_note:d("#internal"), lines:rows.filter(r => r.desc.trim())};
  store.set("invoices", [inv, ...all]);
  toast(status === "issued" ? `Invoice ${inv.number} issued.` : "Saved as draft.");
  setTimeout(() => location.href = `{{ url('/super-admin/schools') }}/${school[0]}/billing?name=${encodeURIComponent(school[1])}`, 900);
}
$("#issueBtn").onclick = () => save("issued"); $("#draftBtn").onclick = () => save("draft");
rows = [blank()]; drawLines();
</script>
@endpush
