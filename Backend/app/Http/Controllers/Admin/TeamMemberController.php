<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeamMemberController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $tab = (string) $request->query('tab', 'all');
        if (! in_array($tab, ['all', 'root', 'group'], true)) {
            $tab = 'all';
        }
        $sort = (string) $request->query('sort', 'new');

        $membersQuery = User::query()->superAdminTeam();

        if ($search !== '') {
            $needle = '%'.Str::lower($search).'%';
            $membersQuery->where(function ($query) use ($needle): void {
                $query->whereRaw('LOWER(name) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(email) LIKE ?', [$needle]);
            });
        }

        $membersQuery->when($tab === 'root', fn ($query) => $query->where('team_role', 'root'));
        $membersQuery->when($tab === 'group', fn ($query) => $query->where('team_role', 'group'));

        $membersQuery = match ($sort) {
            'old' => $membersQuery->orderBy('created_at')->orderBy('id'),
            'az' => $membersQuery->orderBy('name')->orderBy('id'),
            'za' => $membersQuery->orderByDesc('name')->orderByDesc('id'),
            default => $membersQuery->latest('created_at')->latest('id'),
        };

        $members = $membersQuery->paginate(10)->withQueryString();

        $counts = [
            'all' => User::query()->superAdminTeam()->count(),
            'root' => User::query()->where('team_role', 'root')->count(),
            'group' => User::query()->where('team_role', 'group')->count(),
        ];

        return view('super-admin.team.index', [
            'members' => $members,
            'counts' => $counts,
            'filters' => [
                'q' => $search,
                'tab' => $tab,
                'sort' => $sort,
            ],
        ]);
    }

    public function create(): View
    {
        return view('super-admin.team.create', [
            'member' => new User([
                'team_role' => 'root',
                'assigned_schools' => [],
            ]),
            'isEdit' => false,
            'availableSchools' => User::availableTeamSchools(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMember($request);

        $member = User::query()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'team_role' => $validated['role'],
            'assigned_schools' => $validated['assigned_schools'],
        ]);

        return redirect()
            ->route('super-admin.team')
            ->with('status', "Account created for {$member->name}.");
    }

    public function edit(User $team): View
    {
        $this->ensureTeamMember($team);

        return view('super-admin.team.create', [
            'member' => $team,
            'isEdit' => true,
            'availableSchools' => User::availableTeamSchools(),
        ]);
    }

    public function update(Request $request, User $team): RedirectResponse
    {
        $this->ensureTeamMember($team);

        $validated = $this->validateMember($request, $team);

        if ($team->isRootSuperAdmin() && $validated['role'] !== 'root' && $this->isLastRootAdmin()) {
            return back()
                ->withInput()
                ->withErrors(['role' => 'At least one Root Superadmin must remain in the team.']);
        }

        $attributes = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'team_role' => $validated['role'],
            'assigned_schools' => $validated['assigned_schools'],
        ];

        if (! empty($validated['password'])) {
            $attributes['password'] = $validated['password'];
        }

        $team->update($attributes);

        return redirect()
            ->route('super-admin.team')
            ->with('status', "Account updated for {$team->name}.");
    }

    public function destroy(Request $request, User $team): RedirectResponse
    {
        $this->ensureTeamMember($team);

        if ($request->user()?->is($team)) {
            return redirect()
                ->route('super-admin.team')
                ->with('error', 'You cannot delete your own account.');
        }

        if ($team->isRootSuperAdmin() && $this->isLastRootAdmin()) {
            return redirect()
                ->route('super-admin.team')
                ->with('error', 'Cannot delete the last Root Superadmin.');
        }

        $name = $team->name;
        $team->delete();

        return redirect()
            ->route('super-admin.team')
            ->with('status', "Team member {$name} deleted.");
    }

    public function sendPasswordReset(User $team): RedirectResponse
    {
        $this->ensureTeamMember($team);

        if (Route::has('password.reset')) {
            Password::broker()->sendResetLink(['email' => $team->email]);
        } else {
            Password::broker()->createToken($team);
        }

        return redirect()
            ->route('super-admin.team')
            ->with('status', "Password reset link prepared for {$team->email}.");
    }

    /**
     * @return array{name: string, email: string, password: ?string, role: string, assigned_schools: list<string>}
     */
    private function validateMember(Request $request, ?User $member = null): array
    {
        $role = (string) $request->input('role', 'root');

        $passwordRules = [
            $member === null ? 'required' : 'nullable',
            'string',
            'min:8',
            'regex:/[A-Z]/',
            'regex:/\d/',
        ];

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($member?->id)],
            'password' => $passwordRules,
            'role' => ['required', Rule::in(User::TEAM_ROLES)],
            'assigned_schools' => [
                Rule::requiredIf($role === 'group'),
                'nullable',
                'array',
                $role === 'group' ? 'min:1' : 'min:0',
            ],
            'assigned_schools.*' => ['string', Rule::in(User::availableTeamSchools())],
        ], [
            'password.regex' => 'Password must include at least one uppercase letter and one number.',
            'assigned_schools.required' => 'Select at least one school for a Group Admin.',
            'assigned_schools.min' => 'Select at least one school for a Group Admin.',
        ]);

        return [
            'name' => trim($validated['name']),
            'email' => Str::lower(trim($validated['email'])),
            'password' => $validated['password'] ?? null,
            'role' => $validated['role'],
            'assigned_schools' => $validated['role'] === 'group'
                ? array_values(array_unique($validated['assigned_schools'] ?? []))
                : [],
        ];
    }

    private function ensureTeamMember(User $user): void
    {
        if (! in_array($user->team_role, User::TEAM_ROLES, true)) {
            abort(404);
        }
    }

    private function isLastRootAdmin(): bool
    {
        return User::query()->where('team_role', 'root')->count() <= 1;
    }
}
