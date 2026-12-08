@extends('layouts.super-admin')

@section('title', 'Manage Backups')

@section('content')
    <div class="page-head">
        <h1 class="page-title mb-0">Manage Backups: <span id="schoolName">{{ isset($school) ? $school->name : request('name', 'School') }}</span></h1>
        <a href="{{ route('super-admin.schools') }}" class="btn btn-primary"><i class="bi bi-arrow-left me-2"></i>Back to Schools</a>
    </div>

    <section class="sc-card an-card tb-cyan">
        <div class="card-head align-items-center">
            <h2 class="backup-title"><i class="bi bi-cloud-arrow-down-fill"></i>Off-site Copies (Cloudflare R2 / Backblaze B2)</h2>
            <button class="btn-cyan" id="loadBtn"><i class="bi bi-arrow-repeat me-1"></i><span>Load off-site backups</span></button>
        </div>
        <div class="p-4">
            <p class="text-muted mb-3">Pull a backup that was sent off-site back onto this server. Downloading <b class="text-body">adds</b> it to the Available Backups list below — it never deletes or overwrites existing backups. After it downloads, use <b class="text-body">Dry Run</b> then <b class="text-body">Restore</b> as usual.</p>
            <div class="callout mb-3"><b>Total-disaster / manual recovery:</b> if this server is gone, download the <span class="code-inline">.zip</span> straight from your Cloudflare/Backblaze dashboard and drop it into <span class="code-inline" id="path">storage/app/backups/school-backups/school_{{ isset($school) ? $school->id : request()->route('school', '1') }}/</span> on the new server — it appears here and restores normally. Telegram copies (database-only) are downloaded from the chat the same way.</div>
            <div id="offsite" class="text-muted"><i class="bi bi-info-circle-fill me-1"></i>Click “Load off-site backups” to see what’s stored in this school’s R2 / Backblaze.</div>
        </div>
    </section>

    <section class="sc-card an-card tb-coral">
        <div class="card-head"><h2>Available Backups</h2></div>
        <div class="table-responsive">
            <table class="table plan-table">
                <thead><tr><th>File Name</th><th>Size</th><th>Created On</th><th class="text-end">Actions</th></tr></thead>
                <tbody id="backups"></tbody>
            </table>
        </div>
        <div class="text-center text-muted small p-4 d-none" id="none"><i class="bi bi-database-x fs-3 d-block mb-1"></i>No backups on this server yet.</div>
    </section>

    <div class="modal fade" id="confirmModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content" style="border-radius:16px">
        <div class="modal-header border-0"><h5 class="modal-title" id="cTitle"></h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body pt-0 small"><p id="cText"></p><label class="form-label fw-semibold">Type <b id="cWord"></b> to confirm</label><input class="form-control" id="cInput" autocomplete="off"></div>
        <div class="modal-footer border-0"><button class="btn btn-light" data-bs-dismiss="modal">Cancel</button><button class="btn btn-danger" id="cOk" disabled>Confirm</button></div>
    </div></div></div>

    <div class="toast-container position-fixed bottom-0 end-0 p-3"><div class="toast text-bg-success border-0" id="toast"><div class="toast-body"><i class="bi bi-check-circle-fill me-1"></i><span id="toastMsg"></span></div></div></div>
@endsection

@push('scripts')
<script>
const $ = s => document.querySelector(s);

const DEMO_MODE = true;
const params = new URLSearchParams(location.search);
const schoolId = @json(isset($school) ? $school->id : request()->route('school', '1'));
$("#schoolName").textContent = params.get("name") || @json(isset($school) ? $school->name : request('name', 'School'));
$("#path").textContent = `storage/app/backups/school-backups/school_${schoolId}/`;

let backups = [
  {file:"backup-2026-11-19-02-18-48.zip", mb:20.82, at:"2026-11-18T20:48"},
  {file:"backup-2026-10-15-03-56-14.zip", mb:30.38, at:"2026-10-14T22:26"},
  {file:"backup-2026-10-09-10-17-11.zip", mb:20.92, at:"2026-10-09T04:47"}
];
const offsite = [
  {file:"backup-2026-12-01-02-00-05.zip", mb:21.40, at:"2026-11-30T20:30", store:"R2"},
  {file:"backup-2026-11-19-02-18-48.zip", mb:20.82, at:"2026-11-18T20:48", store:"R2"},
  {file:"backup-2026-09-01-02-00-10.zip", mb:19.76, at:"2026-08-31T20:30", store:"B2"}
];
const fmt = d => { const x = new Date(d); return x.toLocaleDateString("en-GB", {day:"2-digit", month:"short"}) + ", " + x.getFullYear() + " " + x.toLocaleTimeString("en-US", {hour:"2-digit", minute:"2-digit"}); };
const toast = m => { $("#toastMsg").textContent = m; bootstrap.Toast.getOrCreateInstance($("#toast")).show(); };

function drawBackups() {
  $("#none").classList.toggle("d-none", backups.length > 0);
  $("#backups").innerHTML = backups.map((b, i) => `<tr>
    <td class="fname">${b.file}</td><td>${b.mb.toFixed(2)} MB</td><td>${fmt(b.at)}</td>
    <td class="text-end">${DEMO_MODE ? '<button class="btn-locked" disabled><i class="bi bi-lock-fill me-1"></i>Disabled in demo mode</button>'
      : `<div class="dropdown"><button class="btn-manage dropdown-toggle" data-bs-toggle="dropdown">Manage</button><ul class="dropdown-menu dropdown-menu-end plan-menu">
          <li><a class="dropdown-item" href="#" data-a="dry" data-i="${i}"><i class="bi bi-clipboard2-check"></i>Dry Run</a></li>
          <li><a class="dropdown-item" href="#" data-a="restore" data-i="${i}"><i class="bi bi-arrow-counterclockwise"></i>Restore</a></li>
          <li><a class="dropdown-item" href="#" data-a="download" data-i="${i}"><i class="bi bi-download"></i>Download</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item danger" href="#" data-a="delete" data-i="${i}"><i class="bi bi-trash3-fill"></i>Delete</a></li></ul></div>`}</td></tr>`).join("");
}
let pending = null;
$("#backups").addEventListener("click", e => {
  const a = e.target.closest("[data-a]"); if (!a) return; e.preventDefault();
  const b = backups[+a.dataset.i], act = a.dataset.a;
  if (act === "dry") return toast(`Dry run OK for ${b.file} — nothing was changed.`);
  if (act === "download") return toast(`Download started: ${b.file}`);
  pending = {act, b};
  $("#cTitle").innerHTML = act === "restore" ? '<i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>Restore backup' : '<i class="bi bi-trash3-fill text-danger me-2"></i>Delete backup';
  $("#cText").innerHTML = act === "restore" ? `This replaces the school's current data with <b>${b.file}</b>. Run a Dry Run first.` : `Permanently delete <b>${b.file}</b> from this server?`;
  $("#cWord").textContent = act === "restore" ? "RESTORE" : "DELETE"; $("#cInput").value = ""; $("#cOk").disabled = true;
  bootstrap.Modal.getOrCreateInstance($("#confirmModal")).show();
});
$("#cInput").addEventListener("input", e => { $("#cOk").disabled = e.target.value.trim() !== $("#cWord").textContent; });
$("#cOk").addEventListener("click", () => {
  if (pending.act === "delete") backups = backups.filter(x => x !== pending.b);
  bootstrap.Modal.getInstance($("#confirmModal")).hide(); drawBackups();
  toast(pending.act === "restore" ? "Restore started." : "Backup deleted.");
});
drawBackups();

function drawOffsite() {
  const have = new Set(backups.map(b => b.file));
  $("#offsite").className = "";
  $("#offsite").innerHTML = offsite.length ? `<div class="table-responsive"><table class="table plan-table mb-0"><thead><tr><th>File Name</th><th>Size</th><th>Stored in</th><th>Created On</th><th class="text-end">Action</th></tr></thead><tbody>`
    + offsite.map((o, i) => `<tr><td class="fname">${o.file}</td><td>${o.mb.toFixed(2)} MB</td><td><span class="pill ${o.store === "R2" ? "pill-cyan" : "pill-grey"}">${o.store === "R2" ? "Cloudflare R2" : "Backblaze B2"}</span></td><td>${fmt(o.at)}</td>
      <td class="text-end">${have.has(o.file) ? '<span class="pill pill-grey"><i class="bi bi-check2"></i>On this server</span>' : `<button class="btn-cyan" data-pull="${i}"><i class="bi bi-cloud-download me-1"></i>Download to server</button>`}</td></tr>`).join("") + `</tbody></table></div>`
    : '<div class="text-muted"><i class="bi bi-cloud-slash me-1"></i>No off-site copies found for this school.</div>';
}
$("#loadBtn").addEventListener("click", () => {
  const btn = $("#loadBtn"); btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading…';
  setTimeout(() => { drawOffsite(); btn.disabled = false; btn.innerHTML = '<i class="bi bi-arrow-repeat me-1"></i><span>Reload off-site backups</span>'; }, 900);
});
$("#offsite").addEventListener("click", e => {
  const b = e.target.closest("[data-pull]"); if (!b) return; const o = offsite[+b.dataset.pull];
  b.disabled = true; b.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Downloading…';
  setTimeout(() => { backups.unshift({file:o.file, mb:o.mb, at:o.at}); drawBackups(); drawOffsite(); toast(`${o.file} added to Available Backups.`); }, 1000);
});
</script>
@endpush
