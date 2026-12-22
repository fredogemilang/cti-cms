<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index()
    {
        abort_unless(auth()->user()?->hasPermission('users.view'), 403);

        $users = User::with('roles')
            ->latest()
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        abort_unless(auth()->user()?->hasPermission('users.create'), 403);

        $roles = Role::when(! auth()->user()?->isSuperAdmin(), fn ($q) => $q->where('is_super_admin', false))->get();

        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        abort_unless(auth()->user()?->hasPermission('users.create'), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'username' => ['nullable', 'string', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
            'bio' => ['nullable', 'string'],
            'avatar' => ['nullable', 'image', 'max:2048'], // 2MB Max
            'roles' => ['nullable', 'exists:roles,id'], // Changed to single role selection from template
            'is_active' => ['boolean'],
        ]);

        if (! empty($validated['roles'])) {
            if (! auth()->user()?->isSuperAdmin() && ! auth()->user()?->hasPermission('roles.assign-permissions')) {
                abort(403, 'Missing permission to assign user roles.');
            }

            $selectedRole = Role::findOrFail($validated['roles']);
            if ($selectedRole->is_super_admin && ! auth()->user()?->isSuperAdmin()) {
                abort(403, 'Only Super Admins can assign a Super Admin role.');
            }
        }

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'username' => $validated['username'] ?? null,
            'password' => Hash::make($validated['password']),
            'bio' => $validated['bio'] ?? null,
            'avatar' => $avatarPath,
            'is_active' => $request->has('is_active'),
        ]);

        if (! empty($validated['roles'])) {
            $user->roles()->sync([$validated['roles']]);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        abort_unless(auth()->user()?->hasPermission('users.view'), 403);

        $user->load('roles');

        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        abort_unless(auth()->user()?->hasPermission('users.edit'), 403);

        $user->load('roles');
        if ($user->isSuperAdmin() && ! auth()->user()?->isSuperAdmin()) {
            abort(403, 'Only Super Admins can edit a Super Admin account.');
        }

        $roles = Role::when(! auth()->user()?->isSuperAdmin(), fn ($q) => $q->where('is_super_admin', false))->get();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        abort_unless(auth()->user()?->hasPermission('users.edit'), 403);

        $user->load('roles');
        if ($user->isSuperAdmin() && ! auth()->user()?->isSuperAdmin()) {
            abort(403, 'Only Super Admins can modify a Super Admin account.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'roles' => ['array'],
            'roles.*' => ['exists:roles,id'],
        ]);

        if (isset($validated['roles']) && ! auth()->user()?->isSuperAdmin()) {
            $currentRoleIds = array_map('intval', $user->roles->pluck('id')->all());
            $incomingRoleIds = array_map('intval', $validated['roles']);
            sort($currentRoleIds);
            sort($incomingRoleIds);

            if ($currentRoleIds !== $incomingRoleIds && ! auth()->user()?->hasPermission('roles.assign-permissions')) {
                abort(403, 'Missing permission to modify user roles.');
            }

            $hasSuperAdminRole = Role::whereIn('id', $validated['roles'])
                ->where('is_super_admin', true)
                ->exists();
            if ($hasSuperAdminRole) {
                abort(403, 'Only Super Admins can assign a Super Admin role.');
            }
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if (! empty($validated['password'])) {
            $user->update([
                'password' => Hash::make($validated['password']),
                'password_changed_at' => now(),
            ]);
        }

        if (isset($validated['roles'])) {
            $user->roles()->sync($validated['roles']);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(Request $request, User $user)
    {
        abort_unless(auth()->user()?->hasPermission('users.delete'), 403);

        $user->load('roles');
        if ($user->isSuperAdmin() && ! auth()->user()?->isSuperAdmin()) {
            abort(403, 'Only Super Admins can delete a Super Admin account.');
        }

        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'You cannot delete your own account.');
        }

        // Check if user owns content in CMS
        if ($user->hasAuthoredContent()) {
            $reassignToId = $request->input('reassign_to_user_id');

            if (! $reassignToId) {
                return redirect()
                    ->route('admin.users.index')
                    ->with('error', 'Cannot delete user because they own published content. Please reassign content to another user first.');
            }

            $targetUser = User::where('id', $reassignToId)
                ->where('id', '!=', $user->id)
                ->where('is_active', true)
                ->first();

            if (! $targetUser) {
                return redirect()
                    ->route('admin.users.index')
                    ->with('error', 'Invalid target user selected for content reassignment.');
            }

            $user->reassignContentTo($targetUser);
        }

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }
}
