@extends('layouts.app')

@section('title', 'Settings')
@section('page-title', 'Settings')

@section('content')
    <div class="row g-3">
      <div class="col-xl-8">
        <section class="sc-card card-body">
          <h2 class="card-title mb-3">School Profile</h2>
          <form>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">School Name</label>
                <input type="text" class="form-control" value="Falah School">
              </div>
              <div class="col-md-6">
                <label class="form-label">Email Address</label>
                <input type="email" class="form-control" value="admin@falahschool.edu">
              </div>
              <div class="col-md-6">
                <label class="form-label">Phone Number</label>
                <input type="tel" class="form-control" value="+1 603-555-0100">
              </div>
              <div class="col-md-6">
                <label class="form-label">Academic Year</label>
                <select class="form-select">
                  <option>2025 &ndash; 2026</option>
                  <option>2026 &ndash; 2027</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Address</label>
                <textarea class="form-control" rows="2">1962 Harrison Street, San Francisco, CA 94103</textarea>
              </div>
            </div>
            <div class="d-flex gap-2 mt-4">
              <button type="submit" class="btn btn-primary">Save Changes</button>
              <button type="reset" class="btn btn-outline-secondary">Cancel</button>
            </div>
          </form>
        </section>

        <section class="sc-card card-body mt-3">
          <h2 class="card-title mb-3">Notifications</h2>
          <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
            <div><div class="fw-semibold">Email Notifications</div><div class="stat-label">Receive updates about fees and attendance.</div></div>
            <input class="form-check-input" type="checkbox" checked>
          </div>
          <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
            <div><div class="fw-semibold">SMS Alerts</div><div class="stat-label">Send urgent alerts to parents via SMS.</div></div>
            <input class="form-check-input" type="checkbox" checked>
          </div>
          <div class="d-flex justify-content-between align-items-center py-2">
            <div><div class="fw-semibold">Weekly Digest</div><div class="stat-label">A weekly summary of school activity.</div></div>
            <input class="form-check-input" type="checkbox">
          </div>
        </section>
      </div>

      <div class="col-xl-4">
        <section class="sc-card card-body text-center">
          <span class="avatar-initial mx-auto mb-3" style="width:72px;height:72px;font-size:1.25rem;">AD</span>
          <h2 class="card-title mb-1">Admin User</h2>
          <div class="stat-label mb-3">Administrator</div>
          <button class="btn btn-outline-secondary w-100">Change Password</button>
        </section>

        <section class="sc-card card-body mt-3">
          <h2 class="card-title mb-3">Danger Zone</h2>
          <p class="text-muted small mb-3">Clearing the cache removes temporary data. This action cannot be undone.</p>
          <button class="btn btn-outline-danger w-100">Clear System Cache</button>
        </section>
      </div>
    </div>
@endsection
