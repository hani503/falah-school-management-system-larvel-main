@extends('layouts.super-admin')

@section('title', 'Billing')

@section('content')
    <div class="page-head">
        <div><h1 class="page-title mb-1">Billing</h1><p class="page-sub"><span id="schoolName">{{ request('name', 'School') }}</span> — invoices, payments and the details printed in the <b>Billed To</b> block.</p></div>
        <div class="d-flex gap-2"><a href="#" id="newInv" class="btn btn-accent"><i class="bi bi-plus-circle-fill me-2"></i>New Invoice</a><a href="{{ route('super-admin.schools') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-2"></i>Back to Schools</a></div>
    </div>

    <section class="sc-card">
        <div class="card-head"><h2>Invoices</h2></div>
        <div id="invWrap"></div>
    </section>

    <div class="row g-3 align-items-start">
        <div class="col-lg-8">
            <form class="sc-card plan-form needs-validation" id="billForm" novalidate>
                <div class="card-head"><h2 class="card-title mb-0" style="font-size:1rem">Billing Details</h2></div>
                <div class="p-4">
                    <div class="note-bar mb-4" id="notSet"><i class="bi bi-info-circle-fill"></i><span>Not set yet. Invoices use the school's own name, address and email until you save this.</span></div>

                    <div class="mb-3"><label class="form-label" for="legal">Legal Name on Invoice <span class="req">*</span></label>
                        <input class="form-control" id="legal" required><div class="invalid-feedback">Required.</div>
                        <div class="form-text">The registered entity, if different from the school's display name (a trust or society).</div></div>
                    <div class="mb-3"><label class="form-label" for="addr">Billing Address</label><textarea class="form-control" id="addr" rows="2"></textarea></div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4"><label class="form-label" for="city">City</label><input class="form-control" id="city"></div>
                        <div class="col-md-4"><label class="form-label" for="pin">PIN / Postal Code</label><input class="form-control" id="pin"></div>
                        <div class="col-md-4"><label class="form-label" for="cc">Country Code <span class="req">*</span></label><input class="form-control text-uppercase" id="cc" maxlength="2" value="IN" pattern="[A-Za-z]{2}" required><div class="invalid-feedback">2-letter code.</div></div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6"><label class="form-label" for="stateIn">State <small>(India — for GST)</small></label><select class="form-select" id="stateIn"><option value="">— Not in India —</option></select></div>
                        <div class="col-md-6"><label class="form-label" for="stateOut">State / Region <small>(outside India)</small></label><input class="form-control" id="stateOut"></div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4"><label class="form-label" for="taxType">Tax Number Type</label><select class="form-select" id="taxType"><option>GSTIN</option><option>VAT</option><option>TRN</option><option>Other</option></select></div>
                        <div class="col-md-8"><label class="form-label" for="taxNo">GSTIN / VAT Number <small>(optional)</small></label><input class="form-control text-uppercase" id="taxNo" placeholder="E.G. 27AAPFU0939F1ZV"><div class="invalid-feedback">That doesn't look like a valid GSTIN.</div><div class="form-text">Leave empty if the school isn't registered for GST/VAT.</div></div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6"><label class="form-label" for="email">Send Invoices To</label><input type="email" class="form-control" id="email"><div class="invalid-feedback">Enter a valid email.</div></div>
                        <div class="col-md-6"><label class="form-label" for="ccMail">CC <small>(comma-separated, up to 5)</small></label><input class="form-control" id="ccMail" placeholder="principal@school.edu"><div class="invalid-feedback">Up to 5 valid emails, separated by commas.</div></div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6"><label class="form-label" for="po">PO / Reference Number <small>(optional)</small></label><input class="form-control" id="po"><div class="form-text">Printed on every invoice, if your accounts team needs one.</div></div>
                        <div class="col-md-6"><label class="form-label" for="terms">Payment Terms <small>(days)</small></label><input type="number" min="0" max="365" class="form-control" id="terms" placeholder="e.g. 15"><div class="form-text">Days until a manual invoice is due. Empty = platform default.</div></div>
                    </div>
                    <div class="mb-3"><label class="form-label" for="preset">Invoice Preset</label><select class="form-select" id="preset"></select>
                        <div class="form-text">Only change this when the school needs different tax treatment, e.g. a school abroad.</div></div>
                    <div class="text-end"><button class="btn btn-accent px-4" type="submit"><i class="bi bi-floppy-fill me-2"></i>Save Billing Details</button></div>
                </div>
            </form>
        </div>

        <div class="col-lg-4"><aside class="sc-card sticky-side">
            <div class="card-head"><h2 class="card-title mb-0" style="font-size:1rem">On the Invoice</h2></div>
            <div class="p-4">
                <div class="preview-block"><div class="preview-label">Billed To</div><div class="preview-name" id="pName"></div><div class="preview-sub mb-2" id="pAddr"></div><div class="preview-small" id="pTax"></div><div class="preview-small" id="pMail"></div></div>
                <div class="preview-block"><div class="preview-label">Tax Treatment</div><div class="preview-name" id="pTreat"></div><div class="preview-small text-muted" id="pTreatSub"></div></div>
                <div class="preview-block preview-small text-muted">The school admin can also update these from their <b>Manage Subscription</b> page. Changes are recorded in the audit trail.</div>
            </div>
        </aside></div>
    </div>

    <div class="toast-container position-fixed bottom-0 end-0 p-3"><div class="toast text-bg-success border-0" id="toast"><div class="toast-body"><i class="bi bi-check-circle-fill me-1"></i><span id="toastMsg"></span></div></div></div>
@endsection

@push('scripts')
<script>
const $ = s => document.querySelector(s);

const params = new URLSearchParams(location.search), sid = @json(request()->route('school', '1')), sname = params.get("name") || @json(request('name', 'School'));
const store = { get: (k, d) => { try { return JSON.parse(localStorage.getItem(k)) ?? d; } catch { return d; } }, set: (k, v) => { try { localStorage.setItem(k, JSON.stringify(v)); } catch {} } };
$("#schoolName").textContent = sname;
$("#newInv").href = `{{ url('/super-admin/schools') }}/${sid}/billing/invoice/create?name=${encodeURIComponent(sname)}`;
const toast = m => { $("#toastMsg").textContent = m; bootstrap.Toast.getOrCreateInstance($("#toast")).show(); };

const statusPill = {draft:'<span class="pill pill-grey">Draft</span>', issued:'<span class="pill pill-cyan">Issued</span>', paid:'<span class="pill pill-solid-cyan">Paid</span>', overdue:'<span class="pill pill-solid-red">Overdue</span>'};
const inr = n => "₹" + n.toLocaleString("en-IN", {minimumFractionDigits:2, maximumFractionDigits:2});
const fmt = d => d ? new Date(d).toLocaleDateString("en-GB", {day:"2-digit", month:"short", year:"numeric"}) : "—";
function drawInvoices() {
  const list = store.get("invoices", []).filter(i => String(i.school) === String(sid));
  $("#invWrap").innerHTML = !list.length ? '<div class="text-center text-muted p-4">No invoices yet. Use <b class="text-body">New Invoice</b> to bill this school.</div>'
   : `<div class="table-responsive"><table class="table plan-table"><thead><tr><th>Invoice #</th><th>Issued</th><th>Due</th><th>Total</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody>${list.map(i => `<tr>
      <td class="pname">${i.number || "—"}</td><td>${fmt(i.issue)}</td><td>${fmt(i.due)}</td><td class="price">${inr(i.total)}</td><td>${statusPill[i.status]}</td>
      <td class="text-end"><div class="dropdown"><button class="btn-manage dropdown-toggle" data-bs-toggle="dropdown">Manage</button><ul class="dropdown-menu dropdown-menu-end plan-menu">
        ${i.status !== "paid" ? `<li><a class="dropdown-item" href="#" data-paid="${i.uid}"><i class="bi bi-check2-circle"></i>Mark as paid</a></li>` : ""}
        <li><a class="dropdown-item" href="#" onclick="window.print();return false"><i class="bi bi-printer"></i>Print</a></li>
        ${i.status === "draft" ? `<li><hr class="dropdown-divider"></li><li><a class="dropdown-item danger" href="#" data-del="${i.uid}"><i class="bi bi-trash3-fill"></i>Delete draft</a></li>` : ""}</ul></div></td></tr>`).join("")}</tbody></table></div>`;
}
$("#invWrap").addEventListener("click", e => {
  const a = e.target.closest("[data-paid],[data-del]"); if (!a) return; e.preventDefault();
  let all = store.get("invoices", []);
  if (a.dataset.paid) all = all.map(i => i.uid === a.dataset.paid ? {...i, status:"paid"} : i);
  if (a.dataset.del)  all = all.filter(i => i.uid !== a.dataset.del);
  store.set("invoices", all); drawInvoices(); toast(a.dataset.paid ? "Marked as paid." : "Draft deleted.");
});
drawInvoices();

const states = ["Andaman and Nicobar Islands","Andhra Pradesh","Arunachal Pradesh","Assam","Bihar","Chandigarh","Chhattisgarh","Dadra and Nagar Haveli and Daman and Diu","Delhi","Goa","Gujarat","Haryana","Himachal Pradesh","Jammu and Kashmir","Jharkhand","Karnataka","Kerala","Ladakh","Lakshadweep","Madhya Pradesh","Maharashtra","Manipur","Meghalaya","Mizoram","Nagaland","Odisha","Puducherry","Punjab","Rajasthan","Sikkim","Tamil Nadu","Telangana","Tripura","Uttar Pradesh","Uttarakhand","West Bengal"];
states.forEach(s => $("#stateIn").insertAdjacentHTML("beforeend", `<option>${s}</option>`));
const presets = {default:["Platform default (No Tax)","No Tax","No tax · price includes tax · platform default"], gst_in:["GST 18% — price includes tax","GST 18%","GST 18% · price includes tax"], gst_ex:["GST 18% — added on top","GST 18%","GST 18% · added on top of the price"], export:["Export / zero-rated","Zero-rated","0% · for schools outside India"]};
$("#preset").innerHTML = Object.entries(presets).map(([k, v]) => `<option value="${k}">${v[0]}</option>`).join("");
const saved = store.get("billing_" + sid, null);
const defaults = {legal:sname, addr:"Raipur, Chhattisgarh", city:"", pin:"", cc:"IN", stateIn:"", stateOut:"", taxType:"GSTIN", taxNo:"", email:"contact@projectworlds.com", ccMail:"", po:"", terms:"", preset:"default"};
const fields = Object.keys(defaults), val = {...defaults, ...(saved || {})};
fields.forEach(f => $("#" + f).value = val[f]);
$("#notSet").classList.toggle("d-none", !!saved);

function preview() {
  const v = Object.fromEntries(fields.map(f => [f, $("#" + f).value.trim()]));
  $("#pName").textContent = v.legal || sname;
  $("#pAddr").textContent = [v.addr, v.city, v.cc.toUpperCase() === "IN" ? v.stateIn : v.stateOut, v.pin].filter(Boolean).join(", ") || "—";
  $("#pTax").textContent = v.taxNo ? `${v.taxType}: ${v.taxNo.toUpperCase()}` : "Unregistered (no GSTIN/VAT)";
  $("#pMail").textContent = v.email;
  $("#pTreat").textContent = presets[v.preset][1]; $("#pTreatSub").textContent = presets[v.preset][2];
  const inIndia = v.cc.toUpperCase() === "IN";
  $("#stateIn").disabled = !inIndia; $("#stateOut").disabled = inIndia;
}
fields.forEach(f => $("#" + f).addEventListener("input", preview)); preview();

$("#billForm").addEventListener("submit", e => {
  e.preventDefault();
  const f = e.target; let ok = f.checkValidity();
  const gst = $("#taxNo").value.trim().toUpperCase();
  $("#taxNo").setCustomValidity(gst && $("#taxType").value === "GSTIN" && !/^\d{2}[A-Z]{5}\d{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/.test(gst) ? "bad" : "");
  const mails = $("#ccMail").value.split(",").map(x => x.trim()).filter(Boolean);
  $("#ccMail").setCustomValidity(mails.length > 5 || mails.some(m => !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(m)) ? "bad" : "");
  ok = f.checkValidity(); f.classList.add("was-validated");
  if (!ok) { f.querySelector(":invalid").scrollIntoView({behavior:"smooth", block:"center"}); return; }
  store.set("billing_" + sid, Object.fromEntries(fields.map(k => [k, $("#" + k).value.trim()])));
  $("#notSet").classList.add("d-none"); toast("Billing details saved.");
});
</script>
@endpush
