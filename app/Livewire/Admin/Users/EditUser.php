<?php

namespace App\Livewire\Admin\Users;

use App\Http\Controllers\Auth\AuthController;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditUser extends Component
{
    use WithFileUploads;

    #[Locked]
    public User $user;

    public $name;

    public $username;

    public $email;

    public $bio;

    public $avatar;

    public $password;

    public $password_confirmation;

    public $selectedRole;

    public function mount(User $user)
    {
        $this->user = $user->load('roles');
        $this->authorizeEditTarget();

        $this->name = $user->name;
        $this->username = $user->username;
        $this->email = $user->email;
        $this->bio = $user->bio;
        // Take the first role id as the selected one for radio button
        $this->selectedRole = $user->roles->first()?->id;
    }

    protected function authorizeEditTarget(): void
    {
        abort_unless(auth()->user()?->hasPermission('users.edit'), 403);

        $this->user->loadMissing('roles');
        if ($this->user->isSuperAdmin() && ! auth()->user()?->isSuperAdmin()) {
            abort(403, 'Only Super Admins can modify a Super Admin account.');
        }
    }

    protected function authorizeRoleAssignment(mixed $roleId): ?Role
    {
        if (empty($roleId)) {
            return null;
        }

        $role = Role::findOrFail($roleId);
        if ($role->is_super_admin && ! auth()->user()?->isSuperAdmin()) {
            abort(403, 'Only Super Admins can assign a Super Admin role.');
        }

        return $role;
    }

    public function save(): void
    {
        $this->authorizeEditTarget();

        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($this->user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($this->user->id)],
            'bio' => 'nullable|string|max:500',
        ]);

        $role = $this->authorizeRoleAssignment($this->selectedRole);

        try {
            $this->user->fill($validated);
            $this->user->save();

            if ($role) {
                $this->user->roles()->sync([$role->id]);
                $this->user->load('roles');
            }

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => 'User updated successfully',
            ]);
        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Failed to update user',
            ]);
        }
    }

    public function updated($propertyName)
    {
        $this->authorizeEditTarget();

        if ($propertyName === 'avatar') {
            return;
        }

        if ($propertyName === 'selectedRole') {
            $role = $this->authorizeRoleAssignment($this->selectedRole);
            if (! $role) {
                return;
            }

            $this->user->roles()->sync([$role->id]);
            $this->user->load('roles');
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => 'Role updated successfully',
            ]);

            return;
        }

        if (! in_array($propertyName, ['name', 'username', 'email', 'bio'], true)) {
            return;
        }

        $this->validateOnly($propertyName, [
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($this->user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($this->user->id)],
            'bio' => 'nullable|string|max:500',
        ]);

        try {
            $this->user->$propertyName = $this->$propertyName;
            $this->user->save();

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => ucfirst($propertyName).' updated successfully',
            ]);
        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Failed to update '.$propertyName,
            ]);
        }
    }

    public function updatedAvatar()
    {
        $this->authorizeEditTarget();

        $this->validate([
            'avatar' => 'image|max:1024', // 1MB Max
        ]);

        try {
            // Delete old avatar if exists
            if ($this->user->avatar) {
                Storage::disk('public')->delete($this->user->avatar);
            }

            // Store new avatar
            $path = $this->avatar->store('avatars', 'public');

            $this->user->avatar = $path;
            $this->user->save();

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => 'Profile picture updated successfully',
            ]);
        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Failed to update profile picture',
            ]);
        }
    }

    public function updatePassword()
    {
        $this->authorizeEditTarget();

        $this->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        try {
            $this->user->password = $this->password;
            $this->user->password_changed_at = now();
            $this->user->setRememberToken(Str::random(60));
            $this->user->save();

            if ($this->user->id !== auth()->id()) {
                DB::table('sessions')->where('user_id', $this->user->id)->delete();
                Cache::forget("auth:active_session:{$this->user->id}");
            } elseif (session()->getId()) {
                if (request()->hasSession()) {
                    AuthController::establishSingleSession(request(), $this->user);
                }
                DB::table('sessions')
                    ->where('user_id', $this->user->id)
                    ->where('id', '!=', session()->getId())
                    ->delete();
            }

            $this->password = '';
            $this->password_confirmation = '';

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => 'Password updated successfully',
            ]);
        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Failed to update password',
            ]);
        }
    }

    public function render()
    {
        return view('livewire.admin.users.edit-user', [
            'roles' => Role::when(! auth()->user()?->isSuperAdmin(), fn ($q) => $q->where('is_super_admin', false))->get(),
        ]);
    }
}
