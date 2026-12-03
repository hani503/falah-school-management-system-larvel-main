@extends('layouts.super-admin')

@section('title', 'My Profile')

@section('content')
    @include('super-admin.partials.page-head', [
        'heading' => 'My Profile',
        'badge' => 'Account',
        'icon' => 'person-circle',
        'subtitle' => 'Manage your super admin account details and security.',
    ])

    <div class="row g-3">
        <div class="col-xl-4">
            <section class="sc-card card-body text-center h-100">
                <span class="avatar-initial mx-auto mb-3" style="width:84px;height:84px;font-size:1.5rem;background:var(--sc-red)">SA</span>
                <h2 class="card-title mb-1">Super Admin</h2>
                <div class="stat-label mb-3">Platform Owner</div>
                <div class="text-muted small mb-3">superadmin@multischool.io</div>
                <button class="btn btn-outline-secondary w-100">Upload Photo</button>
            </section>
        </div>

        <div class="col-xl-8">
            <section class="sc-card card-body">
                <h2 class="card-title mb-3">Account Details</h2>
                <form>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" value="Super Admin">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" value="superadmin@multischool.io">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" value="+1 603-555-0199">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Time Zone</label>
                            <select class="form-select">
                                <option>UTC +05:30 — Asia/Kolkata</option>
                                <option>UTC +00:00 — UTC</option>
                                <option>UTC -08:00 — America/Los_Angeles</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Bio</label>
                            <textarea class="form-control" rows="3">Overseeing all schools, billing, and platform operations.</textarea>
                        </div>
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">Save Profile</button>
                        <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                    </div>
                </form>
            </section>

            <section class="sc-card card-body mt-3">
                <h2 class="card-title mb-3">Security</h2>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <div><div class="fw-semibold">Two-Factor Authentication</div><div class="stat-label">Add an extra layer of security to your account.</div></div>
                    <input class="form-check-input" type="checkbox" checked>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2">
                    <div><div class="fw-semibold">Login Alerts</div><div class="stat-label">Get notified on new sign-ins.</div></div>
                    <input class="form-check-input" type="checkbox" checked>
                </div>
                <button class="btn btn-outline-secondary mt-3">Change Password</button>
            </section>
        </div>
    </div>
@endsection
