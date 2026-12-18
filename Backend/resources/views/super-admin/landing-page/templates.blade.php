@extends('layouts.super-admin')

@section('title', 'School Website Templates')

@push('styles')
<style>
    .tpl-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:24px; }
    .tpl-card { background:#fff; border:1px solid #e5e7eb; border-radius:16px; overflow:hidden; box-shadow:0 10px 28px -24px rgba(15,23,42,.35); }
    .tpl-card.off { opacity:.72; }
    .tpl-preview { position:relative; aspect-ratio:16/10; background:#eef2f7; overflow:hidden; border-bottom:1px solid #e5e7eb; }
    .tpl-preview iframe { position:absolute; top:0; left:0; width:1280px; height:900px; border:0; transform-origin:0 0; pointer-events:none; background:#fff; }
    .tpl-preview .pill { position:absolute; top:14px; right:14px; z-index:2; }
    .tpl-body { padding:18px 18px 16px; }
    .tpl-body h3 { margin:0; font-size:1.2rem; font-weight:800; color:#0f172a; }
    .tpl-slug { color:#64748b; font-size:.78rem; margin-top:4px; font-family:ui-monospace,SFMono-Regular,Menlo,monospace; }
    .tpl-desc { color:#475569; font-size:.9rem; margin:10px 0 14px; min-height:42px; }
    .pal-dots { display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:16px; }
    .pal-dots small { color:#64748b; font-weight:700; font-size:.72rem; text-transform:uppercase; letter-spacing:.05em; margin-right:4px; }
    .pal-dot { width:22px; height:22px; border-radius:999px; border:2px solid #fff; box-shadow:0 0 0 1px #cbd5e1; padding:0; cursor:pointer; }
    .pal-dot.on { box-shadow:0 0 0 2px #0f766e; transform:scale(1.08); }
    .tpl-actions { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
    .tpl-actions .grow { flex:1; }
    .btn-tool { display:inline-flex; align-items:center; gap:6px; border:1px solid #dbe2ea; background:#fff; color:#334155; border-radius:10px; padding:.55rem .85rem; font-size:.82rem; font-weight:700; text-decoration:none; }
    .btn-tool:hover { color:#0f172a; border-color:#94a3b8; background:#f8fafc; }
    .btn-tool.primary { background:#0f766e; border-color:#0f766e; color:#fff; }
    .btn-tool.primary:hover { background:#115e59; color:#fff; }
    .callout { background:#f8fafc; border:1px solid #e2e8f0; border-radius:14px; padding:14px 16px; color:#475569; margin-bottom:20px; }
    .filter-bar { display:flex; gap:14px; align-items:center; flex-wrap:wrap; margin-bottom:20px; }
    .filter-bar .input-group { max-width:420px; }
    .seg-filter { display:flex; background:#f1f5f9; border-radius:10px; padding:4px; gap:4px; }
    .seg-filter button { border:0; background:transparent; color:#64748b; padding:.45rem .9rem; border-radius:8px; font-weight:700; font-size:.82rem; }
    .seg-filter button.active { background:#fff; color:#0f172a; box-shadow:0 1px 2px rgba(15,23,42,.08); }
    .showing { color:#64748b; font-size:.82rem; }
    .mini-btn { width:34px; height:34px; display:inline-grid; place-items:center; border:1px solid #dbe2ea; background:#fff; color:#475569; border-radius:9px; }
    .mini-btn:hover { color:#0f172a; border-color:#94a3b8; }
    .mini-btn.danger:hover { color:#dc2626; border-color:#fecaca; background:#fef2f2; }
    @media (max-width: 1199.98px) { .tpl-grid { grid-template-columns:1fr; } }
</style>
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title mb-1"><i class="bi bi-palette-fill me-2" style="color:var(--sc-cyan)"></i>School Website Templates</h1>
            <p class="page-sub">Manage landing page templates and assign them to schools.</p>
        </div>
        <button class="btn btn-accent" id="addBtn" type="button"><i class="bi bi-plus-lg me-1"></i>Add Template</button>
    </div>

    <div class="callout"><i class="bi bi-lightbulb-fill me-1" style="color:var(--sc-gold)"></i>Pick a template and a colour scheme, then use <b>Use for a school</b>. In the <b>Website Builder</b> you can reorder sections, hide them, change colours and upload images.</div>

    <div class="filter-bar">
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input class="form-control" id="q" placeholder="Search templates by name, description, slug…">
        </div>
        <div class="seg-filter" id="seg">
            <button class="active" data-s="" type="button">All</button>
            <button data-s="active" type="button">Active</button>
            <button data-s="inactive" type="button">Inactive</button>
        </div>
        <span class="showing ms-auto" id="showing"></span>
    </div>

    <div class="tpl-grid" id="grid"></div>
    <div class="text-center text-muted p-5 d-none" id="empty">
        <i class="bi bi-layout-text-window-reverse fs-1 d-block mb-2"></i>No templates match your search.
    </div>

    <div class="modal fade" id="useModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:16px">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><i class="bi bi-brush me-2" style="color:var(--sc-cyan)"></i>Use “<span id="useName"></span>”</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-0 plan-form">
                    <label class="form-label" for="useSchool">School</label>
                    <select class="form-select mb-1" id="useSchool">
                        @foreach ($schools as $s)
                            <option value="{{ $s['id'] }}" data-name="{{ $s['name'] }}" data-has="{{ $s['has_config'] ? '1' : '0' }}">{{ $s['name'] }}</option>
                        @endforeach
                    </select>
                    <div class="form-text mb-3" id="useCurrent"></div>
                    <label class="form-label" for="usePal">Colour scheme</label>
                    <select class="form-select" id="usePal"></select>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" id="useAssign">Assign now</button>
                    <button type="button" class="btn btn-primary" id="useBuild"><i class="bi bi-brush me-1"></i>Open in builder</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content needs-validation plan-form" id="addForm" novalidate style="border-radius:16px">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><i class="bi bi-plus-circle-fill me-2" style="color:var(--sc-gold)"></i>Add template</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-0 row g-3">
                    <div class="col-12">
                        <label class="form-label" for="tName">Name <span class="req">*</span></label>
                        <input class="form-control" id="tName" required placeholder="e.g. Heritage Gold">
                        <div class="invalid-feedback">Required.</div>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="tSlug">Slug <span class="req">*</span></label>
                        <input class="form-control" id="tSlug" required pattern="[a-z0-9_]+" placeholder="heritage_gold">
                        <div class="invalid-feedback" id="slugErr">Lowercase letters, numbers and underscores only.</div>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="tDesc">Description</label>
                        <textarea class="form-control" id="tDesc" rows="2"></textarea>
                    </div>
                    <div class="col-6">
                        <label class="form-label" for="tBase">Base layout</label>
                        <select class="form-select" id="tBase"></select>
                    </div>
                    <div class="col-6">
                        <label class="form-label" for="tPal">Default colours</label>
                        <select class="form-select" id="tPal"></select>
                    </div>
                    <div class="col-12 form-text">A template is a base layout plus a default colour scheme and name.</div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary" type="submit">Add template</button>
                </div>
            </form>
        </div>
    </div>

    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div class="toast text-bg-success border-0" id="toast">
            <div class="toast-body"><i class="bi bi-check-circle-fill me-1"></i><span id="toastMsg"></span></div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('js/site-sections.js') }}"></script>
<script>
    const $ = (s) => document.querySelector(s);
    const $$ = (s) => [...document.querySelectorAll(s)];
    const toast = (m, bad) => {
        const t = $('#toast');
        t.classList.toggle('text-bg-danger', !!bad);
        t.classList.toggle('text-bg-success', !bad);
        $('#toastMsg').textContent = m;
        bootstrap.Toast.getOrCreateInstance(t).show();
    };

    const P = SITE.PALETTES;
    const palSel = {};
    let status = '';
    const previewUrl = (t, pal) => `{{ route('super-admin.landing.preview') }}?preview=1&template=${encodeURIComponent(t.slug)}&palette=${encodeURIComponent(pal)}&name=${encodeURIComponent('Sunrise International School')}`;
    const builderUrl = (schoolId, template, palette) => `{{ route('super-admin.landing.builder') }}?school=${encodeURIComponent(schoolId)}&template=${encodeURIComponent(template)}&palette=${encodeURIComponent(palette)}`;

    function cardHtml(t) {
        const pk = palSel[t.slug] = palSel[t.slug] || t.palette;
        return `<article class="tpl-card ${t.active ? '' : 'off'}" data-slug="${t.slug}" data-search="${SITE.esc((t.name + ' ' + t.desc + ' ' + t.slug).toLowerCase())}">
            <div class="tpl-preview">
                <iframe loading="lazy" tabindex="-1" title="${SITE.esc(t.name)} preview" src="${previewUrl(t, pk)}"></iframe>
                <span class="pill ${t.active ? 'pill-solid-cyan' : 'pill-grey'}">${t.active ? 'Active' : 'Inactive'}</span>
            </div>
            <div class="tpl-body">
                <h3>${SITE.esc(t.name)}</h3>
                <div class="tpl-slug">${t.slug}</div>
                <p class="tpl-desc">${SITE.esc(t.desc)}</p>
                <div class="pal-dots">
                    <small>Colours</small>
                    ${Object.entries(P).map(([k, p]) => `<button type="button" class="pal-dot ${k === pk ? 'on' : ''}" data-pal="${k}" title="${p.name}" style="background:linear-gradient(135deg,${p.primary} 50%,${p.accent} 50%)"></button>`).join('')}
                </div>
                <div class="tpl-actions">
                    <a class="btn-tool" data-prev target="_blank" href="${previewUrl(t, pk)}"><i class="bi bi-eye"></i>Preview</a>
                    <button type="button" class="btn-tool primary" data-use="${t.slug}"><i class="bi bi-brush"></i>Use for a school</button>
                    <span class="grow"></span>
                    <div class="form-check form-switch m-0" title="Available to schools">
                        <input class="form-check-input" type="checkbox" data-toggle="${t.slug}" ${t.active ? 'checked' : ''}>
                    </div>
                    ${t.custom ? `<button type="button" class="mini-btn danger" data-del="${t.slug}" title="Delete template"><i class="bi bi-trash3-fill"></i></button>` : ''}
                </div>
            </div>
        </article>`;
    }

    function renderAll() {
        $('#grid').innerHTML = SITE.templates().map(cardHtml).join('');
        fit();
        filter();
    }

    function filter() {
        const q = $('#q').value.trim().toLowerCase();
        let n = 0;
        document.querySelectorAll('.tpl-card').forEach((c) => {
            const on = c.querySelector('[data-toggle]').checked;
            const ok = c.dataset.search.includes(q) && (!status || (status === 'active') === on);
            c.hidden = !ok;
            if (ok) n++;
        });
        $('#showing').textContent = `Showing ${n} of ${document.querySelectorAll('.tpl-card').length} templates`;
        $('#empty').classList.toggle('d-none', n > 0);
    }

    function fit() {
        document.querySelectorAll('.tpl-preview').forEach((p) => {
            const f = p.querySelector('iframe');
            if (p.clientWidth) {
                f.style.transform = `scale(${p.clientWidth / 1280})`;
            }
        });
    }

    new ResizeObserver(fit).observe($('#grid'));
    addEventListener('resize', fit);
    $('#q').addEventListener('input', filter);
    $('#seg').addEventListener('click', (e) => {
        const b = e.target.closest('button');
        if (!b) return;
        status = b.dataset.s;
        $$('#seg button').forEach((x) => x.classList.toggle('active', x === b));
        filter();
    });

    $('#grid').addEventListener('click', (e) => {
        const card = e.target.closest('.tpl-card');
        if (!card) return;
        const slug = card.dataset.slug;
        const t = SITE.tplBy(slug);
        const dot = e.target.closest('[data-pal]');

        if (dot) {
            palSel[slug] = dot.dataset.pal;
            card.querySelectorAll('.pal-dot').forEach((d) => d.classList.toggle('on', d === dot));
            card.querySelector('iframe').src = previewUrl(t, dot.dataset.pal);
            card.querySelector('[data-prev]').href = previewUrl(t, dot.dataset.pal);
        }
        if (e.target.closest('[data-use]')) {
            openUse(t);
        }
        if (e.target.closest('[data-del]') && confirm(`Delete template “${t.name}”? Schools already using it keep their site.`)) {
            SITE.removeTemplate(slug);
            renderAll();
            toast('Template deleted.');
        }
    });

    $('#grid').addEventListener('change', (e) => {
        const sw = e.target.closest('[data-toggle]');
        if (!sw) return;
        const card = sw.closest('.tpl-card');
        SITE.setActive(sw.dataset.toggle, sw.checked);
        card.classList.toggle('off', !sw.checked);
        const pill = card.querySelector('.pill');
        pill.className = 'pill ' + (sw.checked ? 'pill-solid-cyan' : 'pill-grey');
        pill.textContent = sw.checked ? 'Active' : 'Inactive';
        filter();
        toast(`${SITE.tplBy(sw.dataset.toggle).name} is now ${sw.checked ? 'available to' : 'hidden from'} schools.`);
    });

    let useT = null;
    $('#usePal').innerHTML = Object.entries(P).map(([k, p]) => `<option value="${k}">${p.name}</option>`).join('');

    function current() {
        const opt = $('#useSchool').selectedOptions[0];
        if (!opt) {
            $('#useCurrent').textContent = 'No schools found. Add a school first.';
            return;
        }
        $('#useCurrent').textContent = opt.dataset.has === '1'
            ? 'This school already has a saved website. Opening builder will load it.'
            : 'Not customised yet — starts from the selected template.';
    }

    function openUse(t) {
        useT = t;
        $('#useName').textContent = t.name;
        $('#usePal').value = palSel[t.slug] || t.palette;
        current();
        bootstrap.Modal.getOrCreateInstance($('#useModal')).show();
    }

    $('#useSchool')?.addEventListener('change', current);

    $('#useBuild').addEventListener('click', () => {
        const schoolId = $('#useSchool').value;
        if (!schoolId) {
            toast('Add a school first.', true);
            return;
        }
        location.href = builderUrl(schoolId, useT.slug, $('#usePal').value);
    });

    $('#useAssign').addEventListener('click', async () => {
        const schoolId = $('#useSchool').value;
        const opt = $('#useSchool').selectedOptions[0];
        if (!schoolId || !opt) {
            toast('Add a school first.', true);
            return;
        }
        const name = opt.dataset.name;
        const cfg = SITE.makeDefault(useT.slug, $('#usePal').value, name);
        cfg.school.name = name;

        try {
            const res = await fetch(`{{ url('/super-admin/landing-page/schools') }}/${schoolId}/save`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ config: cfg }),
            });
            if (!res.ok) {
                throw new Error('Save failed');
            }
            bootstrap.Modal.getInstance($('#useModal')).hide();
            opt.dataset.has = '1';
            current();
            toast(`${useT.name} assigned to ${name}.`);
        } catch (e) {
            toast('Could not save the template. Try again.', true);
        }
    });

    $('#tBase').innerHTML = Object.entries(SITE.BASES).map(([k, v]) => `<option value="${k}">${v}</option>`).join('');
    $('#tPal').innerHTML = $('#usePal').innerHTML;
    $('#addBtn').addEventListener('click', () => {
        $('#addForm').reset();
        $('#addForm').classList.remove('was-validated');
        bootstrap.Modal.getOrCreateInstance($('#addModal')).show();
    });
    $('#tName').addEventListener('input', (e) => {
        if (!$('#tSlug')._edited) {
            $('#tSlug').value = e.target.value.toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/^_|_$/g, '');
        }
    });
    $('#tSlug').addEventListener('input', (e) => { e.target._edited = true; });
    $('#addForm').addEventListener('submit', (e) => {
        e.preventDefault();
        const f = e.target;
        const slug = $('#tSlug').value.trim();
        $('#tSlug').setCustomValidity(SITE.templates().some((t) => t.slug === slug) ? 'dup' : '');
        $('#slugErr').textContent = $('#tSlug').validity.customError ? 'That slug already exists.' : 'Lowercase letters, numbers and underscores only.';
        f.classList.add('was-validated');
        if (!f.checkValidity()) return;
        SITE.addTemplate({
            slug,
            name: $('#tName').value.trim(),
            desc: $('#tDesc').value.trim() || 'Custom template.',
            base: $('#tBase').value,
            palette: $('#tPal').value,
        });
        $('#tSlug')._edited = false;
        bootstrap.Modal.getInstance($('#addModal')).hide();
        renderAll();
        toast('Template added.');
    });

    renderAll();
</script>
@endpush
