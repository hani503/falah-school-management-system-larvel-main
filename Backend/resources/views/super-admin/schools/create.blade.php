@extends('layouts.super-admin')

@section('title', $isEdit ? 'Edit School' : 'Add New School')

@php
    $selectedPlanId = (string) old('subscription_plan_id', $school->subscription_plan_id ?? '');
    $selectedPeriod = old('billing_period', $school->billing_period ?? 'monthly');
    $selectedPayment = old('payment_status', $school->payment_status ?? 'paid');
    $selectedTemplate = old('onboarding_template', $school->onboarding_template ?? '');
    $selectedMethod = old('payment_method', $school->payment_method ?? 'Bank transfer');
    $selectedStatus = old('status', $school->status ?? 'active');
    $expiryValue = old('subscription_expires_at', $school->subscription_expires_at?->format('Y-m-d') ?? '');

    $planPayload = $plans->mapWithKeys(fn ($plan) => [
        (string) $plan->id => [
            'id' => $plan->id,
            'name' => $plan->name,
            'monthly' => (float) $plan->monthly_price,
            'yearly' => (float) $plan->yearly_price,
            'is_trial' => (bool) ($plan->is_trial || $plan->billing_model === 'trial'),
            'trial_days' => (int) ($plan->trial_days ?? 14),
            'per_student' => $plan->billing_model === 'per_student',
        ],
    ]);
@endphp

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title mb-1">{{ $isEdit ? 'Edit School' : 'Add New School' }}</h1>
            <p class="page-sub">
                {{ $isEdit ? 'Update school account, subscription plan, domain, and billing details' : 'Provision a new tenant — school, admin account & subscription in one step' }}
            </p>
        </div>
        <a href="{{ route('super-admin.schools') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back to Schools
        </a>
    </div>

    <div class="row g-3 align-items-start">
        <div class="col-lg-8">
            <form method="POST"
                  action="{{ $isEdit ? route('super-admin.schools.update', $school) : route('super-admin.schools.store') }}"
                  id="schoolForm"
                  class="plan-form school-form needs-validation d-flex flex-column gap-3"
                  novalidate>
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger mb-0">
                        <div class="fw-semibold mb-1">Please fix the following errors:</div>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <section class="sc-card">
                    <div class="step-head">
                        <span class="step-num">1</span>
                        <div>
                            <h3>School &amp; Admin Details</h3>
                            <small>The school's name and the person who will run it.</small>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="sName">School Name <span class="req">*</span></label>
                                <input class="form-control @error('name') is-invalid @enderror"
                                       id="sName"
                                       name="name"
                                       value="{{ old('name', $school->name) }}"
                                       placeholder="e.g. Sunrise International School"
                                       required>
                                <div class="invalid-feedback">@error('name'){{ $message }}@else Required. @enderror</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="aName">School Admin Name <span class="req">*</span></label>
                                <input class="form-control @error('admin_name') is-invalid @enderror"
                                       id="aName"
                                       name="admin_name"
                                       value="{{ old('admin_name', $school->admin_name) }}"
                                       placeholder="Full name of the principal / owner"
                                       required>
                                <div class="invalid-feedback">@error('admin_name'){{ $message }}@else Required. @enderror</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="aEmail">School Admin Email <span class="req">*</span></label>
                                <input type="email"
                                       class="form-control @error('admin_email') is-invalid @enderror"
                                       id="aEmail"
                                       name="admin_email"
                                       value="{{ old('admin_email', $school->admin_email) }}"
                                       placeholder="School admin login email"
                                       required>
                                <div class="invalid-feedback">@error('admin_email'){{ $message }}@else Enter a valid email. @enderror</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="aPhone">School / Admin Mobile Number</label>
                                <input type="tel"
                                       class="form-control @error('admin_phone') is-invalid @enderror"
                                       id="aPhone"
                                       name="admin_phone"
                                       value="{{ old('admin_phone', $school->admin_phone) }}"
                                       placeholder="e.g. +92 300 1234567"
                                       pattern="[0-9+\- \(\)]{7,20}">
                                <div class="invalid-feedback">@error('admin_phone'){{ $message }}@else Enter a valid number. @enderror</div>
                            </div>
                            @if ($isEdit)
                                <div class="col-md-6">
                                    <label class="form-label" for="schoolStatus">Status <span class="req">*</span></label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="schoolStatus" name="status" required>
                                        @foreach (\App\Models\School::STATUSES as $statusOption)
                                            <option value="{{ $statusOption }}" @selected($selectedStatus === $statusOption)>
                                                {{ ucfirst($statusOption) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">@error('status'){{ $message }}@else Select a status. @enderror</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="customDomain">Custom Domain <span class="opt">(optional)</span></label>
                                    <input class="form-control @error('custom_domain') is-invalid @enderror"
                                           id="customDomain"
                                           name="custom_domain"
                                           value="{{ old('custom_domain', $school->custom_domain) }}"
                                           placeholder="e.g. portal.sunrise.edu">
                                    <div class="invalid-feedback">@error('custom_domain'){{ $message }}@enderror</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </section>

                <section class="sc-card">
                    <div class="step-head">
                        <span class="step-num">2</span>
                        <div>
                            <h3>Subscription</h3>
                            <small>Pick the plan and the initial billing period.</small>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="plan">Subscription Plan <span class="req">*</span></label>
                                <select class="form-select @error('subscription_plan_id') is-invalid @enderror"
                                        id="plan"
                                        name="subscription_plan_id"
                                        required>
                                    <option value="">— Select a plan —</option>
                                    @foreach ($plans as $planOption)
                                        <option value="{{ $planOption->id }}" @selected($selectedPlanId === (string) $planOption->id)>
                                            {{ $planOption->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">@error('subscription_plan_id'){{ $message }}@else Please pick a plan. @enderror</div>
                                <div class="form-text" id="planHint"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Initial Subscription Period <span class="req">*</span></label>
                                <input type="hidden" name="billing_period" id="billingPeriod" value="{{ $selectedPeriod }}">
                                <div>
                                    <div class="period-seg" id="period">
                                        <button type="button" data-v="monthly" class="{{ $selectedPeriod === 'monthly' ? 'active' : '' }}">
                                            <i class="bi bi-calendar me-1"></i>Monthly
                                        </button>
                                        <button type="button" data-v="yearly" class="{{ $selectedPeriod === 'yearly' ? 'active' : '' }}">
                                            <i class="bi bi-calendar3 me-1"></i>Yearly
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="expiry">Custom Expiration Date <span class="opt">(optional)</span></label>
                                <input type="date"
                                       class="form-control @error('subscription_expires_at') is-invalid @enderror"
                                       id="expiry"
                                       name="subscription_expires_at"
                                       value="{{ $expiryValue }}">
                                <div class="form-text">Leave empty to auto-calculate from the Monthly/Yearly choice. Set a date to override.</div>
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <span class="expiry-preview" id="expiryPreview"></span>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="sc-card">
                    <div class="step-head">
                        <span class="step-num">3</span>
                        <div>
                            <h3>Onboarding <span class="fw-normal text-muted" style="font-size:.8125rem">(optional)</span></h3>
                            <small>Pre-seed the new school with a ready-made academic structure.</small>
                        </div>
                    </div>
                    <div class="p-4">
                        <label class="form-label" for="tpl">Onboarding Template</label>
                        <select class="form-select" id="tpl" name="onboarding_template">
                            <option value="">— None (admin sets up manually) —</option>
                            @foreach (\App\Models\School::ONBOARDING_TEMPLATES as $template)
                                <option value="{{ $template }}" @selected($selectedTemplate === $template)>{{ $template }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">Pre-seeds classes, subjects, grades and fee types; the school inherits the template's region. Leave as "None" to let the school admin run the onboarding wizard themselves.</div>
                    </div>
                </section>

                <section class="sc-card">
                    <div class="step-head">
                        <span class="step-num">4</span>
                        <div>
                            <h3>Billing</h3>
                            <small>Record what this school is charged and what has been paid. The school goes live either way.</small>
                        </div>
                    </div>
                    <div class="p-4">
                        <label class="form-label">Payment <span class="req">*</span></label>
                        <input type="hidden" name="payment_status" id="paymentStatus" value="{{ $selectedPayment }}">
                        <div class="pay-grid" id="pay">
                            @foreach (\App\Models\School::paymentOptions() as $option)
                                <button type="button"
                                        class="pay-opt {{ $selectedPayment === $option['key'] ? 'on' : '' }}"
                                        data-v="{{ $option['key'] }}">
                                    <b>{{ $option['label'] }}</b>
                                    <small>{{ $option['description'] }}</small>
                                </button>
                            @endforeach
                        </div>
                        <div class="row g-3 mt-1 {{ in_array($selectedPayment, ['paid', 'part'], true) ? '' : 'd-none' }}" id="payExtra">
                            <div class="col-md-6 {{ $selectedPayment === 'part' ? '' : 'd-none' }}" id="amtWrap">
                                <label class="form-label" for="amt">Amount received (PKR)</label>
                                <input type="number"
                                       min="0"
                                       step="0.01"
                                       class="form-control @error('amount_received') is-invalid @enderror"
                                       id="amt"
                                       name="amount_received"
                                       value="{{ old('amount_received', $school->amount_received) }}"
                                       placeholder="e.g. 2500.00">
                                <div class="invalid-feedback">@error('amount_received'){{ $message }}@else Enter the amount received. @enderror</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="method">Payment method</label>
                                <select class="form-select" id="method" name="payment_method">
                                    @foreach (\App\Models\School::PAYMENT_METHODS as $method)
                                        <option value="{{ $method }}" @selected($selectedMethod === $method)>{{ $method }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="sticky-bar">
                    <span><i class="bi bi-info-circle-fill me-1"></i>{{ $isEdit ? 'Changes take effect immediately for this school tenant.' : 'The admin account is created instantly with a generated password.' }}</span>
                    <button class="btn btn-primary px-4" type="submit">
                        <i class="bi bi-{{ $isEdit ? 'check2-circle' : 'plus-circle-fill' }} me-2"></i>{{ $isEdit ? 'Save Changes' : 'Create School' }}
                    </button>
                </div>
            </form>
        </div>

        <div class="col-lg-4">
            <div class="side-sticky">
                <aside class="sc-card side-card">
                    <h2><i class="bi bi-magic me-1"></i>What happens when you click create</h2>
                    <div class="side-item"><i class="bi bi-buildings-fill"></i><span><b>A new tenant is provisioned</b> — the school gets its own isolated space with a unique URL slug.</span></div>
                    <div class="side-item"><i class="bi bi-person-fill-gear"></i><span><b>The admin account is created</b> with a secure generated password. Copy the one-time setup link from the schools list and share it privately.</span></div>
                    <div class="side-item"><i class="bi bi-rocket-takeoff-fill"></i><span><b>The plan is activated</b> and the expiry date is set from the billing period you chose.</span></div>
                    <div class="side-item"><i class="bi bi-flower2"></i><span><b>Onboarding template (if chosen)</b> pre-fills classes, subjects, grades and fee types so the school starts ready-to-use.</span></div>
                    <div class="side-item"><i class="bi bi-file-earmark-text-fill"></i><span><b>An invoice is issued</b> (unless you choose "Don't bill now"), with any payment you received recorded against it.</span></div>
                </aside>
                <aside class="sc-card side-card">
                    <h2><i class="bi bi-lightbulb me-1"></i>After creation</h2>
                    <div class="side-item"><i class="bi bi-globe2"></i><span>Open the school's <b>Edit</b> page to attach a <b>custom domain</b>, pick a login design and set feature switches.</span></div>
                    <div class="side-item"><i class="bi bi-phone-fill"></i><span>Configure <b>mobile app branding</b> (logo &amp; colors) from the same Edit page.</span></div>
                </aside>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
const $ = (s) => document.querySelector(s);
const $$ = (s) => [...document.querySelectorAll(s)];

const plans = @json($planPayload);
const pkr = (n) => 'PKR ' + Number(n).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
let period = $('#billingPeriod').value || 'monthly';
let payment = $('#paymentStatus').value || 'paid';

function update() {
    const p = plans[$('#plan').value];
    $('#planHint').textContent = !p
        ? ''
        : (p.is_trial
            ? `Free trial · ${p.trial_days} days`
            : `${pkr(p.monthly)}${p.per_student ? '/student' : ''} per month · ${pkr(p.yearly)}${p.per_student ? '/student' : ''} per year`);

    let end;
    if ($('#expiry').value) {
        end = new Date($('#expiry').value + 'T00:00:00');
    } else {
        end = new Date();
        if (p && p.is_trial) {
            end.setDate(end.getDate() + (p.trial_days || 14));
        } else if (period === 'yearly') {
            end.setFullYear(end.getFullYear() + 1);
        } else {
            end.setMonth(end.getMonth() + 1);
        }
    }

    $('#expiryPreview').innerHTML = `<i class="bi bi-calendar-check me-1"></i>Expires on ${end.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' })}`;
}

function applyPayment(val) {
    payment = val;
    $('#paymentStatus').value = val;
    $$('.pay-opt').forEach((x) => x.classList.toggle('on', x.dataset.v === payment));
    $('#payExtra').classList.toggle('d-none', !['paid', 'part'].includes(payment));
    $('#amtWrap').classList.toggle('d-none', payment !== 'part');
    $('#amt').required = payment === 'part';
    $('#pay').style.outline = '';
}

$('#plan').addEventListener('change', update);
$('#expiry').addEventListener('input', update);
$('#period').addEventListener('click', (e) => {
    const b = e.target.closest('button');
    if (!b) return;
    period = b.dataset.v;
    $('#billingPeriod').value = period;
    $$('#period button').forEach((x) => x.classList.toggle('active', x === b));
    update();
});

$('#pay').addEventListener('click', (e) => {
    const b = e.target.closest('button');
    if (!b) return;
    applyPayment(b.dataset.v);
});

$('#schoolForm').addEventListener('submit', (e) => {
    const f = e.target;
    let ok = f.checkValidity();
    if (!payment) {
        ok = false;
        $('#pay').style.outline = '2px solid var(--sc-red)';
        $('#pay').style.outlineOffset = '4px';
    }
    if (!ok) {
        e.preventDefault();
        f.classList.add('was-validated');
        (f.querySelector(':invalid') || $('#pay')).scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});

@if (! $isEdit)
    $('#expiry').min = new Date().toISOString().slice(0, 10);
@endif
applyPayment(payment);
update();
</script>
@endpush
