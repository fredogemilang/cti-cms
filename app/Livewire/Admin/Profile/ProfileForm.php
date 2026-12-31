<?php

namespace App\Livewire\Admin\Profile;

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProfileForm extends Component
{
    use WithFileUploads;

    public $name;

    public $username;

    public $email;

    public $bio;

    public $avatar;

    public $current_password = '';

    public $password;

    public $password_confirmation;

    public function mount()
    {
        $user = auth()->user();
        $this->name = $user->name;
        $this->username = $user->username;
        $this->email = $user->email;
        $this->bio = $user->bio;
    }

    public function updatePassword()
    {
        $user = auth()->user();
        abort_unless($user !== null, 403);

        $this->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check((string) $this->current_password, $user->password)) {
            $this->addError('current_password', 'Current password is incorrect.');

            return;
        }

        try {
            $user->password = $this->password;
            $user->password_changed_at = now();
            $user->setRememberToken(Str::random(60));
            $user->save();

            if (request()->hasSession()) {
                request()->session()->put(['password_hash_web' => $user->password]);
                AuthController::establishSingleSession(request(), $user);
            }

            try {
                DB::table('sessions')
                    ->where('user_id', $user->id)
                    ->when(session()->getId(), fn ($q, $sid) => $q->where('id', '!=', $sid))
                    ->delete();
            } catch (\Throwable) {
            }

            $this->current_password = '';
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

    public function updatedAvatar()
    {
        $this->validate([
            'avatar' => 'image|max:1024', // 1MB Max
        ]);

        try {
            $user = auth()->user();

            // Delete old avatar if exists
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Store new avatar
            $path = $this->avatar->store('avatars', 'public');

            $user->avatar = $path;
            $user->save();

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

    public function save(): void
    {
        $user = auth()->user();

        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'bio' => 'nullable|string|max:500',
        ]);

        try {
            $user->fill($validated);
            $user->save();

            $this->dispatch('notify', [
                'type' => 'success',
                'message' => 'Profile updated successfully',
            ]);
        } catch (\Exception $e) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Failed to update profile',
            ]);
        }
    }

    public function updated($propertyName)
    {
        if (! in_array($propertyName, ['name', 'username', 'email', 'bio'], true)) {
            return;
        }

        $this->validateOnly($propertyName, [
            'name' => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('users')->ignore(auth()->id())],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore(auth()->id())],
            'bio' => 'nullable|string|max:500',
        ]);

        try {
            $user = auth()->user();
            $user->$propertyName = $this->$propertyName;
            $user->save();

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

    public function render()
    {
        return view('livewire.admin.profile.profile-form');
    }
}
