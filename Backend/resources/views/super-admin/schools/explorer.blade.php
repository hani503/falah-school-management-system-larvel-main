@extends('layouts.super-admin')

@section('title', 'Data Explorer')

@section('content')
    <div class="page-head">
        <h1 class="page-title mb-0"><i class="bi bi-table me-2" style="color:var(--sc-cyan)"></i>Data Explorer: <span id="schoolName">{{ request('name', 'School') }}</span></h1>
        <div class="d-flex gap-2">
            <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#graphModal"><i class="bi bi-diagram-3-fill me-2"></i>Relationship Graph</button>
            <a href="{{ route('super-admin.schools') }}" class="btn btn-primary"><i class="bi bi-arrow-left me-2"></i>Back to Schools</a>
        </div>
    </div>

    <div id="editBar" class="readonly-bar">
        <span id="editMsg"><i class="bi bi-lock-fill lead-ic"></i>Read-only. Enable edit mode to modify this school's data.</span>
        <div class="d-flex gap-2">
            <button class="btn-hist" data-bs-toggle="modal" data-bs-target="#histModal" id="histBtn"><i class="bi bi-clock-history me-1"></i>History</button>
            <button id="editBtn" class="btn btn-cyan-o btn-sm" onclick="toggleEdit()"><i class="bi bi-pencil-square me-1"></i>Enable edit mode</button>
        </div>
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
                <div class="type-filter" id="typeFilter"><button class="active" data-t="all">All</button><button data-t="tenant">tenant</button><button data-t="dependent">dependent</button></div>
                <input class="form-control form-control-sm" id="filter" style="width:240px">
            </div>
        </div>
        <div class="table-scroll">
            <table class="table explorer-table">
                <thead><tr><th style="width:44px">#</th><th class="sortable" data-s="name">Table <i class="bi bi-arrow-down-up small"></i></th><th style="width:110px">Type</th><th class="sortable text-end" data-s="rows" style="width:110px">Rows <i class="bi bi-arrow-down-up small"></i></th><th style="width:100px" class="text-center">Browse</th></tr></thead>
                <tbody id="tbl"></tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between p-2 px-3 border-top small text-muted"><span id="count"></span><span>Click a column header to sort</span></div>
    </section>

    <div class="modal fade" id="browseModal" tabindex="-1"><div class="modal-dialog modal-xl modal-dialog-scrollable"><div class="modal-content" style="border-radius:16px">
        <div class="modal-header py-2">
            <div><h5 class="modal-title mb-0"><i class="bi bi-table me-2" style="color:var(--sc-cyan)"></i><span id="bTitle" class="mono"></span></h5><small class="text-muted" id="bSub"></small></div>
            <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="browse-actions">
            <span id="bMode" class="badge-mode">Read-only</span>
            <button id="bEdit" class="btn-cyan-o" onclick="toggleEdit()"><i class="bi bi-pencil-square me-1"></i>Enable edit mode</button>
            <button id="bSave" class="btn-save-gold" onclick="saveEdits()" disabled><i class="bi bi-check2 me-1"></i>Save changes (0)</button>
            <button id="bDiscard" class="btn-hist" onclick="renderBrowse()" disabled>Discard</button>
            <button class="btn-cyan-o ms-auto" onclick="exportCsv()"><i class="bi bi-download me-1"></i>Export CSV</button>
        </div>
        <div class="modal-body p-0"><div class="table-responsive"><table class="table explorer-table mb-0"><thead id="bHead"></thead><tbody id="bBody"></tbody></table></div></div>
        <div class="modal-footer justify-content-between py-2">
            <div class="d-flex align-items-center gap-2">
                <select id="pSize" class="form-select form-select-sm w-auto"><option>10</option><option>25</option><option>50</option><option>100</option></select>
                <small id="pInfo" class="text-muted"></small>
            </div>
            <ul class="pagination pagination-sm mb-0" id="pager"></ul>
        </div>
    </div></div></div>

    <div class="modal fade" id="graphModal" tabindex="-1"><div class="modal-dialog modal-xl modal-dialog-centered"><div class="modal-content" style="border-radius:16px">
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-diagram-3-fill me-2" style="color:var(--sc-cyan)"></i>Relationship Graph</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body"><div class="graph-legend"><span style="--c:var(--sc-cyan)">School</span><span style="--c:var(--sc-slate)">Tenant table</span><span style="--c:var(--sc-gold)">Dependent table</span></div><svg id="graph" viewBox="0 0 800 520" style="width:100%;height:auto"></svg><p class="small text-muted text-center mb-0">Sample relationships — connect this to your schema's foreign keys.</p></div>
    </div></div></div>

    <div class="modal fade" id="histModal" tabindex="-1"><div class="modal-dialog modal-lg modal-dialog-centered"><div class="modal-content" style="border-radius:16px">
        <div class="modal-header"><h5 class="modal-title"><i class="bi bi-clock-history me-2" style="color:var(--sc-cyan)"></i>Edit history</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body p-0"><table class="table explorer-table mb-0"><thead><tr><th>Time</th><th>User</th><th>Table</th><th>Column</th><th>Row</th><th>Old</th><th>New</th></tr></thead><tbody id="hBody"></tbody></table></div>
    </div></div></div>
@endsection

@push('scripts')
<script>
const $ = id => document.getElementById(id);

const params = new URLSearchParams(location.search);
const name = params.get("name") || @json(request('name', 'School'));
const schoolId = @json(request()->route('school', '1'));
$("schoolName").textContent = name; $("scopeName").textContent = name; $("scopeId").textContent = schoolId;

const TABLES = [
 ['notification_deliverability_logs','tenant',12112],['login_logs','tenant',6542],['vehicle_trackings','dependent',6123],
 ['notifications','dependent',3949],['audits','tenant',2151],['student_fee_items','tenant',1922],['exam_marks','tenant',994],
 ['asset_depreciation_entries','tenant',974],['assessment_results','tenant',915],['exam_results','tenant',896],
 ['kb_chatbot_messages','dependent',840],['student_attendances','tenant',711],['students','tenant',640],['fee_payments','tenant',588],
 ['staff_attendances','tenant',530],['library_issues','dependent',412],['homework_submissions','dependent',377],['sms_logs','tenant',340],
 ['transport_routes','tenant',215],['timetable_slots','tenant',198],['leave_requests','dependent',160],['guardians','tenant',148],
 ['classes','tenant',42],['sections','tenant',96],['subjects','tenant',58],['hostel_rooms','dependent',37],['events','tenant',29],
 ['inventory_items','tenant',24],['notices','tenant',18],['academic_years','tenant',6]
].map(t => ({name:t[0], type:t[1], rows:t[2]}));

$("sRows").textContent = TABLES.reduce((s,t)=>s+t.rows,0).toLocaleString("en-US");
$("sData").textContent = TABLES.length;
$("sTenant").textContent = TABLES.filter(t=>t.type==='tenant').length;
$("sDep").textContent = TABLES.filter(t=>t.type==='dependent').length;
$("filter").placeholder = `Filter ${TABLES.length} tables…`;

const fmt = n => n.toLocaleString("en-US");
let L = {q:'', type:'all', key:'rows', dir:-1}, editMode = false;
function renderList(){
  const list = TABLES.filter(t=>t.name.includes(L.q) && (L.type==='all'||t.type===L.type))
    .sort((a,b)=> L.key==='name' ? L.dir*a.name.localeCompare(b.name) : L.dir*(a.rows-b.rows));
  $("count").textContent = `Showing ${list.length} of ${TABLES.length} tables`;
  $("tbl").innerHTML = list.map((t,i)=>`<tr>
    <td class="text-muted">${i+1}</td><td class="tname">${t.name}</td>
    <td><span class="pill sm ${t.type==='tenant'?'pill-solid-grey':'pill-solid-gold'}">${t.type}</span></td>
    <td class="mono">${fmt(t.rows)}</td>
    <td class="text-center"><button class="btn-browse" data-b="${t.name}"><i class="bi bi-eye-fill"></i>Browse</button></td></tr>`).join('')
    || '<tr><td colspan="5" class="text-center text-muted py-4">No tables match. Clear the filter to see all tables.</td></tr>';
}
$("filter").addEventListener("input", e => { L.q = e.target.value.trim().toLowerCase(); renderList(); });
$("typeFilter").addEventListener("click", e => { const b = e.target.closest("button"); if(!b) return; L.type = b.dataset.t; $("typeFilter").querySelectorAll("button").forEach(x=>x.classList.toggle("active",x===b)); renderList(); });
document.querySelectorAll("th.sortable").forEach(th => th.addEventListener("click", () => { const s = th.dataset.s; L.dir = L.key===s ? -L.dir : (s==='name'?1:-1); L.key = s; renderList(); }));
renderList();

/* edit mode */
function toggleEdit(){
  if(!editMode && !confirm('Enable edit mode? Changes are logged in History.\n\nDemo: edits stay in this browser only.')) return;
  if(editMode && dirty.size && !confirm('Discard unsaved changes?')) return;
  editMode = !editMode; applyMode(); if(B.t) renderBrowse();
}
function applyMode(){
  $("editBar").classList.toggle("on", editMode);
  $("editMsg").innerHTML = editMode
    ? '<i class="bi bi-unlock-fill lead-ic"></i><b>Edit mode is ON.</b> Cells in the Browse popup can be changed.'
    : '<i class="bi bi-lock-fill lead-ic"></i>Read-only. Enable edit mode to modify this school\'s data.';
  const txt = editMode ? '<i class="bi bi-lock-fill me-1"></i>Disable edit mode' : '<i class="bi bi-pencil-square me-1"></i>Enable edit mode';
  $("editBtn").innerHTML = txt; $("bEdit").innerHTML = txt;
  $("bMode").textContent = editMode ? 'Edit mode' : 'Read-only';
  $("bMode").style.background = editMode ? 'var(--sc-gold)' : 'var(--sc-surface-soft)';
}
window.toggleEdit = toggleEdit;

/* browse + pagination + demo edits */
const COLS = ['id','school_id','name','status','created_at'], LOCKED = ['id','school_id','created_at'];
const edits = {}, history = [];
function demoPage(t, page, size){
  const total = TABLES.find(x=>x.name===t).rows, rows = [];
  for(let i=(page-1)*size+1; i<=Math.min(total,page*size); i++){
    const r = {id:i, school_id:schoolId, name:t+' #'+i, status:['active','pending','archived'][i%3], created_at:new Date(2026,0,1+(i%300)).toISOString().slice(0,10)};
    rows.push(Object.assign(r, (edits[t]||{})[i]||{}));
  }
  return {columns:COLS, rows, total};
}
const B = {t:null, page:1, size:10, total:0, cols:[], rows:[]}, dirty = new Map();
const bModal = new bootstrap.Modal('#browseModal');

$("tbl").addEventListener("click", e => { const b = e.target.closest("[data-b]"); if(!b) return; openBrowse(b.dataset.b); });
async function openBrowse(t){ B.t=t; B.page=1; $("bTitle").textContent=t; applyMode(); await renderBrowse(); bModal.show(); }
async function goPage(p){ if(dirty.size && !confirm('Discard unsaved changes on this page?')) return; B.page=p; renderBrowse(); }
window.goPage = goPage;

async function renderBrowse(){
  dirty.clear();
  const d = demoPage(B.t, B.page, B.size);
  Object.assign(B,{cols:d.columns, rows:d.rows, total:d.total});
  $("bSub").textContent = `Page ${B.page} · read-only view scoped to school_id = ${schoolId}`;
  $("bHead").innerHTML = '<tr>'+B.cols.map(c=>`<th class="text-nowrap">${c}${editMode&&!LOCKED.includes(c)?' <i class="bi bi-pencil small"></i>':''}</th>`).join('')+'</tr>';
  $("bBody").innerHTML = B.rows.map((r,i)=>'<tr>'+B.cols.map(c=>
    `<td data-i="${i}" data-c="${c}" ${editMode&&!LOCKED.includes(c)?'contenteditable="true"':''} class="${c==='id'?'mono':''}" style="${c==='id'?'text-align:left':''}">${r[c]??''}</td>`).join('')+'</tr>').join('');
  const pages = Math.max(1,Math.ceil(B.total/B.size)), p = B.page;
  $("pInfo").textContent = `${B.total?(p-1)*B.size+1:0}–${Math.min(p*B.size,B.total)} of ${fmt(B.total)} rows`;
  const nums = [...new Set([1,p-1,p,p+1,pages])].filter(n=>n>=1&&n<=pages).sort((a,b)=>a-b);
  const li = (l,n,dis,act)=>`<li class="page-item ${dis?'disabled':''} ${act?'active':''}"><a class="page-link" href="#" ${dis?'':`onclick="goPage(${n});return false;"`}>${l}</a></li>`;
  let h = li('«',1,p===1)+li('‹',p-1,p===1);
  nums.forEach((n,k)=>{ if(k&&n-nums[k-1]>1) h+=li('…',0,true); h+=li(n,n,false,n===p); });
  $("pager").innerHTML = h+li('›',p+1,p===pages)+li('»',pages,p===pages);
  updateSave();
}
window.renderBrowse = renderBrowse;

$("pSize").addEventListener("change", e => { if(dirty.size && !confirm('Discard unsaved changes?')){ e.target.value=B.size; return; } B.size=+e.target.value; B.page=1; renderBrowse(); });
$("bBody").addEventListener("input", e=>{
  const td = e.target.closest("td"); if(!td) return;
  const i = +td.dataset.i, c = td.dataset.c, k = i+':'+c, orig = String(B.rows[i][c]??'');
  td.textContent===orig ? dirty.delete(k) : dirty.set(k, td.textContent);
  td.classList.toggle("dirty", dirty.has(k)); updateSave();
});
function updateSave(){
  $("bSave").innerHTML = `<i class="bi bi-check2 me-1"></i>Save changes (${dirty.size})`;
  $("bSave").disabled = $("bDiscard").disabled = !(editMode && dirty.size);
}
function saveEdits(){
  const changes = {};
  dirty.forEach((v,k)=>{ const [i,c]=k.split(':'); const r=B.rows[i]; (changes[r.id]??={})[c]=v;
    history.unshift({time:new Date().toLocaleString(), user:'Super Admin', table:B.t, id:r.id, col:c, from:r[c], to:v}); });
  Object.entries(changes).forEach(([id,ch])=>{ ((edits[B.t]??={})[id]??={}); Object.assign(edits[B.t][id],ch); });
  renderBrowse(); renderHistory();
}
window.saveEdits = saveEdits;
function exportCsv(){
  const q = v=>`"${String(v??'').replace(/"/g,'""')}"`;
  const csv = [B.cols.join(','),...B.rows.map(r=>B.cols.map(c=>q(r[c])).join(','))].join('\n');
  Object.assign(document.createElement('a'),{href:URL.createObjectURL(new Blob([csv],{type:'text/csv'})),download:`${B.t}-page${B.page}.csv`}).click();
}
window.exportCsv = exportCsv;

function renderHistory(){
  $("hBody").innerHTML = history.length
    ? history.map(h=>`<tr><td>${h.time}</td><td>${h.user}</td><td class="tname">${h.table}</td><td>${h.col}</td><td class="mono" style="text-align:left">#${h.id}</td><td>${h.from}</td><td>${h.to}</td></tr>`).join('')
    : '<tr><td colspan="7" class="text-center text-muted py-4">No edits yet. Enable edit mode and save a change in Browse to see it here.</td></tr>';
}
$("histBtn").addEventListener("click", renderHistory);
renderHistory();

/* graph */
(function(){
  const ten = TABLES.filter(t=>t.type==='tenant').slice(0,8), dep = TABLES.filter(t=>t.type==='dependent').slice(0,6);
  let s = '', cx=400, cy=260;
  ten.forEach((t,i)=>{ const a=i/ten.length*6.283 - Math.PI/2, x=cx+Math.cos(a)*140, y=cy+Math.sin(a)*130;
    s+=`<line x1="${cx}" y1="${cy}" x2="${x}" y2="${y}" stroke="#c9d1dd"/>`;
    s+=`<rect x="${x-56}" y="${y-12}" width="112" height="24" rx="12" fill="#46566b"/><text x="${x}" y="${y+4}" text-anchor="middle" font-size="10" font-weight="600" fill="#fff">${t.name}</text>`;
    if(dep[i]){ const x2=cx+Math.cos(a)*255, y2=cy+Math.sin(a)*200;
      s+=`<line x1="${x}" y1="${y}" x2="${x2}" y2="${y2}" stroke="#edc47c" stroke-dasharray="4 3"/>`;
      s+=`<rect x="${x2-60}" y="${y2-12}" width="120" height="24" rx="12" fill="#edc47c"/><text x="${x2}" y="${y2+4}" text-anchor="middle" font-size="10" font-weight="600" fill="#2f3b4d">${dep[i].name}</text>`; }});
  s+=`<circle cx="${cx}" cy="${cy}" r="42" fill="#2fb8e6"/><text x="${cx}" y="${cy-2}" text-anchor="middle" font-size="12" font-weight="700" fill="#fff">school</text><text x="${cx}" y="${cy+13}" text-anchor="middle" font-size="10" fill="#fff">ID ${schoolId}</text>`;
  $("graph").innerHTML = s;
})();
</script>
@endpush
