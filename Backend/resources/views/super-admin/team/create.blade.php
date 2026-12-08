@extends('layouts.super-admin')

@section('title', $isEdit ? 'Edit Superadmin Team Member' : 'Add Superadmin Team Member')

@php
    $selectedRole = old('role', $member->team_role ?? 'root');
    $hasOldInput = session()->hasOldInput();
    $selectedSchools = collect($hasOldInput ? old('assigned_schools', []) : ($member->assigned_schools ?? []))->values()->all();
@endphp

@section('content')
    <div class="page-head">
        <h1 class="page-title mb-0">{{ $isEdit ? 'Edit Superadmin Team Member' : 'Add Superadmin Team Member' }}</h1>
        <a href="{{ route('super-admin.team') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back to team
        </a>
    </div>

    <div class="row g-3 align-items-start">
        <div class="col-lg-8">
            <form method="POST"
                  action="{{ $isEdit ? route('super-admin.team.update', $member) : route('super-admin.team.store') }}"
                  id="memberForm"
                  class="sc-card plan-form needs-validation"
                  novalidate>
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="form-card-head">
                    <i class="bi bi-{{ $isEdit ? 'person-gear' : 'person-plus-fill' }} me-2"></i>Account Details
                </div>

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

                    <div class="mb-3">
                        <label class="form-label" for="fullName">Full Name <span class="req">*</span></label>
                        <input class="form-control @error('name') is-invalid @enderror"
                               id="fullName"
                               name="name"
                               value="{{ old('name', $member->name) }}"
                               placeholder="Enter Full Name"
                               autocomplete="off"
                               required>
                        <div class="invalid-feedback">
                            @error('name'){{ $message }}@else Please enter the full name. @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="email">Email Address <span class="req">*</span></label>
                        <input type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               id="email"
                               name="email"
                               value="{{ old('email', $member->email) }}"
                               placeholder="Enter Email"
                               autocomplete="off"
                               required>
                        <div class="invalid-feedback">
                            @error('email'){{ $message }}@else Please enter a valid email address. @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="pw">
                            Password
                            @if (! $isEdit)
                                <span class="req">*</span>
                            @else
                                <small class="text-muted fw-normal">(leave blank to keep current password)</small>
                            @endif
                        </label>
                        <div class="input-group has-validation">
                            <input type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   id="pw"
                                   name="password"
                                   placeholder="{{ $isEdit ? 'Enter new password (optional)' : 'Enter Password' }}"
                                   autocomplete="new-password"
                                   @required(! $isEdit)>
                            <button class="btn btn-outline-secondary" type="button" id="showPw" aria-label="Show password">
                                <i class="bi bi-eye"></i>
                            </button>
                            <div class="invalid-feedback">
                                @error('password'){{ $message }}@else Password does not meet the rules below. @enderror
                            </div>
                        </div>
                        <div class="form-text">Min 8 characters, must include uppercase and numbers.</div>
                        <div class="rules" id="rules"></div>
                    </div>

                    <div class="hr-soft"></div>

                    <label class="form-label">Admin Type <span class="req">*</span></label>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="type-opt {{ $selectedRole === 'root' ? 'on' : '' }}" data-t="root">
                                <input class="form-check-input" type="radio" name="role" value="root" @checked($selectedRole === 'root')>
                                <span class="ic" style="background:var(--sc-slate)"><i class="bi bi-shield-fill-check"></i></span>
                                <span><b>Root Superadmin</b><small>Global Access</small></span>
                            </label>
                        </div>
                        <div class="col-md-6">
                            <label class="type-opt {{ $selectedRole === 'group' ? 'on' : '' }}" data-t="group">
                                <input class="form-check-input" type="radio" name="role" value="group" @checked($selectedRole === 'group')>
                                <span class="ic" style="background:var(--sc-gold);color:var(--sc-slate-dark)"><i class="bi bi-diagram-3-fill"></i></span>
                                <span><b>Group Admin</b><small>Scoped to selected branches</small></span>
                            </label>
                        </div>
                    </div>
                    @error('role')
                        <div class="text-danger small mb-2">{{ $message }}</div>
                    @enderror

                    <div id="schoolWrap" class="{{ $selectedRole === 'group' ? '' : 'd-none' }}">
                        <label class="form-label">
                            Assigned Schools <span class="req">*</span>
                            <small class="text-muted fw-normal" id="pickCount">{{ count($selectedSchools) }} selected</small>
                        </label>
                        <input type="text" class="form-control form-control-sm mb-2" id="schoolSearch" placeholder="Search schools…">
                        <div class="school-pick" id="schoolList">
                            @foreach ($availableSchools as $school)
                                <label>
                                    <input class="form-check-input m-0"
                                           type="checkbox"
                                           name="assigned_schools[]"
                                           value="{{ $school }}"
                                           @checked(in_array($school, $selectedSchools, true))>
                                    <span>{{ $school }}</span>
                                </label>
                            @endforeach
                        </div>
                        <div class="text-danger small mt-1 {{ $errors->has('assigned_schools') ? '' : 'd-none' }}" id="schoolErr">
                            {{ $errors->first('assigned_schools', 'Select at least one school for a Group Admin.') }}
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('super-admin.team') }}" class="btn btn-light">Cancel</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check2-circle me-1"></i>{{ $isEdit ? 'Update Account' : 'Create Account' }}
                    </button>
                </div>
            </form>
        </div>

        <div class="col-lg-4">
            <aside class="sc-card guide-card">
                <div class="card-head">
                    <h2 class="card-title mb-0" style="font-size:.9rem">Permissions Guide</h2>
                </div>
                <div class="p-3">
                    <div class="blk {{ $selectedRole === 'root' ? 'active' : '' }}" id="g-root">
                        <h4><span class="dot-slate"></span>Root Superadmin</h4>
                        Full control over the entire ecosystem. Can manage billing, servers and all global settings.
                    </div>
                    <div class="blk {{ $selectedRole === 'group' ? 'active' : '' }}" id="g-group">
                        <h4><span class="dot-gold"></span>Group Admin</h4>
                        For multi-branch owners, regional managers, franchise partners and support staff.
                        <ul>
                            <li>Access only to assigned schools.</li>
                            <li>Gets the Branch Overview dashboard comparing those schools.</li>
                            <li>Cannot create or delete schools.</li>
                            <li>Cannot access Platform Settings.</li>
                        </ul>
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection

@push('scripts')
<script>
const $ = (s) => document.querySelector(s);
const $$ = (s) => [...document.querySelectorAll(s)];
const isEdit = @json($isEdit);

const rules = [
    ['At least 8 characters', (v) => v.length >= 8],
    ['One uppercase letter', (v) => /[A-Z]/.test(v)],
    ['One number', (v) => /\d/.test(v)],
];

function checkPw() {
    const v = $('#pw').value;
    $('#rules').innerHTML = rules.map((r) => {
        const ok = r[1](v);
        return `<span class="rule ${ok ? 'ok' : ''}"><i class="bi bi-${ok ? 'check-circle-fill' : 'circle'}"></i>${r[0]}</span>`;
    }).join('');

    const mustValidate = !isEdit || v.length > 0;
    $('#pw').setCustomValidity(mustValidate && !rules.every((r) => r[1](v)) ? 'weak' : '');
}

$('#pw').addEventListener('input', checkPw);
checkPw();

$('#showPw').addEventListener('click', () => {
    const show = $('#pw').type === 'password';
    $('#pw').type = show ? 'text' : 'password';
    $('#showPw i').className = 'bi bi-' + (show ? 'eye-slash' : 'eye');
});

const selectedRole = () => $('[name="role"]:checked').value;

function updatePickedCount() {
    $('#pickCount').textContent = `${$$('input[name="assigned_schools[]"]:checked').length} selected`;
}

function applyType() {
    const t = selectedRole();
    $$('.type-opt').forEach((o) => o.classList.toggle('on', o.dataset.t === t));
    $('#g-root').classList.toggle('active', t === 'root');
    $('#g-group').classList.toggle('active', t === 'group');
    $('#schoolWrap').classList.toggle('d-none', t !== 'group');

    $$('input[name="assigned_schools[]"]').forEach((input) => {
        input.disabled = t !== 'group';
    });
}

$$('[name="role"]').forEach((r) => r.addEventListener('change', applyType));

$('#schoolList').addEventListener('change', () => {
    updatePickedCount();
    $('#schoolErr').classList.add('d-none');
});

$('#schoolSearch').addEventListener('input', (e) => {
    const q = e.target.value.toLowerCase();
    $$('#schoolList label').forEach((l) => l.classList.toggle('d-none', !l.textContent.toLowerCase().includes(q)));
});

$('#memberForm').addEventListener('submit', (e) => {
    const form = e.target;
    const picked = $$('input[name="assigned_schools[]"]:checked').length;
    const needSchools = selectedRole() === 'group' && picked === 0;
    $('#schoolErr').classList.toggle('d-none', !needSchools);

    if (!form.checkValidity() || needSchools) {
        e.preventDefault();
        form.classList.add('was-validated');
        (form.querySelector(':invalid') || $('#schoolErr')).scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});

updatePickedCount();
applyType();
</script>
@endpush
