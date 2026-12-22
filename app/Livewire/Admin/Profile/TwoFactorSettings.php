<?php

namespace App\Livewire\Admin\Profile;

use App\Services\TwoFactorService;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Locked;
use Livewire\Component;

class TwoFactorSettings extends Component
{
    public string $stage = 'idle';   // idle | setup | confirmed

    #[Locked]
    public string $secret = '';

    public string $confirmCode = '';

    #[Locked]
    public array $recoveryCodes = [];

    public string $currentPassword = '';

    #[Locked]
    public bool $passwordVerified = false;

    public function mount(): void
    {
        $tfa = app(TwoFactorService::class);
        $user = auth()->user();
        $this->stage = ($user && $tfa->isEnabled($user)) ? 'confirmed' : 'idle';
    }

    public function beginSetup(TwoFactorService $tfa): void
    {
        $user = auth()->user();
        abort_unless($user !== null, 403);

        if ($tfa->isEnabled($user)) {
            $this->stage = 'confirmed';
            $this->addError('currentPassword', '2FA sudah aktif untuk akun Anda.');

            return;
        }

        $this->validate(['currentPassword' => ['required', 'string']]);

        if (! Hash::check($this->currentPassword, $user->password)) {
            $this->addError('currentPassword', 'Password salah.');

            return;
        }

        $this->passwordVerified = true;
        $this->currentPassword = '';
        $this->secret = $tfa->generateSecret();
        $this->recoveryCodes = $tfa->generateRecoveryCodes();
        $this->stage = 'setup';
    }

    public function confirm(TwoFactorService $tfa): void
    {
        $user = auth()->user();
        abort_unless($user !== null, 403);

        if ($tfa->isEnabled($user)) {
            $this->stage = 'confirmed';
            $this->addError('confirmCode', '2FA sudah aktif untuk akun Anda.');

            return;
        }

        if (! $this->secret) {
            $this->addError('confirmCode', 'Sesi setup 2FA tidak valid. Silakan mulai ulang.');

            return;
        }

        if (! $this->passwordVerified) {
            $this->validate(['currentPassword' => ['required', 'string']]);
            if (! Hash::check($this->currentPassword, $user->password)) {
                $this->addError('currentPassword', 'Password salah.');

                return;
            }
            $this->passwordVerified = true;
        }

        $this->validate([
            'confirmCode' => ['required', 'string', 'regex:/^\d{6}$/'],
        ]);

        if (! $tfa->verify($this->secret, $this->confirmCode, 1, $user)) {
            $this->addError('confirmCode', 'Kode tidak cocok. Coba lagi.');

            return;
        }

        $tfa->enable($user, $this->secret, $this->recoveryCodes);
        $this->stage = 'confirmed';
        $this->currentPassword = '';
        $this->passwordVerified = false;
        activity()->log('auth.2fa.enabled', $user, 'Two-factor enabled');
        session()->flash('success', '2FA aktif. Simpan recovery codes Anda di tempat aman.');
    }

    public function disable(TwoFactorService $tfa): void
    {
        $user = auth()->user();
        abort_unless($user !== null, 403);

        if ($tfa->isEnforcedFor($user)) {
            $this->addError('currentPassword', '2FA diwajibkan untuk role Anda dan tidak dapat dinonaktifkan.');

            return;
        }

        $this->validate(['currentPassword' => ['required', 'string']]);

        if (! Hash::check($this->currentPassword, $user->password)) {
            $this->addError('currentPassword', 'Password salah.');

            return;
        }

        $tfa->disable($user);
        $this->stage = 'idle';
        $this->reset(['secret', 'confirmCode', 'recoveryCodes', 'currentPassword', 'passwordVerified']);
        activity()->log('auth.2fa.disabled', $user, 'Two-factor disabled');
        session()->flash('success', '2FA dinonaktifkan.');
    }

    public function getOtpauthUriProperty(): string
    {
        if (! $this->secret || ! auth()->user()) {
            return '';
        }

        return app(TwoFactorService::class)->otpauthUri(auth()->user(), $this->secret);
    }

    public function render()
    {
        return view('livewire.admin.profile.two-factor-settings');
    }
}
