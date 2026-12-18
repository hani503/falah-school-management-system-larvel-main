(function () {
  const root = document.getElementById('templateApp');
  if (!root) return;

  const config = window.TEMPLATE_CONFIG || {};
  let T = Array.isArray(config.templates) ? config.templates.slice() : [];
  const csrf = config.csrf || '';
  const routes = config.routes || {};
  const urlFor = (name, id) => (routes[name] || '').replace('__ID__', id);

  const SAMPLE = {school_name:'YUG INTERNATIONAL SCHOOL',school_address:'12 Education Road, New Delhi',school_phone:'+91 98765 43210',academic_session:'2026-27',issue_date:'18-12-2026',principal_name:'Dr. S. Mehta',
    student_name:'RAHUL KUMAR',first_name:'Rahul',last_name:'Kumar',dob:'14-05-2012',dob_words:'Fourteenth May Two Thousand Twelve',gender:'Male',admission_no:'01235',admission_date:'01-04-2019',class_section:'X (A)',roll_no:'27',blood_group:'B+',nationality:'Indian',religion:'Hindu',category:'General',student_phone:'98765 00000',
    father_name:'RAMU KUMAR',mother_name:'RUPA DEVI',guardian_name:'RAMU KUMAR',parent_phone:'98765 11111',address:'45 Green Park, New Delhi',
    certificate_no:'CC-2026-0042',certificate_title:'Certificate of Completion',course_title:'Python for Beginners',completion_date:'15-12-2026',conduct:'Good',reason_leaving:'Parent transfer',tc_no:'TC/2026/118',
    receipt_no:'RC-10452',amount_paid:'12,500',amount_words:'Twelve thousand five hundred only',payment_mode:'UPI',balance:'0',fee_table:'<table border=1 cellpadding=4 style="width:100%;border-collapse:collapse"><tr><td>Tuition Fee</td><td>9,000</td></tr><tr><td>Transport</td><td>3,500</td></tr></table>',
    exam_name:'Term 1 Examination',result_status:'PASS',rank:'4',teacher_remark:'Excellent progress. Keep it up!',exam_table:'',
    consolidated_marks_table:'<table border=1 cellpadding=4 style="width:100%;border-collapse:collapse;font-size:13px"><tr><th>Subject</th><th>Marks</th><th>Grade</th></tr><tr><td>English</td><td>88</td><td>A1</td></tr><tr><td>Maths</td><td>94</td><td>A1</td></tr><tr><td>Science</td><td>81</td><td>A2</td></tr></table>',
    staff_name:'Anita Sharma',designation:'Senior Teacher',employee_id:'EMP-0218',department:'Science'};
  const fill = (h) => String(h || '').replace(/\[(\w+)\]/g, (m, k) => (SAMPLE[k] ?? m));

  const PH = {Student:['student_name','first_name','last_name','dob','dob_words','gender','admission_no','admission_date','class_section','roll_no','blood_group','nationality','religion','category','student_phone'],
    'Parents & Guardian':['father_name','mother_name','guardian_name','parent_phone','address'],
    School:['school_name','school_address','school_phone','academic_session','issue_date','principal_name'],
    Certificate:['certificate_no','certificate_title','course_title','completion_date','conduct','reason_leaving','tc_no'],
    Fee:['receipt_no','fee_table','amount_paid','amount_words','payment_mode','balance'],
    Exam:['exam_name','exam_table','consolidated_marks_table','result_status','rank','teacher_remark'],
    Staff:['staff_name','designation','employee_id','department']};

  const $ = (id) => document.getElementById(id);
  const q = $('tplQ'), chips = $('tplChips'), grid = $('tplGrid'), cats = $('tplCats');
  const vList = $('vList'), vEdit = $('vEdit');
  const eTitle = $('eTitle'), eName = $('eName'), eCat = $('eCat'), eDel = $('delBtn');
  const ed = $('tplEd'), src = $('tplSrc'), upBox = $('upBox'), rmThumb = $('rmThumb'), pq = $('pq'), phList = $('phList');
  const pvBox = $('pvBox');

  let cat = 'All', cur = null, saved = null, range = null;

  function toast(m, kind) {
    const e = document.createElement('div');
    e.className = 'alert py-2 px-3 mb-2 shadow ' + (kind === 'error' ? 'alert-danger' : 'alert-dark');
    e.textContent = m;
    $('tplToast').append(e);
    setTimeout(() => e.remove(), 2800);
  }

  function esc(s){ return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }

  function renderChips() {
    const cs = [...new Set(T.map(t => t.category).filter(Boolean))].sort();
    chips.innerHTML = [['All', T.length], ...cs.map(c => [c, T.filter(t => t.category === c).length])]
      .map(([c, n]) => `<span class="tpl-chip ${c===cat?'on':''}" data-c="${esc(c)}">${esc(c)}<span class="n">${n}</span></span>`).join('');
    cats.innerHTML = cs.map(c => `<option value="${esc(c)}">`).join('');
  }

  function renderGrid() {
    const term = (q.value || '').trim().toLowerCase();
    const list = T.filter(t => (cat === 'All' || t.category === cat) && String(t.name || '').toLowerCase().includes(term));
    grid.innerHTML = list.map(t => `<div class="col-12 col-md-6 col-xl-3"><div class="tpl-card">
      <div class="tpl-thumb" data-id="${t.id}" data-action="edit">${t.thumbnail ? `<img src="${t.thumbnail}" alt="">` : `<div class="pg" data-w="${t.width || 794}" data-h="${t.height || 559}">${fill(t.html)}</div>`}</div>
      <div class="p-3 pt-2"><div class="fw-semibold mb-1">${esc(t.name)}</div><div class="d-flex justify-content-between align-items-center">
        <span class="tpl-cat-badge">${esc(t.category || 'General')}</span>
        <span>
          <button class="tpl-ico" title="Edit" data-action="edit" data-id="${t.id}"><i class="bi bi-pencil"></i></button>
          ${t.is_system ? '<button class="tpl-ico" title="System template: cannot be deleted" disabled><i class="bi bi-lock-fill"></i></button>' : `<button class="tpl-ico del" title="Delete" data-action="delete" data-id="${t.id}"><i class="bi bi-trash"></i></button>`}
        </span></div></div></div></div>`).join('')
      || '<div class="col-12 text-center text-muted py-5">No templates match. Clear the search or pick "All".</div>';
    scalePreviews();
  }

  function scalePreviews() {
    grid.querySelectorAll('.tpl-thumb .pg').forEach(pg => {
      const box = pg.parentElement, w = +pg.dataset.w || 794, h = +pg.dataset.h || 559;
      const s = Math.min(box.clientWidth / w, box.clientHeight / h);
      Object.assign(pg.style, {width: w + 'px', height: h + 'px', transform: `scale(${s})`, marginLeft: Math.max(0, (box.clientWidth - w * s) / 2) + 'px'});
    });
  }
  function content() { return src.style.display === 'block' ? src.value : ed.innerHTML; }
  function dirty() {
    if (!cur) return false;
    const base = JSON.parse(saved || '{}');
    return eName.value !== (cur.name || '') || eCat.value !== (cur.category || '') || content() !== (cur.html || '') || (cur.thumbnail || '') !== (base.thumbnail || '');
  }

  ['keyup','mouseup','blur'].forEach(ev => ed.addEventListener(ev, () => {
    const s = getSelection();
    if (s.rangeCount && ed.contains(s.anchorNode)) range = s.getRangeAt(0).cloneRange();
  }));
  function restore(){ ed.focus(); if(range){ const s=getSelection(); s.removeAllRanges(); s.addRange(range); } }

  function setThumb(srcData) {
    cur.thumbnail = srcData || null;
    upBox.innerHTML = (srcData ? `<img src="${srcData}" alt="">` : '<span><i class="bi bi-cloud-upload fs-3 d-block"></i>Click to upload</span>') + '<input type="file" id="tplFile" accept="image/png,image/jpeg,image/webp" hidden>';
    rmThumb.style.display = srcData ? '' : 'none';
    const file = $('tplFile');
    file.addEventListener('change', (e) => {
      const f = e.target.files[0]; if (!f) return;
      if (f.size > 2 * 1024 * 1024) { toast('Image must be 2MB or smaller.', 'error'); return; }
      const r = new FileReader(); r.onload = () => setThumb(r.result); r.readAsDataURL(f);
    });
  }

  function openEdit(id) {
    const found = id ? T.find(t => Number(t.id) === Number(id)) : null;
    cur = found ? JSON.parse(JSON.stringify(found)) : {id:null,name:'',category:'General',width:794,height:559,is_system:false,thumbnail:null,html:'<div style="width:794px;height:559px;box-sizing:border-box;padding:30px;font-family:Arial"><h2>[school_name]</h2><p>Start typing, and click placeholders on the right to insert them.</p></div>'};
    saved = JSON.stringify(cur);
    eTitle.textContent = cur.id ? ('Edit Template: ' + (cur.name || '')) : 'New Template';
    eName.value = cur.name || '';
    eCat.value = cur.category || 'General';
    ed.innerHTML = cur.html || '';
    src.style.display = 'none'; src.value = ''; ed.style.display = 'block';
    range = null;
    setThumb(cur.thumbnail);
    eDel.style.display = (cur.id && !cur.is_system) ? '' : 'none';
    eDel.dataset.id = cur.id || '';
    $('saveBtn').textContent = cur.id ? 'Update Template' : 'Create Template';
    vList.style.display = 'none'; vEdit.style.display = '';
    window.scrollTo(0, 0);
  }

  function closeEdit() {
    if (dirty() && !confirm('Discard unsaved changes?')) return;
    vEdit.style.display = 'none'; vList.style.display = '';
    renderChips(); renderGrid();
  }

  async function saveTpl() {
    const name = eName.value.trim(), category = eCat.value.trim(), html = content().trim();
    if (!name || !category || !html) { toast('Name, category and content are required.', 'error'); return; }
    const m = html.match(/width:\s*(\d+)px[^}]*height:\s*(\d+)px/i) || html.match(/width:\s*(\d+)px/i);
    const wMatch = html.match(/width:\s*(\d+)px/i);
    const hMatch = html.match(/height:\s*(\d+)px/i);
    const payload = {name, category, html, width: wMatch ? +wMatch[1] : (cur.width || 794), height: hMatch ? +hMatch[1] : (cur.height || 559), thumbnail: cur.thumbnail || null};

    const isNew = !cur.id;
    const url = isNew ? routes.store : urlFor('update', cur.id);
    const method = isNew ? 'POST' : 'PUT';
    $('saveBtn').disabled = true;
    try {
      const res = await fetch(url, {method, headers: {'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrf}, body: JSON.stringify(payload)});
      const data = await res.json().catch(() => ({}));
      if (!res.ok) {
        const msg = data.message || (data.errors ? Object.values(data.errors).flat().join(' ') : 'Could not save template.');
        throw new Error(msg);
      }
      const tpl = data.template;
      if (isNew) T.push(tpl); else { const i = T.findIndex(x => Number(x.id) === Number(tpl.id)); if (i > -1) T[i] = tpl; }
      cur = JSON.parse(JSON.stringify(tpl)); saved = JSON.stringify(cur);
      toast(data.message || 'Template saved.');
      closeEdit();
    } catch (err) {
      toast(err.message || 'Save failed.', 'error');
    } finally {
      $('saveBtn').disabled = false;
    }
  }

  async function delTpl(id) {
    const t = T.find(x => Number(x.id) === Number(id));
    if (!t || t.is_system) return;
    if (!confirm('Delete "' + t.name + '"? This cannot be undone.')) return;
    try {
      const res = await fetch(urlFor('destroy', t.id), {method:'DELETE', headers:{'Accept':'application/json','X-CSRF-TOKEN':csrf}});
      const data = await res.json().catch(() => ({}));
      if (!res.ok) throw new Error(data.message || 'Could not delete template.');
      T = T.filter(x => Number(x.id) !== Number(t.id));
      toast(data.message || 'Template deleted.');
      if (vEdit.style.display !== 'none') { vEdit.style.display='none'; vList.style.display=''; }
      renderChips(); renderGrid();
    } catch (err) {
      toast(err.message || 'Delete failed.', 'error');
    }
  }
  // Toolbar
  const tb = $('tplTb');
  tb.addEventListener('mousedown', e => { if (e.target.closest('button')) e.preventDefault(); });
  tb.addEventListener('click', e => {
    const b = e.target.closest('button[data-c]'); if (!b) return;
    restore(); document.execCommand(b.dataset.c);
  });
  $('fontSel').addEventListener('change', e => { restore(); document.execCommand('fontName', false, e.target.value); });
  $('colSel').addEventListener('input', e => { restore(); document.execCommand('foreColor', false, e.target.value); });
  $('tblBtn').addEventListener('click', () => { restore(); document.execCommand('insertHTML', false, '<table border="1" cellpadding="6" style="border-collapse:collapse;width:100%"><tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr><tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr></table><br>'); });
  $('lnkBtn').addEventListener('click', () => { const u = prompt('Link URL (https://…)'); if (u) { restore(); document.execCommand('createLink', false, u); } });
  $('srcBtn').addEventListener('click', () => {
    const on = src.style.display === 'block';
    if (on) { ed.innerHTML = src.value; src.style.display = 'none'; ed.style.display = 'block'; }
    else { src.value = ed.innerHTML; src.style.display = 'block'; ed.style.display = 'none'; }
  });

  function renderPH() {
    const term = (pq.value || '').trim().toLowerCase();
    phList.innerHTML = Object.entries(PH).map(([g, ks]) => {
      const f = ks.filter(k => k.includes(term));
      return f.length ? `<div class="tpl-grp"><h6>${g}</h6>${f.map(k => `<button type="button" class="tpl-tag" data-k="${k}">[${k}]</button>`).join('')}</div>` : '';
    }).join('') || '<p class="text-muted small">No placeholders match your search.</p>';
  }
  pq.addEventListener('input', renderPH);
  phList.addEventListener('mousedown', e => { if (e.target.closest('.tpl-tag')) e.preventDefault(); });
  phList.addEventListener('click', e => {
    const t = e.target.closest('.tpl-tag'); if (!t) return;
    if (src.style.display === 'block') { const s = src; s.setRangeText('[' + t.dataset.k + ']', s.selectionStart, s.selectionEnd, 'end'); s.focus(); }
    else { restore(); document.execCommand('insertText', false, '[' + t.dataset.k + ']'); }
  });

  function preview() {
    const html = content();
    const m = html.match(/width:\s*(\d+)px/);
    pvBox.innerHTML = `<div style="width:${m ? m[1] : 794}px;margin:auto;background:#fff;box-shadow:0 1px 8px rgba(0,0,0,.2)">${fill(html)}</div>`;
    new bootstrap.Modal('#pvModal').show();
  }

  // Events
  q.addEventListener('input', renderGrid);
  chips.addEventListener('click', e => { const c = e.target.closest('.tpl-chip'); if (c) { cat = c.dataset.c; renderChips(); renderGrid(); } });
  grid.addEventListener('click', e => {
    const actionEl = e.target.closest('[data-action]');
    if (!actionEl) return;
    const id = actionEl.dataset.id;
    const action = actionEl.dataset.action;
    if (action === 'edit') openEdit(id);
    if (action === 'delete') delTpl(id);
  });
  $('addTplBtn').addEventListener('click', () => openEdit(null));
  $('cancelEditBtn').addEventListener('click', closeEdit);
  $('saveBtn').addEventListener('click', saveTpl);
  $('previewBtn').addEventListener('click', preview);
  eDel.addEventListener('click', () => { if (cur && cur.id) delTpl(cur.id); });
  rmThumb.addEventListener('click', e => { e.preventDefault(); setThumb(null); });
  window.addEventListener('resize', () => { if (vList.style.display !== 'none') renderGrid(); });

  renderChips();
  renderGrid();
  renderPH();
})();
