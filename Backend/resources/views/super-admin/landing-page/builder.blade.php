@extends('layouts.super-admin')

@section('title', 'Website Builder')

@push('styles')
<style>
    .builder-grid { display:grid; grid-template-columns:420px minmax(0,1fr); gap:20px; align-items:start; }
    .panel { overflow:hidden; }
    .panel-tabs { display:grid; grid-template-columns:repeat(5,1fr); border-bottom:1px solid #e5e7eb; background:#f8fafc; }
    .panel-tabs button { border:0; background:transparent; padding:14px 8px; font-size:.74rem; font-weight:700; color:#64748b; border-bottom:2px solid transparent; }
    .panel-tabs button.active { color:#0f766e; border-bottom-color:#0f766e; background:#fff; }
    .panel-tabs i { font-size:1rem; margin-bottom:4px; }
    .panel-body { padding:18px; max-height:calc(100vh - 220px); overflow:auto; }
    .panel-body h4 { font-size:.95rem; font-weight:800; margin:0 0 14px; color:#0f172a; }
    .tpl-opt { display:block; width:100%; text-align:left; border:1px solid #dbe2ea; background:#fff; border-radius:12px; padding:14px; margin-bottom:10px; }
    .tpl-opt.on { border-color:#0f766e; box-shadow:0 0 0 2px rgba(15,118,110,.12); background:#f0fdfa; }
    .tpl-opt b { display:block; color:#0f172a; margin-bottom:4px; }
    .tpl-opt small { color:#64748b; display:block; }
    .pal-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
    .pal-card { border:1px solid #dbe2ea; background:#fff; border-radius:12px; padding:12px; text-align:left; }
    .pal-card.on { border-color:#0f766e; box-shadow:0 0 0 2px rgba(15,118,110,.12); }
    .pal-bar { display:flex; gap:6px; margin-bottom:8px; }
    .pal-bar i { width:24px; height:24px; border-radius:8px; display:block; }
    .color-row { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
    .sec-row { display:flex; align-items:center; gap:10px; border:1px solid #e5e7eb; background:#fff; border-radius:12px; padding:10px 12px; margin-bottom:8px; }
    .sec-row.sel { border-color:#0f766e; background:#f0fdfa; }
    .sec-row.off { opacity:.6; }
    .sec-row.fixed { background:#f8fafc; color:#64748b; }
    .sec-row .lbl { flex:1; font-weight:700; color:#0f172a; font-size:.86rem; }
    .sec-row .ico { color:#64748b; }
    .sec-row .grip { color:#94a3b8; cursor:grab; }
    .mini-btn { width:32px; height:32px; display:inline-grid; place-items:center; border:1px solid #dbe2ea; background:#fff; color:#475569; border-radius:8px; }
    .mini-btn:hover { color:#0f172a; border-color:#94a3b8; }
    .mini-btn.danger:hover { color:#dc2626; border-color:#fecaca; background:#fef2f2; }
    .img-slot { min-height:140px; border:1px dashed #cbd5e1; border-radius:12px; background:#f8fafc; display:grid; place-items:center; overflow:hidden; color:#64748b; }
    .img-slot img { width:100%; height:180px; object-fit:cover; display:block; }
    .list-item { border:1px solid #e5e7eb; border-radius:12px; padding:14px; margin-bottom:12px; background:#fcfcfd; }
    .li-bar { display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:10px; }
    .li-bar b { font-size:.84rem; color:#0f172a; }
    .btn-tool { display:inline-flex; align-items:center; gap:6px; border:1px solid #dbe2ea; background:#fff; color:#334155; border-radius:10px; padding:.55rem .85rem; font-size:.82rem; font-weight:700; text-decoration:none; }
    .btn-tool:hover { color:#0f172a; border-color:#94a3b8; background:#f8fafc; }
    .preview-card { overflow:hidden; }
    .preview-bar { display:flex; align-items:center; gap:14px; justify-content:space-between; padding:14px 16px; border-bottom:1px solid #e5e7eb; background:#f8fafc; flex-wrap:wrap; }
    .device-seg { display:flex; gap:6px; }
    .device-seg button { width:38px; height:38px; border:1px solid #dbe2ea; background:#fff; color:#64748b; border-radius:10px; }
    .device-seg button.active { color:#0f766e; border-color:#99f6e4; background:#f0fdfa; }
    .frame-wrap { background:#e5e7eb; padding:18px; min-height:720px; display:flex; justify-content:center; overflow:auto; }
    #frame { width:100%; max-width:100%; height:820px; border:0; background:#fff; border-radius:12px; box-shadow:0 18px 50px -28px rgba(15,23,42,.45); }
    .status-dot { display:inline-flex; align-items:center; gap:8px; color:#64748b; font-size:.82rem; }
    .status-dot::before { content:''; width:8px; height:8px; border-radius:999px; background:var(--c,#94a3b8); }
    @media (max-width: 1399.98px) { .builder-grid { grid-template-columns:1fr; } .panel-body { max-height:none; } }
</style>
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title mb-1"><i class="bi bi-brush me-2" style="color:var(--sc-cyan)"></i>Website Builder: <span id="schoolName">{{ $school?->name ?? 'Select a school' }}</span></h1>
            <p class="page-sub mb-0">
                <span id="subLine"></span>
                <span class="status-dot ms-2" id="saveState"></span>
                <span class="pill sm ms-1" id="pubState"></span>
            </p>
        </div>
        <div class="d-flex gap-2 flex-wrap align-items-center">
            <form method="GET" action="{{ route('super-admin.landing.builder') }}" class="d-flex gap-2">
                <select class="form-select form-select-sm" name="school" onchange="this.form.submit()" style="min-width:240px">
                    <option value="">Select school…</option>
                    @foreach ($schools as $s)
                        <option value="{{ $s->id }}" @selected($school?->id === $s->id)>{{ $s->name }}</option>
                    @endforeach
                </select>
            </form>
            <a href="{{ route('super-admin.landing.templates') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Templates</a>
            <a href="#" id="openSite" target="_blank" class="btn btn-outline-secondary btn-sm"><i class="bi bi-box-arrow-up-right me-1"></i>Open preview</a>
            <button class="btn btn-primary btn-sm" id="saveBtn" type="button" {{ $school ? '' : 'disabled' }}><i class="bi bi-floppy-fill me-1"></i>Save</button>
            <button class="btn btn-accent btn-sm" id="pubBtn" type="button" {{ $school ? '' : 'disabled' }}><i class="bi bi-rocket-takeoff-fill me-1"></i>Publish</button>
        </div>
    </div>

    @if (! $school)
        <div class="sc-card p-4">
            <div class="d-flex align-items-start gap-3">
                <div class="stat-icon"><i class="bi bi-building ic-cyan"></i></div>
                <div>
                    <h2 class="card-title mb-1">Choose a school to start building</h2>
                    <div class="text-muted">Select a school from the dropdown above, or open a template and click “Use for a school”.</div>
                </div>
            </div>
        </div>
    @else
        <div class="builder-grid">
            <section class="sc-card panel">
                <div class="panel-tabs" id="tabs"></div>
                <div class="panel-body plan-form" id="pb"></div>
            </section>

            <section class="sc-card preview-card">
                <div class="preview-bar">
                    <div class="device-seg" id="devices">
                        <button class="active" data-d="100%" title="Desktop" type="button"><i class="bi bi-display"></i></button>
                        <button data-d="820px" title="Tablet" type="button"><i class="bi bi-tablet"></i></button>
                        <button data-d="390px" title="Mobile" type="button"><i class="bi bi-phone"></i></button>
                    </div>
                    <small class="text-muted"><i class="bi bi-hand-index me-1"></i>Click any section in the preview to edit it</small>
                    <button class="btn-tool" id="refresh" type="button"><i class="bi bi-arrow-clockwise"></i>Refresh</button>
                </div>
                <div class="frame-wrap">
                    <iframe id="frame" title="Website preview"></iframe>
                </div>
            </section>
        </div>
    @endif

    <input type="file" id="file" accept="image/*" hidden>

    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div class="toast text-bg-success border-0" id="toast">
            <div class="toast-body"><i class="bi bi-check-circle-fill me-1"></i><span id="toastMsg"></span></div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('js/site-sections.js') }}"></script>
@php
    $schoolPayload = $school ? [
        'id' => $school->id,
        'name' => $school->name,
        'admin_phone' => $school->admin_phone,
        'admin_email' => $school->admin_email,
    ] : null;
@endphp
<script>
    const schoolPayload = @json($schoolPayload);
    const initialConfig = @json($initialConfig);
    const initialTemplate = @json($template);
    const initialPalette = @json($palette);
    const previewBase = @json(route('super-admin.landing.preview'));
    const saveUrl = schoolPayload ? @json(url('/super-admin/landing-page/schools')) + `/${schoolPayload.id}/save` : null;

    const $ = (s) => document.querySelector(s);
    const $$ = (s) => [...document.querySelectorAll(s)];
    const esc = SITE.esc;
    const toast = (m, bad) => {
        const t = $('#toast');
        if (!t) return;
        t.classList.toggle('text-bg-danger', !!bad);
        t.classList.toggle('text-bg-success', !bad);
        $('#toastMsg').textContent = m;
        bootstrap.Toast.getOrCreateInstance(t).show();
    };

    if (!schoolPayload) {
        // no-op
    } else {
        let cfg = initialConfig || SITE.makeDefault(initialTemplate || 'modern_campus', initialPalette || null, schoolPayload.name);
        if (!initialConfig) {
            cfg.school.name = schoolPayload.name;
            cfg.school.phone = schoolPayload.admin_phone || cfg.school.phone;
            cfg.school.email = schoolPayload.admin_email || cfg.school.email;
            if (initialTemplate) cfg.template = initialTemplate;
            if (initialPalette) { cfg.palette = initialPalette; cfg.colors = null; }
        } else {
            cfg.school = cfg.school || {};
            cfg.school.name = cfg.school.name || schoolPayload.name;
            cfg.school.phone = cfg.school.phone || schoolPayload.admin_phone || '';
            cfg.school.email = cfg.school.email || schoolPayload.admin_email || '';
            cfg.sections = (cfg.sections && cfg.sections.length) ? cfg.sections : SITE.defaultSections(cfg.school.name);
            if (initialTemplate) cfg.template = initialTemplate;
            if (initialPalette) { cfg.palette = initialPalette; cfg.colors = null; }
        }

        let dirty = !initialConfig || !!initialTemplate || !!initialPalette;
        let sel = 'hero';
        let tab = 'sections';
        let pending = null;
        let tm;

        const frame = $('#frame');
        frame.src = `${previewBase}?school=${schoolPayload.id}&builder=1`;

        const getP = (o, p) => p.split('.').reduce((a, k) => a == null ? a : a[k], o);
        const setP = (o, p, v) => { const ks = p.split('.'); const last = ks.pop(); ks.reduce((a, k) => a[k], o)[last] = v; };
        const post = () => { clearTimeout(tm); tm = setTimeout(() => frame.contentWindow && frame.contentWindow.postMessage({type:'site-config', config:cfg, select:sel}, '*'), 90); };
        const scrollPreview = () => { frame.contentWindow && frame.contentWindow.postMessage({type:'scroll', id:sel}, '*'); };
        frame.addEventListener('load', post);
        window.addEventListener('message', (e) => {
            if (e.data && e.data.type === 'pick') {
                sel = e.data.id;
                tab = 'content';
                renderPanel();
                post();
            }
        });

        $('#devices').addEventListener('click', (e) => {
            const b = e.target.closest('button');
            if (!b) return;
            $$('#devices button').forEach((x) => x.classList.toggle('active', x === b));
            frame.style.width = b.dataset.d;
        });
        $('#refresh').addEventListener('click', () => { frame.src = frame.src; });
        $('#openSite').href = `${previewBase}?school=${schoolPayload.id}`;

        function markState() {
            const mb = (JSON.stringify(cfg).length / 1048576).toFixed(1);
            $('#saveState').style.setProperty('--c', dirty ? 'var(--sc-gold)' : 'var(--sc-cyan)');
            $('#saveState').textContent = (dirty ? 'Unsaved changes' : 'All changes saved') + ` · ${mb} MB`;
            $('#pubState').className = 'pill sm ms-1 ' + (cfg.published ? 'pill-solid-cyan' : 'pill-grey');
            $('#pubState').textContent = cfg.published ? 'Published' : 'Draft';
            $('#pubBtn').innerHTML = cfg.published ? '<i class="bi bi-eye-slash-fill me-1"></i>Unpublish' : '<i class="bi bi-rocket-takeoff-fill me-1"></i>Publish';
            $('#subLine').textContent = `${SITE.tplBy(cfg.template).name} · ${cfg.colors ? 'Custom colours' : (SITE.PALETTES[cfg.palette]?.name || 'Colours')}`;
        }
        const commit = () => { dirty = true; markState(); post(); };

        async function persist(msg) {
            try {
                const res = await fetch(saveUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ config: cfg }),
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok) {
                    throw new Error(data.message || 'Save failed');
                }
                cfg = data.config || cfg;
                dirty = false;
                markState();
                post();
                toast(msg);
            } catch (e) {
                toast('Could not save. Check image sizes or try again.', true);
            }
        }

        $('#saveBtn').addEventListener('click', () => persist('Saved.'));
        $('#pubBtn').addEventListener('click', () => { cfg.published = !cfg.published; persist(cfg.published ? 'Published.' : 'Unpublished — site is a draft again.'); });
        addEventListener('beforeunload', (e) => { if (dirty) { e.preventDefault(); e.returnValue = ''; } });

        const T = (k, l, h) => ({k, t:'text', l, h});
        const Ta = (k, l, h, rows) => ({k, t:'textarea', l, h, rows});
        const Im = (k, l, h) => ({k, t:'image', l, h});
        const SCHOOL = [T('name','School name'), T('tagline','Tagline'), Im('logo','Logo','Transparent PNG works best'), T('phone','Phone'), T('email','Email'), Ta('address','Address',null,2), T('footer','Footer text','Leave empty for the default © line')];

        function field(f, val, path) {
            const id = 'f_' + path.replace(/\W+/g, '_');
            const hint = f.h ? `<div class="form-text">${esc(f.h)}</div>` : '';
            if (f.t === 'text') return `<div class="mb-3"><label class="form-label" for="${id}">${esc(f.l)}</label><input class="form-control" id="${id}" data-path="${path}" value="${esc(val)}">${hint}</div>`;
            if (f.t === 'textarea') return `<div class="mb-3"><label class="form-label" for="${id}">${esc(f.l)}</label><textarea class="form-control" id="${id}" rows="${f.rows || 3}" data-path="${path}">${esc(val)}</textarea>${hint}</div>`;
            if (f.t === 'icon') return `<div class="mb-3"><label class="form-label" for="${id}">${esc(f.l)}</label><select class="form-select" id="${id}" data-path="${path}">${SITE.ICONS.map((i) => `<option ${i === val ? 'selected' : ''}>${i}</option>`).join('')}</select></div>`;
            if (f.t === 'image') return `<div class="mb-3 imgfield"><label class="form-label">${esc(f.l)}</label><div class="img-slot">${val ? `<img src="${esc(val)}" alt="">` : '<span><i class="bi bi-image me-1"></i>No image yet</span>'}</div>
                <div class="d-flex gap-2 mt-2"><button type="button" class="btn-tool" data-upload="${path}"><i class="bi bi-upload"></i>Upload</button><button type="button" class="btn-tool" data-clear="${path}" ${val ? '' : 'disabled'}><i class="bi bi-trash3"></i>Remove</button></div>
                <input class="form-control form-control-sm mt-2" data-path="${path}" data-url placeholder="…or paste an image URL" value="${val && !String(val).startsWith('data:') ? esc(val) : ''}">${hint}</div>`;
            if (f.t === 'list') return `<div class="mb-3"><label class="form-label">${esc(f.l)}</label>${(val || []).map((it, i) => `<div class="list-item"><div class="li-bar"><b>${esc(f.item)} ${i + 1}</b><span>
                <button type="button" class="mini-btn" data-mv="${path}|${i}|-1" ${i === 0 ? 'disabled' : ''} title="Move up"><i class="bi bi-arrow-up"></i></button><button type="button" class="mini-btn" data-mv="${path}|${i}|1" ${i === val.length - 1 ? 'disabled' : ''} title="Move down"><i class="bi bi-arrow-down"></i></button><button type="button" class="mini-btn danger" data-rm="${path}|${i}" title="Remove"><i class="bi bi-x-lg"></i></button></span></div>
                ${f.fields.map((sf) => field(sf, it[sf.k], `${path}.${i}.${sf.k}`)).join('')}</div>`).join('')}<button type="button" class="btn-tool" data-add="${path}" data-blank="${esc(JSON.stringify(f.blank))}"><i class="bi bi-plus-lg"></i>Add ${esc(f.item.toLowerCase())}</button></div>`;
            return '';
        }

        const TABS = [['template','Template','layout-text-window'],['colors','Colours','palette'],['sections','Sections','list-ol'],['content','Content','pencil-square'],['school','School','bank']];
        function tabTemplate() {
            return `<h4>Choose a template</h4>${SITE.templates().filter((t) => t.active || t.slug === cfg.template).map((t) => `<button type="button" class="tpl-opt ${t.slug === cfg.template ? 'on' : ''}" data-tpl="${t.slug}"><b>${esc(t.name)} ${t.slug === cfg.template ? '<i class="bi bi-check-circle-fill" style="color:var(--sc-cyan)"></i>' : ''}</b><small>${esc(t.desc)}</small></button>`).join('')}
                <div class="form-text">Your content and images are kept when you switch templates.</div>`;
        }
        function tabColors() {
            const p = SITE.PALETTES[cfg.palette] || SITE.PALETTES.ocean;
            return `<h4>Colour schemes</h4><div class="pal-grid mb-4">${Object.entries(SITE.PALETTES).map(([k, v]) => `<button type="button" class="pal-card ${k === cfg.palette && !cfg.colors ? 'on' : ''}" data-pal="${k}"><span class="pal-bar"><i style="background:${v.primary}"></i><i style="background:${v.dark}"></i><i style="background:${v.accent}"></i></span><b>${v.name}</b></button>`).join('')}</div>
                <h4>Custom colours</h4><div class="color-row mb-2"><div><label class="form-label" for="cPrimary">Main colour</label><input type="color" id="cPrimary" class="form-control form-control-color" value="${(cfg.colors && cfg.colors.primary) || p.primary}"></div><div><label class="form-label" for="cAccent">Accent colour</label><input type="color" id="cAccent" class="form-control form-control-color" value="${(cfg.colors && cfg.colors.accent) || p.accent}"></div></div>
                <div class="form-text mb-2">Shades for backgrounds and buttons are generated from the main colour.</div>${cfg.colors ? '<button type="button" class="btn-tool" data-reset-colors><i class="bi bi-arrow-counterclockwise"></i>Back to the scheme</button>' : ''}`;
        }
        function tabSections() {
            const n = cfg.sections.length;
            return `<h4>Drag, or use the arrows, to reorder sections</h4>
                <div class="sec-row fixed"><i class="bi bi-lock-fill ico"></i><span class="lbl">Header &amp; navigation</span><small class="text-muted">fixed</small></div>
                ${cfg.sections.map((s, i) => `<div class="sec-row ${s.id === sel ? 'sel' : ''} ${s.visible ? '' : 'off'}" draggable="true" data-i="${i}" data-id="${s.id}"><i class="bi bi-grip-vertical grip"></i><i class="bi bi-${SITE.META[s.type].icon} ico"></i><span class="lbl">${SITE.META[s.type].label}</span>
                    <button class="mini-btn" type="button" data-up="${i}" ${i === 0 ? 'disabled' : ''} title="Move up"><i class="bi bi-arrow-up"></i></button><button class="mini-btn" type="button" data-down="${i}" ${i === n - 1 ? 'disabled' : ''} title="Move down"><i class="bi bi-arrow-down"></i></button>
                    <button class="mini-btn" type="button" data-eye="${i}" title="${s.visible ? 'Hide section' : 'Show section'}"><i class="bi bi-eye${s.visible ? '' : '-slash'}"></i></button><button class="mini-btn" type="button" data-edit="${s.id}" title="Edit content"><i class="bi bi-pencil-fill"></i></button></div>`).join('')}
                <div class="sec-row fixed"><i class="bi bi-lock-fill ico"></i><span class="lbl">Footer</span><small class="text-muted">fixed</small></div>
                <button type="button" class="btn-tool mt-2" data-reset-layout><i class="bi bi-arrow-counterclockwise"></i>Reset order &amp; visibility</button>`;
        }
        function tabContent() {
            const i = cfg.sections.findIndex((s) => s.id === sel);
            const s = cfg.sections[i];
            return `<div class="mb-3"><label class="form-label">Section</label><select class="form-select" id="secPick">${cfg.sections.map((x) => `<option value="${x.id}" ${x.id === sel ? 'selected' : ''}>${SITE.META[x.type].label}${x.visible ? '' : ' (hidden)'}</option>`).join('')}</select></div>
                ${s.visible ? '' : '<div class="alert alert-warning py-2 small">This section is hidden on the website. Turn it on in the Sections tab.</div>'}
                ${SITE.SCHEMA[s.type].map((f) => field(f, s.data[f.k], `sections.${i}.data.${f.k}`)).join('')}
                <button type="button" class="btn-tool" data-reset-section="${s.id}"><i class="bi bi-arrow-counterclockwise"></i>Reset this section</button>`;
        }
        const tabSchool = () => `<h4>School details</h4>${SCHOOL.map((f) => field(f, cfg.school[f.k], 'school.' + f.k)).join('')}`;

        function renderPanel(keep) {
            const body = $('#pb');
            const y = body.scrollTop;
            $('#tabs').innerHTML = TABS.map((t) => `<button class="${t[0] === tab ? 'active' : ''}" data-tab="${t[0]}" type="button"><i class="bi bi-${t[2]} d-block"></i>${t[1]}</button>`).join('');
            body.innerHTML = {template:tabTemplate, colors:tabColors, sections:tabSections, content:tabContent, school:tabSchool}[tab]();
            if (keep) body.scrollTop = y;
            markState();
        }

        $('#tabs').addEventListener('click', (e) => {
            const b = e.target.closest('[data-tab]');
            if (b) { tab = b.dataset.tab; renderPanel(); }
        });

        const move = (i, d) => {
            const j = i + d;
            if (j < 0 || j >= cfg.sections.length) return;
            [cfg.sections[i], cfg.sections[j]] = [cfg.sections[j], cfg.sections[i]];
            commit();
            renderPanel(true);
            setTimeout(scrollPreview, 150);
        };

        $('#pb').addEventListener('click', (e) => {
            const t = e.target;
            let b;
            if ((b = t.closest('[data-tpl]'))) { cfg.template = b.dataset.tpl; commit(); renderPanel(true); }
            else if ((b = t.closest('[data-pal]'))) { cfg.palette = b.dataset.pal; cfg.colors = null; commit(); renderPanel(true); }
            else if (t.closest('[data-reset-colors]')) { cfg.colors = null; commit(); renderPanel(true); }
            else if ((b = t.closest('[data-up]'))) move(+b.dataset.up, -1);
            else if ((b = t.closest('[data-down]'))) move(+b.dataset.down, 1);
            else if ((b = t.closest('[data-eye]'))) { const s = cfg.sections[+b.dataset.eye]; s.visible = !s.visible; commit(); renderPanel(true); }
            else if ((b = t.closest('[data-edit]'))) { sel = b.dataset.edit; tab = 'content'; renderPanel(); post(); scrollPreview(); }
            else if (t.closest('[data-reset-layout]')) { const d = SITE.defaultSections(cfg.school.name); cfg.sections = d.map((x) => ({...x, data: (cfg.sections.find((s) => s.id === x.id) || x).data})); commit(); renderPanel(true); }
            else if ((b = t.closest('[data-reset-section]'))) { const i = cfg.sections.findIndex((s) => s.id === b.dataset.resetSection); cfg.sections[i].data = SITE.defaultSections(cfg.school.name).find((s) => s.id === b.dataset.resetSection).data; commit(); renderPanel(true); toast('Section reset to the template default.'); }
            else if ((b = t.closest('[data-add]'))) { getP(cfg, b.dataset.add).push(JSON.parse(b.dataset.blank)); commit(); renderPanel(true); }
            else if ((b = t.closest('[data-rm]'))) { const [p, i] = b.dataset.rm.split('|'); getP(cfg, p).splice(+i, 1); commit(); renderPanel(true); }
            else if ((b = t.closest('[data-mv]'))) { const [p, i, d] = b.dataset.mv.split('|'); const a = getP(cfg, p); const x = +i; const y = x + +d; if (y >= 0 && y < a.length) { [a[x], a[y]] = [a[y], a[x]]; commit(); renderPanel(true); } }
            else if ((b = t.closest('[data-upload]'))) { pending = b.dataset.upload; $('#file').click(); }
            else if ((b = t.closest('[data-clear]'))) { setP(cfg, b.dataset.clear, ''); commit(); renderPanel(true); }
            else if ((b = t.closest('.sec-row[data-id]'))) { sel = b.dataset.id; renderPanel(true); post(); scrollPreview(); }
        });

        $('#pb').addEventListener('input', (e) => {
            const el = e.target;
            if (el.dataset.path) { setP(cfg, el.dataset.path, el.value); commit(); }
            else if (el.id === 'cPrimary' || el.id === 'cAccent') { cfg.colors = {primary:$('#cPrimary').value, accent:$('#cAccent').value}; commit(); }
        });
        $('#pb').addEventListener('change', (e) => {
            const el = e.target;
            if (el.id === 'secPick') { sel = el.value; renderPanel(true); post(); scrollPreview(); }
            else if (el.id === 'cPrimary' || el.id === 'cAccent') renderPanel(true);
            else if (el.dataset.url !== undefined) renderPanel(true);
        });

        let dragI = null;
        $('#pb').addEventListener('dragstart', (e) => { const r = e.target.closest('.sec-row[data-i]'); if (r) { dragI = +r.dataset.i; e.dataTransfer.effectAllowed = 'move'; e.dataTransfer.setData('text/plain', String(dragI)); } });
        $('#pb').addEventListener('dragover', (e) => { const r = e.target.closest('.sec-row[data-i]'); if (r && dragI !== null) { e.preventDefault(); $$('.sec-row').forEach((x) => x.classList.remove('drag-over')); r.classList.add('drag-over'); } });
        $('#pb').addEventListener('drop', (e) => { const r = e.target.closest('.sec-row[data-i]'); if (!r || dragI === null) return; e.preventDefault(); const [m] = cfg.sections.splice(dragI, 1); cfg.sections.splice(+r.dataset.i, 0, m); dragI = null; commit(); renderPanel(true); });
        $('#pb').addEventListener('dragend', () => { dragI = null; $$('.sec-row').forEach((x) => x.classList.remove('drag-over')); });

        function resizeImage(file, max) {
            return new Promise((res, rej) => {
                const r = new FileReader();
                r.onload = () => {
                    const im = new Image();
                    im.onload = () => {
                        const s = Math.min(1, max / Math.max(im.width, im.height));
                        const c = document.createElement('canvas');
                        c.width = Math.round(im.width * s);
                        c.height = Math.round(im.height * s);
                        c.getContext('2d').drawImage(im, 0, 0, c.width, c.height);
                        res(c.toDataURL(file.type === 'image/png' && max <= 500 ? 'image/png' : 'image/jpeg', 0.82));
                    };
                    im.onerror = rej;
                    im.src = r.result;
                };
                r.onerror = rej;
                r.readAsDataURL(file);
            });
        }

        $('#file').addEventListener('change', async (e) => {
            const f = e.target.files[0];
            e.target.value = '';
            if (!f || !pending) return;
            if (!f.type.startsWith('image/')) return toast('Please choose an image file.', true);
            try {
                setP(cfg, pending, await resizeImage(f, pending === 'school.logo' ? 500 : 1600));
                commit();
                renderPanel(true);
                toast('Image added — remember to Save.');
            } catch {
                toast("Couldn't read that image.", true);
            }
        });

        renderPanel();
    }
</script>
@endpush
