@extends($isSuperAdmin ? 'layouts.super-admin' : 'layouts.app')

@php
    $profileRoute = $isSuperAdmin ? 'super-admin.profile' : 'school-manager.profile';
    $dashboardRoute = $isSuperAdmin ? 'super-admin.dashboard' : 'school-manager.dashboard';
    $initials = collect(preg_split('/\s+/', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_substr($part, 0, 1))
        ->implode('');
@endphp

@section('title', 'My Profile')
@section('page-title', 'My Profile')

@section('content')
    <div class="page-head mb-3">
        <div>
            <h1 class="page-title mb-1">My Profile</h1>
            <p class="page-sub mb-0">Manage your account details and password.</p>
        </div>
    </div>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="row g-3">
        <div class="col-xl-4">
            <section class="sc-card card-body text-center h-100">
                <span class="avatar-initial mx-auto mb-3" style="width:84px;height:84px;font-size:1.5rem;">
                    {{ mb_strtoupper($initials) }}
                </span>
                <h2 class="card-title mb-1">{{ $user->name }}</h2>
                <div class="stat-label mb-2">
                    {{ $isSuperAdmin ? ucfirst($user->team_role) . ' Super Admin' : 'School Administrator' }}
                </div>
                <div class="text-muted small mb-3">{{ $user->email }}</div>
                <a class="btn btn-outline-secondary w-100" href="{{ route($dashboardRoute) }}">Back to dashboard</a>
            </section>
        </div>

        <div class="col-xl-8">
            <section class="sc-card card-body">
                <h2 class="card-title mb-3">Account details</h2>
                <form method="POST" action="{{ route($profileRoute . '.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="name">Full name</label>
                            <input class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" maxlength="255" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="email">Email address</label>
                            <input class="form-control" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" maxlength="255" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="phone_number">Phone number</label>
                            <input class="form-control" id="phone_number" name="phone_number" type="tel" value="{{ old('phone_number', $user->phone_number) }}" maxlength="30">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="timezone">Time zone</label>
                            <select class="form-select" id="timezone" name="timezone" required>
                                @if (!in_array($user->timezone, $timezoneOptions, true))
                                    <option value="{{ $user->timezone }}" @selected(old('timezone', $user->timezone) === $user->timezone)>{{ $user->timezone }}</option>
                                @endif
                                @foreach ($timezoneOptions as $timezone)
                                    <option value="{{ $timezone }}" @selected(old('timezone', $user->timezone) === $timezone)>{{ $timezone }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="bio">Bio</label>
                            <textarea class="form-control" id="bio" name="bio" rows="3" maxlength="1000">{{ old('bio', $user->bio) }}</textarea>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">Save profile</button>
                        <a class="btn btn-outline-secondary" href="{{ route($profileRoute) }}">Cancel</a>
                    </div>
                </form>
            </section>

            <section class="sc-card card-body mt-3">
                <h2 class="card-title mb-2">Change password</h2>
                <p class="text-muted small mb-3">Use your current password to confirm this change. New passwords need at least 8 characters, one uppercase letter, and one number.</p>
                <form method="POST" action="{{ route($profileRoute . '.password') }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="current_password">Current password</label>
                            <input class="form-control" id="current_password" name="current_password" type="password" autocomplete="current-password" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password">New password</label>
                            <input class="form-control" id="password" name="password" type="password" autocomplete="new-password" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password_confirmation">Confirm new password</label>
                            <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-outline-primary mt-3">Change password</button>
                </form>
            </section>
        </div>
    </div>
@endsection
