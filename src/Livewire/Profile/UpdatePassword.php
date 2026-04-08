<?php

declare(strict_types=1);

namespace LorneQuinn\Auth\Livewire\Profile;

use Illuminate\View\View;
use Laravel\Fortify\Contracts\UpdatesUserPasswords;
use Livewire\Component;

class UpdatePassword extends Component
{
    public string $current_password = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function updatePassword(UpdatesUserPasswords $updater): void
    {
        $user = auth()->user();
        assert($user !== null);
        $updater->update($user, [
            'current_password' => $this->current_password,
            'password' => $this->password,
            'password_confirmation' => $this->password_confirmation,
        ]);

        $this->reset(['current_password', 'password', 'password_confirmation']);
        $this->dispatch('saved');
    }

    public function render(): View
    {
        return view('lq-auth::livewire.profile.update-password');
    }
}
