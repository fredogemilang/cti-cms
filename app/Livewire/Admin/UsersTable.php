<?php

namespace App\Livewire\Admin;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * @property-read array<string, int> $statusCounts
 */
class UsersTable extends Component
{
    use WithPagination;

    public $search = '';

    public $roleFilter = '';

    public $statusFilter = '';

    public $perPage = 10;

    // Sorting
    public $sortField = 'created_at';

    public $sortDirection = 'desc';

    public $selectedUsers = [];

    public $selectAll = false;

    // Bulk change role
    public $bulkRoleId = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'roleFilter' => ['except' => ''],
        'statusFilter' => ['except' => ''],
        'perPage' => ['except' => 10],
        'sortField' => ['except' => 'created_at'],
        'sortDirection' => ['except' => 'desc'],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingRoleFilter()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingPerPage()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if (! in_array($field, ['name', 'email', 'created_at', 'last_login_at', 'is_active'], true)) {
            return;
        }

        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            // Default to desc for date fields
            $this->sortDirection = in_array($field, ['created_at', 'last_login_at']) ? 'desc' : 'asc';
        }
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selectedUsers = $this->users->pluck('id')->map(fn ($id) => (string) $id)->toArray();
        } else {
            $this->selectedUsers = [];
        }
    }

    public function getUsersProperty()
    {
        $sortField = in_array($this->sortField, ['name', 'email', 'created_at', 'last_login_at', 'is_active'], true)
            ? $this->sortField
            : 'created_at';
        $sortDirection = strtolower((string) $this->sortDirection) === 'asc' ? 'asc' : 'desc';

        return User::query()
            ->with('roles')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('email', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->roleFilter, function ($query) {
                $query->whereHas('roles', function ($q) {
                    $q->where('roles.id', $this->roleFilter);
                });
            })
            ->when($this->statusFilter, function ($query) {
                if ($this->statusFilter === 'active') {
                    $query->where('is_active', true);
                } elseif ($this->statusFilter === 'inactive') {
                    $query->where('is_active', false);
                }
            })
            ->orderBy($sortField, $sortDirection)
            ->paginate($this->perPage);
    }

    public function getStatusCountsProperty(): array
    {
        $baseQuery = User::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('email', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->roleFilter, function ($query) {
                $query->whereHas('roles', function ($q) {
                    $q->where('roles.id', $this->roleFilter);
                });
            });

        return [
            'all' => (clone $baseQuery)->count(),
            'active' => (clone $baseQuery)->where('is_active', true)->count(),
            'inactive' => (clone $baseQuery)->where('is_active', false)->count(),
        ];
    }

    public function getRolesProperty()
    {
        return Role::when(! auth()->user()?->isSuperAdmin(), fn ($q) => $q->where('is_super_admin', false))
            ->orderBy('name')
            ->get();
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->roleFilter = '';
        $this->statusFilter = '';
        $this->resetPage();
    }

    // Delete & Reassignment modal state
    public $userToDeleteId = null;

    public $userToDeleteName = '';

    public $userToDeleteContent = [];

    public $reassignToUserId = null;

    public $showDeleteModal = false;

    public function clearSelection()
    {
        $this->selectedUsers = [];
        $this->selectAll = false;
    }

    public function getAvailableReassignUsersProperty()
    {
        return User::where('is_active', true)
            ->when($this->userToDeleteId, fn ($q) => $q->where('id', '!=', $this->userToDeleteId))
            ->orderBy('name')
            ->get();
    }

    public function confirmDeleteUser($userId)
    {
        abort_unless(auth()->user()?->hasPermission('users.delete'), 403);

        $user = User::with('roles')->find($userId);

        if (! $user || $user->id === auth()->id()) {
            return;
        }

        if ($user->isSuperAdmin() && ! auth()->user()?->isSuperAdmin()) {
            abort(403, 'Only Super Admins can delete a Super Admin account.');
        }

        $this->userToDeleteId = $user->id;
        $this->userToDeleteName = $user->name;
        $this->userToDeleteContent = $user->authoredContentCounts();
        $this->reassignToUserId = auth()->id();
        $this->showDeleteModal = true;
    }

    public function cancelDeleteUser()
    {
        $this->userToDeleteId = null;
        $this->userToDeleteName = '';
        $this->userToDeleteContent = [];
        $this->reassignToUserId = null;
        $this->showDeleteModal = false;
    }

    public function deleteUserConfirmed()
    {
        abort_unless(auth()->user()?->hasPermission('users.delete'), 403);

        if (! $this->userToDeleteId) {
            return;
        }

        $user = User::with('roles')->find($this->userToDeleteId);

        if (! $user || $user->id === auth()->id()) {
            $this->cancelDeleteUser();

            return;
        }

        if ($user->isSuperAdmin() && ! auth()->user()?->isSuperAdmin()) {
            $this->cancelDeleteUser();
            abort(403, 'Only Super Admins can delete a Super Admin account.');
        }

        $totalContent = array_sum($this->userToDeleteContent);

        if ($totalContent > 0) {
            if (! $this->reassignToUserId) {
                session()->flash('error', 'Please select a user to attribute content to.');

                return;
            }

            $targetUser = User::where('id', $this->reassignToUserId)
                ->where('id', '!=', $user->id)
                ->where('is_active', true)
                ->first();

            if (! $targetUser) {
                session()->flash('error', 'Invalid target user selected for content reassignment.');

                return;
            }

            $user->reassignContentTo($targetUser);
        }

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->delete();

        $this->selectedUsers = array_diff($this->selectedUsers, [(string) $user->id]);
        $this->cancelDeleteUser();

        session()->flash('success', "User '{$user->name}' deleted successfully".($totalContent > 0 ? ' and all content was reassigned.' : '.'));
    }

    public function deleteSelected()
    {
        abort_unless(auth()->user()?->hasPermission('users.delete'), 403);

        $users = User::with('roles')
            ->whereIn('id', $this->selectedUsers)
            ->where('id', '!=', auth()->id())
            ->get();

        if (! auth()->user()?->isSuperAdmin() && $users->contains(fn (User $u) => $u->isSuperAdmin())) {
            abort(403, 'Only Super Admins can delete a Super Admin account.');
        }

        $deletedCount = 0;
        $skippedCount = 0;

        foreach ($users as $user) {
            if ($user->hasAuthoredContent()) {
                $skippedCount++;

                continue;
            }

            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            $user->delete();
            $deletedCount++;
        }

        $this->clearSelection();

        if ($skippedCount > 0) {
            session()->flash('error', "{$skippedCount} user(s) could not be deleted because they own published content. Please delete them individually to reassign content.");
        }

        if ($deletedCount > 0) {
            session()->flash('success', "{$deletedCount} user(s) deleted successfully.");
        }
    }

    public function changeRoleSelected($roleId)
    {
        abort_unless(auth()->user()?->hasPermission('users.edit'), 403);

        if (empty($roleId)) {
            return;
        }

        $role = Role::find($roleId);
        if (! $role) {
            return;
        }

        if ($role->is_super_admin && ! auth()->user()?->isSuperAdmin()) {
            abort(403, 'Only Super Admins can assign a Super Admin role.');
        }

        $users = User::with('roles')
            ->whereIn('id', $this->selectedUsers)
            ->where('id', '!=', auth()->id())
            ->get();

        if (! auth()->user()?->isSuperAdmin() && $users->contains(fn (User $u) => $u->isSuperAdmin())) {
            abort(403, 'Only Super Admins can modify a Super Admin account.');
        }

        foreach ($users as $user) {
            $user->roles()->sync([$roleId]);
        }

        $this->clearSelection();
        $this->bulkRoleId = '';

        session()->flash('success', count($users).' user(s) role changed to "'.$role->name.'".');
    }

    public function activateSelected()
    {
        abort_unless(auth()->user()?->hasPermission('users.edit'), 403);

        $users = User::with('roles')
            ->whereIn('id', $this->selectedUsers)
            ->where('id', '!=', auth()->id())
            ->get();

        if (! auth()->user()?->isSuperAdmin() && $users->contains(fn (User $u) => $u->isSuperAdmin())) {
            abort(403, 'Only Super Admins can modify a Super Admin account.');
        }

        $count = 0;
        foreach ($users as $user) {
            $user->update(['is_active' => true]);
            $count++;
        }

        $this->clearSelection();

        session()->flash('success', $count.' user(s) activated successfully.');
    }

    public function deactivateSelected()
    {
        abort_unless(auth()->user()?->hasPermission('users.edit'), 403);

        $users = User::with('roles')
            ->whereIn('id', $this->selectedUsers)
            ->where('id', '!=', auth()->id())
            ->get();

        if (! auth()->user()?->isSuperAdmin() && $users->contains(fn (User $u) => $u->isSuperAdmin())) {
            abort(403, 'Only Super Admins can deactivate a Super Admin account.');
        }

        $count = 0;
        foreach ($users as $user) {
            $user->update(['is_active' => false]);
            $count++;
        }

        $this->clearSelection();

        session()->flash('success', $count.' user(s) deactivated successfully.');
    }

    public function render()
    {
        return view('livewire.admin.users-table', [
            'users' => $this->users,
            'roles' => $this->roles,
            'statusCounts' => $this->statusCounts,
        ]);
    }
}
