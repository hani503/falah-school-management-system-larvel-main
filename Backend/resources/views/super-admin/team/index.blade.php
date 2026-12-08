@extends('layouts.super-admin')

@section('title', 'Superadmin Team')

@section('content')
    <section class="sc-card">
        <div class="p-4 pb-3">
            <div class="page-head mb-3">
                <h1 class="page-title mb-0">
                    Superadmin Team
                    <span class="count">{{ $counts['all'] }} total</span>
                </h1>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-cyan btn-sm" data-bs-toggle="modal" data-bs-target="#guideModal">
                        <i class="bi bi-question-circle-fill me-1"></i>Quick Guide
                    </button>
                    <a href="{{ route('super-admin.team.create') }}" class="btn btn-accent btn-sm">
                        <i class="bi bi-plus-circle-fill me-1"></i>Add Team Member
                    </a>
                </div>
            </div>

            @if (session('status'))
                <div class="alert alert-success py-2 px-3 mb-3">{{ session('status') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger py-2 px-3 mb-3">{{ session('error') }}</div>
            @endif

            <div class="tabs-line mb-3">
                @foreach (['all' => 'All', 'root' => 'Root', 'group' => 'Group Admin'] as $key => $label)
                    <a href="{{ route('super-admin.team', array_merge(request()->except('page'), ['tab' => $key])) }}"
                       class="{{ ($filters['tab'] ?? 'all') === $key ? 'active' : '' }}">
                        {{ $label }}<small>{{ $counts[$key] ?? 0 }}</small>
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('super-admin.team') }}" class="search-row">
                <input type="hidden" name="tab" value="{{ $filters['tab'] ?? 'all' }}">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input class="form-control" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search name or email…">
                </div>
                <select class="form-select" name="sort" onchange="this.form.submit()">
                    <option value="new" @selected(($filters['sort'] ?? 'new') === 'new')>Newest first</option>
                    <option value="old" @selected(($filters['sort'] ?? '') === 'old')>Oldest first</option>
                    <option value="az" @selected(($filters['sort'] ?? '') === 'az')>Name A–Z</option>
                    <option value="za" @selected(($filters['sort'] ?? '') === 'za')>Name Z–A</option>
                </select>
                <button class="btn btn-primary px-4" type="submit">Search</button>
                @if (($filters['q'] ?? '') !== '')
                    <a href="{{ route('super-admin.team', ['tab' => $filters['tab'] ?? 'all', 'sort' => $filters['sort'] ?? 'new']) }}"
                       class="btn btn-light">Clear</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="table plan-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Schools</th>
                        <th>Created</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($members as $member)
                        @php
                            $isSelf = auth()->check() && auth()->id() === $member->id;
                            $isLastRoot = $member->isRootSuperAdmin() && ($counts['root'] ?? 0) <= 1;
                            $cannotDelete = $isSelf || $isLastRoot;
                            $schools = $member->assigned_schools ?? [];
                            $schoolCount = count($schools);
                        @endphp
                        <tr class="{{ str_ends_with(strtolower($member->email), '.invalid') ? 'flag' : '' }}">
                            <td class="pid">#{{ $member->id }}</td>
                            <td class="pname">
                                {{ $member->name }}
                                @if ($isSelf)
                                    <span class="pill pill-solid-cyan sm ms-1">You</span>
                                @endif
                            </td>
                            <td class="email">{{ $member->email }}</td>
                            <td>
                                @if ($member->isRootSuperAdmin())
                                    <span class="pill pill-solid-grey">Root</span>
                                @else
                                    <span class="pill pill-solid-gold">Group Admin</span>
                                @endif
                            </td>
                            <td class="muted-sm">
                                @if ($member->isRootSuperAdmin())
                                    Global Access
                                @else
                                    {{ $schoolCount }} {{ Str::plural('school', $schoolCount) }}
                                @endif
                            </td>
                            <td class="text-muted">
                                {{ $member->created_at ? $member->created_at->format('d M Y') : 'N/A' }}
                            </td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button class="btn-manage dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Manage
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end plan-menu">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('super-admin.team.edit', $member) }}">
                                                <i class="bi bi-pencil-square"></i>Edit Member
                                            </a>
                                        </li>
                                        <li>
                                            <form method="POST" action="{{ route('super-admin.team.password-reset', $member) }}">
                                                @csrf
                                                <button type="submit" class="dropdown-item">
                                                    <i class="bi bi-key-fill"></i>Send Password Reset
                                                </button>
                                            </form>
                                        </li>
                                        @if ($member->isGroupAdmin())
                                            <li>
                                                <button type="button"
                                                        class="dropdown-item"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#schoolsModal"
                                                        data-member-name="{{ $member->name }}"
                                                        data-schools='@json($schools)'>
                                                    <i class="bi bi-bank2"></i>Assigned Schools ({{ $schoolCount }})
                                                </button>
                                            </li>
                                        @endif
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            @if ($cannotDelete)
                                                <span class="dropdown-item danger disabled" title="{{ $isSelf ? 'Cannot delete your own account' : 'Cannot delete the last Root Superadmin' }}">
                                                    <i class="bi bi-trash3-fill"></i>Delete
                                                    <i class="bi bi-lock-fill ms-auto text-muted"></i>
                                                </span>
                                            @else
                                                <button type="button"
                                                        class="dropdown-item danger"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#delModal"
                                                        data-delete-url="{{ route('super-admin.team.destroy', $member) }}"
                                                        data-delete-name="{{ $member->name }}"
                                                        data-delete-email="{{ $member->email }}">
                                                    <i class="bi bi-trash3-fill"></i>Delete
                                                </button>
                                            @endif
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted small py-4">
                                <i class="bi bi-person-x fs-3 d-block mb-1"></i>
                                No team members match your search.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($members->total() > 0)
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-3 border-top">
                <small class="text-muted">
                    Showing {{ $members->firstItem() }}–{{ $members->lastItem() }} of {{ $members->total() }}
                </small>
                @if ($members->hasPages())
                    {{ $members->links() }}
                @endif
            </div>
        @endif
    </section>

    <div class="modal fade" id="guideModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content guide-card" style="border-radius:16px">
                <div class="modal-header">
                    <h5 class="modal-title">Permissions Guide</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="blk">
                        <h4><span class="dot-slate"></span>Root Superadmin</h4>
                        Full control over the entire ecosystem. Can manage billing, servers and all global settings.
                    </div>
                    <div class="blk">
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
            </div>
        </div>
    </div>

    <div class="modal fade" id="schoolsModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:16px">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><i class="bi bi-bank2 me-2" style="color:var(--sc-cyan)"></i>Assigned Schools</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body pt-0">
                    <p class="small text-muted mb-2" id="schoolsSubtitle"></p>
                    <ul class="list-group list-group-flush small" id="schoolsModalList"></ul>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="delModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" action="#" class="modal-content" id="delForm" style="border-radius:16px">
                @csrf
                @method('DELETE')
                <div class="modal-header border-0">
                    <h5 class="modal-title"><i class="bi bi-trash3-fill text-danger me-2"></i>Delete team member</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body pt-0 small" id="delText"></div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
const delModal = document.getElementById('delModal');
delModal?.addEventListener('show.bs.modal', (event) => {
    const trigger = event.relatedTarget;
    if (!trigger) return;
    document.getElementById('delForm').action = trigger.dataset.deleteUrl || '#';
    const name = trigger.dataset.deleteName || '';
    const email = trigger.dataset.deleteEmail || '';
    const delText = document.getElementById('delText');
    delText.textContent = '';
    delText.append('Remove ');
    const strong = document.createElement('b');
    strong.textContent = name;
    delText.append(strong, ` (${email}) from the superadmin team? They will lose access immediately.`);
});

const schoolsModal = document.getElementById('schoolsModal');
schoolsModal?.addEventListener('show.bs.modal', (event) => {
    const trigger = event.relatedTarget;
    if (!trigger) return;
    const memberName = trigger.dataset.memberName || '';
    const schools = JSON.parse(trigger.dataset.schools || '[]');
    document.getElementById('schoolsSubtitle').textContent = `${memberName} can access ${schools.length} assigned ${schools.length === 1 ? 'school' : 'schools'}:`;
    const list = document.getElementById('schoolsModalList');
    list.innerHTML = '';
    if (schools.length === 0) {
        const li = document.createElement('li');
        li.className = 'list-group-item text-muted';
        li.textContent = 'No schools assigned.';
        list.appendChild(li);
        return;
    }
    schools.forEach((school) => {
        const li = document.createElement('li');
        li.className = 'list-group-item px-0';
        li.textContent = school;
        list.appendChild(li);
    });
});
</script>
@endpush
