@extends('layouts.super-admin')

@section('title', 'Templates')

@push('styles')
<link href="{{ asset('css/school-templates.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="tpl-wrap" id="templateApp">
  <div id="vList">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
      <div>
        <h2 class="mb-0">Ready Templates</h2>
        <small class="text-muted">Platform-wide certificate, ID card &amp; document catalog</small>
      </div>
      <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary" id="addTplBtn" type="button"><i class="bi bi-plus-lg"></i> Add New Template</button>
        <a class="btn btn-slate" href="#" onclick="return false;" title="Canvas Designer coming soon"><i class="bi bi-magic"></i> Canvas Designer</a>
      </div>
    </div>
    <div class="tpl-panel p-3 mb-3">
      <input id="tplQ" class="form-control mb-3" style="max-width:420px" placeholder="Search by name…">
      <div id="tplChips" class="d-flex flex-wrap gap-2"></div>
    </div>
    <div id="tplGrid" class="row g-3"></div>
  </div>

  <div id="vEdit" style="display:none">
    <h2 class="mb-3">Edit Template</h2>
    <div class="row g-3">
      <div class="col-lg-8">
        <div class="tpl-panel top-gold p-0">
          <div class="p-3 border-bottom"><b id="eTitle"></b></div>
          <div class="p-3">
            <div class="row g-3 mb-3">
              <div class="col-md-6"><label class="form-label fw-semibold">Template Name <span class="text-danger">*</span></label><input id="eName" class="form-control"></div>
              <div class="col-md-6"><label class="form-label fw-semibold">Category <span class="text-danger">*</span></label><input id="eCat" class="form-control" list="tplCats"><datalist id="tplCats"></datalist></div>
            </div>
            <label class="form-label fw-semibold">Thumbnail Preview Image <span class="text-muted fw-normal">(Optional)</span></label>
            <div class="d-flex gap-3 mb-3">
              <label class="tpl-upload" id="upBox"><input type="file" id="tplFile" accept="image/png,image/jpeg,image/webp" hidden><span><i class="bi bi-cloud-upload fs-3 d-block"></i>Click to upload</span></label>
              <small class="text-muted">Upload a screenshot for faster gallery loading. JPG, PNG or WebP, max 2MB. If empty, the gallery draws a live preview from the content.<br><a href="#" id="rmThumb" class="text-danger" style="display:none">Remove thumbnail</a></small>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-1">
              <label class="form-label fw-semibold mb-0">Content <span class="text-danger">*</span></label>
              <button class="btn btn-sm btn-outline-secondary" type="button" id="previewBtn"><i class="bi bi-eye"></i> Preview with sample data</button>
            </div>
            <div class="tpl-tb" id="tplTb">
              <button type="button" data-c="undo" title="Undo"><i class="bi bi-arrow-counterclockwise"></i></button>
              <button type="button" data-c="redo" title="Redo"><i class="bi bi-arrow-clockwise"></i></button>
              <select id="fontSel" title="Font"><option>Arial</option><option>Georgia</option><option>Times New Roman</option><option>Courier New</option></select>
              <button type="button" data-c="bold" title="Bold"><b>B</b></button><button type="button" data-c="underline" title="Underline"><u>U</u></button>
              <input type="color" id="colSel" value="#2F3B4D" title="Text colour">
              <button type="button" data-c="insertUnorderedList" title="Bullets"><i class="bi bi-list-ul"></i></button>
              <button type="button" data-c="insertOrderedList" title="Numbers"><i class="bi bi-list-ol"></i></button>
              <button type="button" data-c="justifyLeft"><i class="bi bi-text-left"></i></button><button type="button" data-c="justifyCenter"><i class="bi bi-text-center"></i></button><button type="button" data-c="justifyRight"><i class="bi bi-text-right"></i></button>
              <button type="button" id="tblBtn" title="Insert table"><i class="bi bi-table"></i></button>
              <button type="button" id="lnkBtn" title="Link"><i class="bi bi-link-45deg"></i></button>
              <button type="button" id="srcBtn" title="HTML source"><i class="bi bi-code-slash"></i></button>
            </div>
            <div id="tplEd" contenteditable="true" spellcheck="false"></div>
            <textarea id="tplSrc"></textarea>
          </div>
          <div class="p-3 border-top d-flex justify-content-between">
            <button id="delBtn" class="btn btn-outline-danger" type="button"><i class="bi bi-trash"></i> Delete</button>
            <div class="d-flex gap-2">
              <button class="btn btn-light border" type="button" id="cancelEditBtn">Cancel</button>
              <button class="btn btn-gold px-4" type="button" id="saveBtn">Update Template</button>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="tpl-panel top-slate p-3">
          <h5 class="mb-1"><i class="bi bi-code-slash"></i> Available Placeholders <small class="text-muted fs-6">(click to insert)</small></h5>
          <input id="pq" class="form-control form-control-sm my-2" placeholder="Search placeholders… e.g. father, dob">
          <div class="tpl-scroll-y" id="phList"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="pvModal" tabindex="-1"><div class="modal-dialog modal-xl modal-dialog-scrollable"><div class="modal-content">
  <div class="modal-header py-2"><h5 class="modal-title">Preview (sample data)</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body" style="background:var(--sc-grey-soft,#EEF1F4)"><div id="pvBox" style="overflow:auto"></div></div>
</div></div></div>
<div id="tplToast"></div>
@endsection

@push('scripts')
<script>
  window.TEMPLATE_CONFIG = {
    csrf: @json(csrf_token()),
    templates: @json($templates),
    routes: {
      store: @json(route('super-admin.templates.store')),
      update: @json(route('super-admin.templates.update', ['template' => '__ID__'])),
      destroy: @json(route('super-admin.templates.destroy', ['template' => '__ID__']))
    }
  };
</script>
<script src="{{ asset('js/school-templates.js') }}"></script>
@endpush
