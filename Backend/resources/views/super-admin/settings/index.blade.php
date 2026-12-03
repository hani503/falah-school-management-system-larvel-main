@extends('layouts.super-admin')

@section('title', 'Settings')

@section('content')
    @include('super-admin.partials.page-head', [
        'heading' => 'Settings',
        'badge' => 'Platform',
        'icon' => 'gear-wide-connected',
        'subtitle' => 'Configure platform-wide preferences and defaults.',
    ])

    <div class="row g-3">
        <div class="col-xl-8">
            <section class="sc-card card-body">
                <h2 class="card-title mb-3">General Settings</h2>
                <form>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Platform Name</label>
                            <input type="text" class="form-control" value="Multi School Enterprise">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Support Email</label>
                            <input type="email" class="form-control" value="support@multischool.io">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Default Currency</label>
                            <select class="form-select">
                                <option>INR — Indian Rupee (₹)</option>
                                <option>USD — US Dollar ($)</option>
                                <option>GBP — British Pound (£)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Default Language</label>
                            <select class="form-select">
                                <option>English</option>
                                <option>Arabic</option>
                                <option>Hindi</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Platform Tagline</label>
                            <input type="text" class="form-control" value="Everything you need to run every school, in one place.">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-4">Save Settings</button>
                </form>
            </section>
        </div>

        <div class="col-xl-4">
            <section class="sc-card card-body">
                <h2 class="card-title mb-3">Platform Controls</h2>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <div><div class="fw-semibold">New Registrations</div><div class="stat-label">Allow schools to sign up.</div></div>
                    <input class="form-check-input" type="checkbox" checked>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <div><div class="fw-semibold">Auto Approve</div><div class="stat-label">Approve new schools automatically.</div></div>
                    <input class="form-check-input" type="checkbox">
                </div>
                <div class="d-flex justify-content-between align-items-center py-2">
                    <div><div class="fw-semibold">Maintenance Mode</div><div class="stat-label">Temporarily disable the platform.</div></div>
                    <input class="form-check-input" type="checkbox">
                </div>
            </section>

            <section class="sc-card card-body mt-3">
                <h2 class="card-title mb-3">Danger Zone</h2>
                <p class="text-muted small mb-3">Clearing the cache removes temporary data across all schools.</p>
                <button class="btn btn-outline-danger w-100">Clear Platform Cache</button>
            </section>
        </div>
    </div>
@endsection
