<?php

use App\Http\Controllers\Admin\SchoolController;
use App\Http\Controllers\Admin\SubscriptionPlanController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\Admin\TemplateController;
use App\Http\Controllers\PublicSchoolController;
use App\Http\Controllers\SchoolAdminController;
use App\Http\Controllers\SuperAdmin\SchoolWebsiteController;
use App\Http\Controllers\SuperAdminAuthController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// use App\Http\Controllers\StudentController;

/*
|--------------------------------------------------------------------------
| Homepage
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/schools/{school:slug}', [PublicSchoolController::class, 'show'])
    ->name('schools.public');

/*
|--------------------------------------------------------------------------
| School Manager
|--------------------------------------------------------------------------
*/

Route::get('/school-admin/login', [SchoolAdminController::class, 'showLoginForm'])->name('school-admin.login');
Route::post('/school-admin/login', [SchoolAdminController::class, 'login'])
    ->middleware('throttle:6,1')
    ->name('school-admin.login.submit');
Route::get('/school-admin/forgot-password', [SchoolAdminController::class, 'showForgotPasswordForm'])
    ->name('school-admin.password.request');
Route::post('/school-admin/forgot-password', [SchoolAdminController::class, 'sendPasswordResetLink'])
    ->name('school-admin.password.email');
Route::get('/reset-password/{token}', [SchoolAdminController::class, 'showResetPasswordForm'])
    ->name('password.reset');
Route::post('/reset-password', [SchoolAdminController::class, 'resetPassword'])->name('password.update');

Route::middleware(['auth', 'school-admin'])->prefix('school-manager')->name('school-manager.')->group(function () {
    Route::get('/', [SchoolAdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/student', function () {
        return view('school-manager.students.index');
    })->name('students');

    // Route::get('/students', [StudentController::class, 'index'])
    //     ->name('students.index');

    Route::get('/teachers', function () {
        return view('school-manager.teachers.index');
    })->name('teachers');

    Route::get('/attendance', function () {
        return view('school-manager.attendance.index');
    })->name('attendance');

    Route::get('/courses', function () {
        return view('school-manager.courses.index');
    })->name('courses');

    Route::get('/exam', function () {
        return view('school-manager.exams.index');
    })->name('exam');

    Route::get('/payment', function () {
        return view('school-manager.payments.index');
    })->name('payment');

    Route::get('/settings', function () {
        return view('school-manager.settings.index');
    })->name('settings');

    Route::get('/profile', [UserProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [UserProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [UserProfileController::class, 'updatePassword'])->name('profile.password');
});

Route::post('/school-manager/logout', [SchoolAdminController::class, 'logout'])
    ->middleware('auth')
    ->name('school-manager.logout');

/*
|--------------------------------------------------------------------------
| School Staff
|--------------------------------------------------------------------------
*/

Route::prefix('school-staff')->name('school-staff.')->group(function () {
    Route::get('/', function () {
        return view('school-staff.dashboard');
    })->name('dashboard');

    Route::get('/attendance', function () {
        return view('school-staff.attendance.index');
    })->name('attendance');

    Route::get('/logout', function () {
        return redirect()->route('home');
    })->name('logout');
});

/*
|--------------------------------------------------------------------------
| Super Admin / Platform Console
|--------------------------------------------------------------------------
*/

Route::get('/super-admin/login', function () {
    return view('super-admin.auth.login');
})->name('super-admin.login');

Route::post('/super-admin/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();

        return redirect()->intended(route('super-admin.dashboard'));
    }

    return back()->withErrors(['email' => 'Wrong email or password. Check both and try again.'])->onlyInput('email');
})->name('super-admin.login.submit');

Route::get('/super-admin/login', [SuperAdminAuthController::class, 'showLoginForm'])->name('super-admin.login');
Route::post('/super-admin/login', [SuperAdminAuthController::class, 'login'])
    ->middleware('throttle:6,1')
    ->name('super-admin.login.submit');
Route::post('/super-admin/logout', [SuperAdminAuthController::class, 'logout'])
    ->middleware(['auth', 'super-admin'])
    ->name('super-admin.logout');

Route::middleware(['auth', 'super-admin'])->prefix('super-admin')->name('super-admin.')->group(function () {
    Route::get('/', function () {
        return view('super-admin.dashboard');
    })->name('dashboard');

    Route::get('/profile', [UserProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [UserProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [UserProfileController::class, 'updatePassword'])->name('profile.password');

    Route::resource('schools', SchoolController::class)
        ->except(['show'])
        ->names([
            'index' => 'schools',
            'create' => 'schools.create',
            'store' => 'schools.store',
            'edit' => 'schools.edit',
            'update' => 'schools.update',
            'destroy' => 'schools.destroy',
        ]);
    Route::post('/schools/{school}/security-reset', [SchoolController::class, 'securityReset'])
        ->name('schools.security-reset');
    Route::get('/schools/{school}/analytics', [SchoolController::class, 'analytics'])
        ->name('schools.analytics');
    Route::get('/schools/{school}/backups', [SchoolController::class, 'backups'])
        ->name('schools.backups');
    Route::get('/schools/{school}/dashboard', [SchoolController::class, 'dashboard'])
        ->name('schools.dashboard');

    Route::get('/schools/{school}/explorer', function (string $school) {
        return view('super-admin.schools.explorer');
    })->name('schools.explorer');

    Route::get('/schools/{school}/billing', function (string $school) {
        return view('super-admin.schools.billing');
    })->name('schools.billing');

    Route::get('/schools/{school}/billing/invoice/create', function (string $school) {
        return view('super-admin.schools.invoice-create');
    })->name('schools.billing.invoice.create');

    Route::resource('plans', SubscriptionPlanController::class)
        ->except(['show'])
        ->names([
            'index' => 'plans',
            'create' => 'plans.create',
            'store' => 'plans.store',
            'edit' => 'plans.edit',
            'update' => 'plans.update',
            'destroy' => 'plans.destroy',
        ]);

    Route::get('/plan-addons', function () {
        return view('super-admin.add-ons.index');
    })->name('addons');

    Route::resource('team', TeamMemberController::class)
        ->except(['show'])
        ->names([
            'index' => 'team',
            'create' => 'team.create',
            'store' => 'team.store',
            'edit' => 'team.edit',
            'update' => 'team.update',
            'destroy' => 'team.destroy',
        ]);
    Route::post('/team/{team}/password-reset', [TeamMemberController::class, 'sendPasswordReset'])
        ->name('team.password-reset');

    Route::get('/billing', function () {
        return view('super-admin.billing.index');
    })->name('billing');

    Route::get('/templates', [TemplateController::class, 'index'])->name('templates.index');
    Route::post('/templates', [TemplateController::class, 'store'])->name('templates.store');
    Route::put('/templates/{template}', [TemplateController::class, 'update'])->name('templates.update');
    Route::delete('/templates/{template}', [TemplateController::class, 'destroy'])->name('templates.destroy');

    Route::get('/reports', function () {
        return view('super-admin.reports.index');
    })->name('reports');

    Route::get('/settings', function () {
        return view('super-admin.settings.index');
    })->name('settings');

    Route::get('/comms-wallet', function () {
        return view('super-admin.comms-wallet.index');
    })->name('wallet');

    Route::get('/api-docs', function () {
        return view('super-admin.api-docs.index');
    })->name('api-docs');

    Route::get('/support-tickets', function () {
        return view('super-admin.support-tickets.index');
    })->name('tickets');

    Route::get('/tenant-comms', function () {
        return view('super-admin.tenant-comms.index');
    })->name('comms');

    Route::get('/server-health', function () {
        return view('super-admin.server-health.index');
    })->name('health');

    Route::get('/landing-page', [SchoolWebsiteController::class, 'templates'])->name('landing');
    Route::get('/landing-page/builder', [SchoolWebsiteController::class, 'builder'])->name('landing.builder');
    Route::get('/landing-page/preview', [SchoolWebsiteController::class, 'preview'])->name('landing.preview');
    Route::get('/landing-page/schools/{school}/config', [SchoolWebsiteController::class, 'config'])->name('landing.config');
    Route::post('/landing-page/schools/{school}/save', [SchoolWebsiteController::class, 'save'])->name('landing.save');

    Route::get('/blog', function () {
        return view('super-admin.blog.index');
    })->name('blog');
});

Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::resource('subscription-plans', SubscriptionPlanController::class)->only(['index', 'create', 'store']);
    });
