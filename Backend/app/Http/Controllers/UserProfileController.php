<?php

namespace App\Http\Controllers;

use App\Models\School;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $isSuperAdmin = $request->routeIs('super-admin.profile*');
        $user = $request->user();

        if (! $isSuperAdmin && $user->phone_number === null) {
            $user->phone_number = School::query()
                ->where('admin_user_id', $user->id)
                ->value('admin_phone');
        }

        return view('profile.edit', [
            'user' => $user,
            'isSuperAdmin' => $isSuperAdmin,
            'timezoneOptions' => $this->timezoneOptions(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $isSuperAdmin = $request->routeIs('super-admin.profile*');
        $email = $request->input('email');
        if (is_string($email)) {
            $request->merge(['email' => Str::lower(trim($email))]);
        }
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone_number' => ['nullable', 'string', 'regex:/^[0-9+\-\s()]{7,30}$/'],
            'timezone' => ['required', Rule::in($this->timezoneOptions())],
            'bio' => ['nullable', 'string', 'max:1000'],
        ]);

        $user->fill([
            'name' => trim($validated['name']),
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'] ?? null,
            'timezone' => $validated['timezone'],
            'bio' => isset($validated['bio']) ? trim($validated['bio']) : null,
        ])->save();

        if (! $isSuperAdmin) {
            School::query()
                ->where('admin_user_id', $user->id)
                ->update([
                    'admin_name' => $user->name,
                    'admin_email' => $user->email,
                    'admin_phone' => $user->phone_number,
                ]);
        }

        return redirect()
            ->route($isSuperAdmin ? 'super-admin.profile' : 'school-manager.profile')
            ->with('status', 'Your profile has been updated.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $isSuperAdmin = $request->routeIs('super-admin.profile*');
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'regex:/[A-Z]/', 'regex:/\d/', 'confirmed'],
        ], [
            'password.regex' => 'The new password must include at least one uppercase letter and one number.',
        ]);

        $request->user()->forceFill([
            'password' => Hash::make($validated['password']),
            'remember_token' => Str::random(60),
        ])->save();

        return redirect()
            ->route($isSuperAdmin ? 'super-admin.profile' : 'school-manager.profile')
            ->with('status', 'Your password has been changed.');
    }

    /**
     * @return list<string>
     */
    private function timezoneOptions(): array
    {
        return [
            'UTC',
            'Asia/Karachi',
            'Asia/Kolkata',
            'Asia/Dubai',
            'Europe/London',
            'America/New_York',
            'America/Los_Angeles',
        ];
    }
}
