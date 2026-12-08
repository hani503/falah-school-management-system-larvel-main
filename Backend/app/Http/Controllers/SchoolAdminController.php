<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SchoolAdminController extends Controller
{
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check() && School::query()->where('admin_user_id', Auth::id())->exists()) {
            return redirect()->route('school-manager.dashboard');
        }

        return view('auth.school-admin-login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials = [
            'email' => Str::lower(trim($validated['email'])),
            'password' => $validated['password'],
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'These credentials do not match our records.',
            ]);
        }

        if (! School::query()->where('admin_user_id', Auth::id())->exists()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'These credentials do not match our records.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('school-manager.dashboard'));
    }

    public function dashboard(): View
    {
        $school = School::query()
            ->with('plan')
            ->where('admin_user_id', Auth::id())
            ->latest('id')
            ->firstOrFail();

        return view('school-manager.dashboard', [
            'school' => $school,
            'isPreview' => false,
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('school-admin.login');
    }

    public function showForgotPasswordForm(): View
    {
        return view('auth.school-admin-forgot-password');
    }

    public function sendPasswordResetLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);
        $email = Str::lower(trim($validated['email']));

        if (School::query()->where('admin_email', $email)->whereNotNull('admin_user_id')->exists()) {
            $status = Password::sendResetLink(['email' => $email]);
            if ($status !== Password::RESET_LINK_SENT) {
                return back()->withErrors(['email' => __($status)])->onlyInput('email');
            }
        }

        return back()->with('status', 'If the email belongs to a school admin, a password setup link has been sent.');
    }

    public function showResetPasswordForm(Request $request, string $token): View
    {
        return view('auth.school-admin-reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        $email = Str::lower(trim($validated['email']));

        if (! School::query()->where('admin_email', $email)->whereNotNull('admin_user_id')->exists()) {
            return back()->withErrors(['email' => 'This password reset link is invalid or has expired.']);
        }

        $status = Password::reset(
            [...$validated, 'email' => $email],
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withErrors(['email' => __($status)]);
        }

        return redirect()->route('school-admin.login')->with('status', 'Your password has been set. You can now sign in.');
    }
}
