@extends('layouts.super-admin')

@section('title', $isEdit ? 'Edit Subscription Plan' : 'Add New Subscription Plan')

@php
    $billingModel = old('billing_model', $plan->billing_model ?? 'flat');
    $selectedAddons = collect(old('addons', $plan->addons ?? []))->values()->all();
    $selectedModules = collect(old('modules', $plan->modules ?? []))->values()->all();
    $addonOptions = [
        ['key' => 'whatsapp', 'name' => 'WhatsApp Channel', 'type' => 'Channel', 'monthly' => 299, 'yearly' => 2990],
        ['key' => 'priority_support', 'name' => 'Priority Support', 'type' => 'Flat', 'monthly' => 999, 'yearly' => 9990],
        ['key' => 'online_exams', 'name' => 'Online Exams Module', 'type' => 'Module', 'monthly' => 399, 'yearly' => 3990],
        ['key' => 'transport', 'name' => 'Transport Module', 'type' => 'Module', 'monthly' => 499, 'yearly' => 4990],
        ['key' => 'accounts_finance', 'name' => 'Accounts & Finance (accounts) Module', 'type' => 'Module', 'monthly' => 99, 'yearly' => 990],
        ['key' => 'hostel', 'name' => 'Hostel', 'type' => 'Module', 'monthly' => 500, 'yearly' => 6000],
        ['key' => 'seat_pack', 'name' => 'Seat Pack - 100 students', 'type' => 'Seats', 'monthly' => 500, 'yearly' => 5000],
        ['key' => 'study_center', 'name' => 'Study Center', 'type' => 'Module', 'monthly' => 50, 'yearly' => 500],
    ];
    $moduleOptions = [
        ['key' => 'school_website', 'label' => 'School Website', 'icon' => 'globe2'],
        ['key' => 'homework', 'label' => 'Homework', 'icon' => 'pencil-square'],
        ['key' => 'library_management', 'label' => 'Library Management', 'icon' => 'book-half'],
        ['key' => 'transport', 'label' => 'Transport', 'icon' => 'bus-front-fill'],
        ['key' => 'hostel', 'label' => 'Hostel', 'icon' => 'building'],
        ['key' => 'inventory', 'label' => 'Inventory', 'icon' => 'boxes'],
        ['key' => 'asset_management', 'label' => 'Asset Management', 'icon' => 'gem'],
        ['key' => 'ai_assistant', 'label' => 'AI Assistant & Analytics', 'icon' => 'robot'],
        ['key' => 'knowledge_base', 'label' => 'Knowledge Base & Chatbot', 'icon' => 'chat-square-text-fill'],
        ['key' => 'study_center', 'label' => 'Study Center', 'icon' => 'laptop'],
        ['key' => 'live_classes', 'label' => 'Live Classes', 'icon' => 'camera-video-fill'],
        ['key' => 'accounts_finance', 'label' => 'Accounts & Finance', 'icon' => 'calculator-fill'],
        ['key' => 'front_office', 'label' => 'Front Office', 'icon' => 'building-fill'],
        ['key' => 'lead_management', 'label' => 'Lead Management', 'icon' => 'funnel-fill'],
        ['key' => 'communications', 'label' => 'Communications', 'icon' => 'megaphone-fill'],
        ['key' => 'online_examinations', 'label' => 'Online Examinations', 'icon' => 'ui-checks'],
        ['key' => 'biometric_attendance', 'label' => 'Biometric Attendance', 'icon' => 'fingerprint'],
        ['key' => 'cbc_competency', 'label' => 'CBC / Competency Academics', 'icon' => 'bullseye'],
        ['key' => 'holistic_progress_card', 'label' => 'Holistic Progress Card', 'icon' => 'person-arms-up'],
        ['key' => 'student_health_records', 'label' => 'Student Health Records', 'icon' => 'heart-pulse-fill'],
        ['key' => 'apps_center', 'label' => 'Apps Center', 'icon' => 'grid-3x3-gap-fill'],
        ['key' => 'ptm', 'label' => 'Parent-Teacher Meetings', 'icon' => 'people-fill'],
        ['key' => 'lesson_planner', 'label' => 'Lesson Planner', 'icon' => 'journal-check'],
        ['key' => 'digital_evaluation', 'label' => 'Digital Evaluation (OSM)', 'icon' => 'pen-fill'],
        ['key' => 'qr_attendance', 'label' => 'QR Code Attendance', 'icon' => 'qr-code'],
        ['key' => 'assessment', 'label' => 'Assessment', 'icon' => 'clipboard-check-fill'],
        ['key' => 'surveys_feedback', 'label' => 'Surveys & Feedback', 'icon' => 'bar-chart-fill'],
        ['key' => 'student_teacher_chat', 'label' => 'Student-Teacher Chat', 'icon' => 'chat-dots-fill'],
        ['key' => 'compliance_governance', 'label' => 'Compliance & Governance', 'icon' => 'shield-check'],
        ['key' => 'cctv_surveillance', 'label' => 'CCTV / Live Surveillance', 'icon' => 'camera-reels-fill'],
        ['key' => 'engagement_creatives', 'label' => 'Engagement & Creatives', 'icon' => 'palette-fill'],
        ['key' => 'alumni', 'label' => 'Alumni', 'icon' => 'mortarboard-fill'],
        ['key' => 'classroom_management', 'label' => 'Classroom Management', 'icon' => 'easel-fill'],
        ['key' => 'lab_management', 'label' => 'Lab Management', 'icon' => 'beaker'],
        ['key' => 'canteen', 'label' => 'Canteen & Cashless Campus', 'icon' => 'egg-fried'],
        ['key' => 'online_courses', 'label' => 'Online Courses', 'icon' => 'play-btn-fill'],
    ];
@endphp

@section('content')
    <div class="page-head">
        <h1 class="page-title mb-0">{{ $isEdit ? 'Edit Subscription Plan' : 'Add New Subscription Plan' }}</h1>
        <a href="{{ route($routes['index']) }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to plans</a>
    </div>

    <form method="POST"
          action="{{ $isEdit ? route($routes['update'], $plan) : route($routes['store']) }}"
          class="sc-card plan-form"
          id="planForm">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="form-card-head"><i class="bi bi-card-checklist me-2"></i>Plan Details</div>
        <div class="p-4">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <div class="fw-semibold mb-1">Please fix the following errors:</div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="mb-4">
                <label class="form-label" for="name">Plan Name <span class="req">*</span></label>
                <input class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                       value="{{ old('name', $plan->name) }}" placeholder="e.g., Starter, Growth" required>
                @error('name')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <label class="form-label">Billing Model <span class="req">*</span></label>
            <input type="hidden" name="billing_model" id="billingModel" value="{{ $billingModel }}">
            <div><div class="model-seg" id="modelSeg"></div></div>
            <div class="table-responsive">
                <table class="table table-bordered model-table">
                    <thead><tr><th style="width:110px">Model</th><th>What the school pays</th><th style="width:34%">What happens at the seat limit</th></tr></thead>
                    <tbody id="modelRows"></tbody>
                </table>
            </div>
            <p class="form-hint"><i class="bi bi-lightbulb-fill" style="color:var(--sc-gold)"></i> Per-student and Hybrid recompute seats from the live roll at renewal, so they do <b>not</b> use the overage ledger - that would bill the same students twice.</p>
            @error('billing_model')
                <div class="text-danger small mb-2">{{ $message }}</div>
            @enderror

            <div class="row g-3 mb-3">
                <div class="col-md-4" id="maxStudentsWrap">
                    <label class="form-label" for="maxStudents"><span id="maxLbl">Max Students</span> <span class="req" id="maxReq">*</span></label>
                    <input type="number" min="1" class="form-control @error('max_students') is-invalid @enderror"
                           id="maxStudents" name="max_students" value="{{ old('max_students', $plan->max_students) }}" placeholder="e.g., 200">
                    <div class="form-text d-none" id="maxHelp">Optional abuse ceiling.</div>
                    @error('max_students')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4" data-for="hybrid">
                    <label class="form-label" for="includedStudents">Included Students <span class="req">*</span></label>
                    <input type="number" min="1" class="form-control @error('included_students') is-invalid @enderror"
                           id="includedStudents" name="included_students" value="{{ old('included_students', $plan->included_students) }}" placeholder="e.g., 200">
                    <div class="form-text">Base price covers this many students.</div>
                    @error('included_students')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="storage">Storage Limit (MB) <span class="req">*</span></label>
                    <input type="number" min="1" class="form-control @error('storage_limit_mb') is-invalid @enderror"
                           id="storage" name="storage_limit_mb" value="{{ old('storage_limit_mb', $plan->storage_limit_mb ?? 1024) }}" required>
                    <div class="form-text" id="gbHint">{{ old('storage_limit_mb', $plan->storage_limit_mb ?? 1024) }} MB</div>
                    @error('storage_limit_mb')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="trialDays">Trial Duration (Days)</label>
                    <input type="number" min="0" class="form-control @error('trial_days') is-invalid @enderror"
                           id="trialDays" name="trial_days" value="{{ old('trial_days', $plan->trial_days ?? 14) }}">
                    @error('trial_days')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label" for="pm"><span id="pmLbl">Monthly Price (PKR)</span> <span class="req">*</span></label>
                    <input type="number" step="0.01" min="0" class="form-control @error('monthly_price') is-invalid @enderror"
                           id="pm" name="monthly_price" value="{{ old('monthly_price', $plan->monthly_price) }}" placeholder="e.g., 999.00" required>
                    @error('monthly_price')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="py"><span id="pyLbl">Yearly Price (PKR)</span> <span class="req">*</span></label>
                    <input type="number" step="0.01" min="0" class="form-control @error('yearly_price') is-invalid @enderror"
                           id="py" name="yearly_price" value="{{ old('yearly_price', $plan->yearly_price) }}" placeholder="e.g., 9999.00" required>
                    @error('yearly_price')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6" data-for="hybrid">
                    <label class="form-label" for="um">Unit rate above bucket - monthly (PKR / student) <span class="req">*</span></label>
                    <input type="number" step="0.01" min="0" class="form-control @error('unit_rate_monthly') is-invalid @enderror"
                           id="um" name="unit_rate_monthly" value="{{ old('unit_rate_monthly', $plan->unit_rate_monthly) }}" placeholder="e.g., 12.00">
                    @error('unit_rate_monthly')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6" data-for="hybrid">
                    <label class="form-label" for="uy">Unit rate above bucket - yearly (PKR / student) <span class="req">*</span></label>
                    <input type="number" step="0.01" min="0" class="form-control @error('unit_rate_yearly') is-invalid @enderror"
                           id="uy" name="unit_rate_yearly" value="{{ old('unit_rate_yearly', $plan->unit_rate_yearly) }}" placeholder="e.g., 120.00">
                    @error('unit_rate_yearly')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-check form-switch toggle-lg mb-2" data-for="flat" id="overageWrap">
                <input type="hidden" name="allow_overage" value="0">
                <input class="form-check-input" type="checkbox" id="overage" name="allow_overage" value="1" @checked(old('allow_overage', $plan->allow_overage))>
                <label class="form-check-label" for="overage"><i class="bi bi-arrow-up-right-circle me-1" style="color:var(--sc-cyan)"></i>Allow overage</label>
                <div class="form-text">Off (default): admission is blocked once Max Students is reached. On: the school keeps working and the extra students appear as a line item on their next invoice. Never applies to trial plans.</div>
            </div>

            <div class="hr-soft"></div>

            <h2 class="form-section">Add-ons Offered <small>(optional)</small></h2>
            <p class="form-hint">Schools on this plan can buy these at checkout. This selection is saved with the plan. Manage the catalogue under <a href="{{ route('super-admin.addons') }}">Plan Add-ons</a>.</p>
            <div class="row g-2 mb-2" id="addons">
                @foreach ($addonOptions as $addon)
                    @php
                        $checked = in_array($addon['key'], $selectedAddons, true);
                    @endphp
                    <div class="col-md-6">
                        <div class="addon-card {{ $checked ? 'on' : '' }}" data-addon-card="{{ $addon['key'] }}">
                            <div class="form-check ps-0 d-flex align-items-center gap-2">
                                <input class="form-check-input m-0" type="checkbox" id="addon_{{ $addon['key'] }}" name="addons[]" value="{{ $addon['key'] }}" @checked($checked)>
                                <label for="addon_{{ $addon['key'] }}" class="nm">{{ $addon['name'] }}</label>
                                <span class="pill pill-solid-cyan ms-1">{{ $addon['type'] }}</span>
                            </div>
                            <div class="pr">PKR {{ number_format($addon['monthly'], 2) }}/mo &middot; PKR {{ number_format($addon['yearly'], 2) }}/yr</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="hr-soft"></div>

            <div class="mb-3">
                <label class="form-label" for="desc">Description</label>
                <textarea class="form-control @error('description') is-invalid @enderror" id="desc" name="description" rows="3" placeholder="Enter a short description of the plan">{{ old('description', $plan->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="hr-soft"></div>

            <div class="d-flex justify-content-between align-items-end flex-wrap gap-2">
                <h2 class="form-section mb-0">Module Permissions <small>(Optional)</small></h2>
                <div class="small"><a href="#" id="permAll" class="text-decoration-none fw-semibold" style="color:var(--sc-cyan)">Select all</a> &middot; <a href="#" id="permNone" class="text-decoration-none text-muted">Clear</a></div>
            </div>
            <p class="form-hint mt-1">Select the modules this plan includes. Your selection is saved and used by the plan.</p>
            <div class="perm-grid mb-2" id="perms">
                @foreach ($moduleOptions as $module)
                    @php
                        $checked = in_array($module['key'], $selectedModules, true);
                    @endphp
                    <label>
                        <input class="form-check-input m-0" type="checkbox" name="modules[]" value="{{ $module['key'] }}" @checked($checked)>
                        <i class="bi bi-{{ $module['icon'] }}"></i>{{ $module['label'] }}
                    </label>
                @endforeach
            </div>

            <div class="hr-soft"></div>

            <div class="row g-3 toggle-lg">
                <div class="col-md-3">
                    <input type="hidden" name="is_trial" value="0">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="isTrial" name="is_trial" value="1" @checked(old('is_trial', $plan->is_trial || $plan->billing_model === 'trial'))>
                        <label class="form-check-label" for="isTrial" style="color:var(--sc-cyan)"><i class="bi bi-magic me-1"></i>Mark as "Trial Plan"?</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <input type="hidden" name="is_best_plan" value="0">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="isBest" name="is_best_plan" value="1" @checked(old('is_best_plan', $plan->is_best_plan))>
                        <label class="form-check-label" for="isBest"><i class="bi bi-award-fill me-1" style="color:#2f7a52"></i>Mark as "Best Plan"?</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <input type="hidden" name="is_popular" value="0">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="isPopular" name="is_popular" value="1" @checked(old('is_popular', $plan->is_popular))>
                        <label class="form-check-label" for="isPopular" style="color:#1f7a52"><i class="bi bi-star-fill me-1"></i>Mark as "Most Popular"?</label>
                    </div>
                </div>
                <div class="col-md-3">
                    <input type="hidden" name="is_public" value="0">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="isPublic" name="is_public" value="1" @checked(old('is_public', $plan->is_public ?? true))>
                        <label class="form-check-label" for="isPublic"><i class="bi bi-globe2 me-1" style="color:var(--sc-slate)"></i>Visible to schools (Public)</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route($routes['index']) }}" class="btn btn-light">Cancel</a>
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check2-circle me-1"></i>{{ $isEdit ? 'Update Plan' : 'Save Plan' }}</button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
const $ = (selector) => document.querySelector(selector);
const $$ = (selector) => [...document.querySelectorAll(selector)];

const models = {
    flat: { label: 'Flat', icon: 'box-seam', pays: 'One price, whatever the roll.', limit: '<span class="t-red">Admission is blocked.</span> Unless you switch on <i>Allow overage</i> below, in which case extras are billed next renewal.' },
    per_student: { label: 'Per student', icon: 'mortarboard-fill', pays: 'Unit rate x active students, recalculated every cycle. No standing fee.', limit: '<span class="t-green">Never blocked</span> - the bill simply grows. Set Max Students only as an abuse ceiling.' },
    tiered: { label: 'Tiered + seat packs', icon: 'layers-fill', pays: 'Base price for a bucket of seats. To grow, the school buys <b>seat-pack add-ons</b>.', limit: '<span class="t-red">Admission is blocked</span> - that is the prompt to buy a pack. Offer a <i>Seats</i> add-on below, or the school has no way to grow.' },
    hybrid: { label: 'Hybrid', icon: 'diagram-2-fill', pays: 'Base price covers N students, then a unit rate for each one above.', limit: '<span class="t-green">Never blocked</span> - students above the included bucket are billed at the unit rate.' }
};

let model = $('#billingModel').value || 'flat';
$('#modelSeg').innerHTML = Object.entries(models).map(([key, meta]) => `
    <button type="button" data-m="${key}" class="${key === model ? 'active' : ''}">
        <i class="bi bi-${meta.icon}"></i>${meta.label}
    </button>
`).join('');
$('#modelRows').innerHTML = Object.entries(models).map(([key, meta]) => `
    <tr data-m="${key}" class="${key === model ? 'on' : ''}">
        <td><b>${meta.label.split(' ')[0]}</b></td>
        <td>${meta.pays}</td>
        <td>${meta.limit}</td>
    </tr>
`).join('');

function applyModel() {
    $('#billingModel').value = model;
    $$('#modelSeg button').forEach((button) => button.classList.toggle('active', button.dataset.m === model));
    $$('#modelRows tr').forEach((row) => row.classList.toggle('on', row.dataset.m === model));

    $$('[data-for]').forEach((element) => {
        const show = element.dataset.for.split(' ').includes(model);
        element.classList.toggle('d-none', !show);
        element.querySelectorAll('input, select, textarea').forEach((input) => {
            if (input.type === 'hidden') return;
            input.disabled = !show;
            if (show && input.dataset.required === '1') {
                input.required = true;
            } else if (!show && input.dataset.required === '1') {
                input.required = false;
            }
        });
    });

    const maxInput = $('#maxStudents');
    const maxRequired = model === 'flat' || model === 'tiered';
    maxInput.required = maxRequired;
    maxInput.disabled = false;
    $('#maxReq').classList.toggle('d-none', !maxRequired);
    $('#maxHelp').classList.toggle('d-none', maxRequired);
    $('#maxLbl').textContent = model === 'per_student'
        ? 'Max Students (abuse ceiling)'
        : (model === 'tiered' ? 'Seats in base bucket' : (model === 'hybrid' ? 'Max Students (abuse ceiling)' : 'Max Students'));
    $('#maxStudents').placeholder = (model === 'flat' || model === 'tiered') ? 'e.g., 200' : 'e.g., 5000';

    $('#pmLbl').textContent = model === 'per_student'
        ? 'Rate per student / month (PKR)'
        : (model === 'hybrid' ? 'Base monthly price (PKR)' : 'Monthly Price (PKR)');
    $('#pyLbl').textContent = model === 'per_student'
        ? 'Rate per student / year (PKR)'
        : (model === 'hybrid' ? 'Base yearly price (PKR)' : 'Yearly Price (PKR)');

    const included = $('#includedStudents');
    included.required = model === 'hybrid';
    included.dataset.required = '1';

    const um = $('#um');
    const uy = $('#uy');
    um.required = model === 'hybrid';
    uy.required = model === 'hybrid';
    um.dataset.required = '1';
    uy.dataset.required = '1';

    applyTrial();
}

function applyTrial() {
    const trial = $('#isTrial').checked;
    const trialDays = $('#trialDays');
    trialDays.disabled = !trial;
    trialDays.required = trial;
    if (!trial && !trialDays.value) {
        trialDays.value = 14;
    }

    const overage = $('#overage');
    if (trial) {
        overage.checked = false;
    }
    overage.disabled = trial || model !== 'flat';

    ['#pm', '#py'].forEach((selector) => {
        const input = $(selector);
        if (trial) {
            input.value = 0;
            input.readOnly = true;
        } else {
            input.readOnly = false;
        }
    });

    const um = $('#um');
    const uy = $('#uy');
    const hybridRatesActive = model === 'hybrid' && !trial;
    um.required = hybridRatesActive;
    uy.required = hybridRatesActive;
    um.readOnly = trial && model === 'hybrid';
    uy.readOnly = trial && model === 'hybrid';
    if (trial && model === 'hybrid') {
        um.value = 0;
        uy.value = 0;
    }
}

$('#modelSeg').addEventListener('click', (event) => {
    const button = event.target.closest('button[data-m]');
    if (!button) return;
    model = button.dataset.m;
    applyModel();
});

$('#isTrial').addEventListener('change', applyTrial);
$('#storage').addEventListener('input', (event) => {
    const mb = Number(event.target.value || 0);
    const gb = mb / 1024;
    $('#gbHint').textContent = `${mb} MB = ${Number.isInteger(gb) ? gb.toFixed(0) : gb.toFixed(2)} GB`;
});

$$('[data-addon-card] input[type="checkbox"]').forEach((checkbox) => {
    checkbox.addEventListener('change', () => {
        checkbox.closest('[data-addon-card]').classList.toggle('on', checkbox.checked);
    });
});

const setAllModules = (checked) => $$('input[name="modules[]"]').forEach((input) => { input.checked = checked; });
$('#permAll').addEventListener('click', (event) => { event.preventDefault(); setAllModules(true); });
$('#permNone').addEventListener('click', (event) => { event.preventDefault(); setAllModules(false); });

$('#storage').dispatchEvent(new Event('input'));
applyModel();
</script>
@endpush
