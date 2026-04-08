<?php

declare(strict_types=1);

namespace LorneQuinn\Auth\Livewire\Profile;

use Illuminate\Database\Eloquent\Model;
use Illuminate\View\View;
use Laravel\Fortify\Contracts\UpdatesUserProfileInformation;
use Livewire\Component;

class UpdateProfileInformation extends Component
{
    public string $name = '';

    public string $email = '';

    public function mount(): void
    {
        $user = auth()->user();
        assert($user instanceof Model);
        $this->name = $user->getAttribute('name');
        $this->email = $user->getAttribute('email');
    }

    public function updateProfileInformation(UpdatesUserProfileInformation $updater): void
    {
        $user = auth()->user();
        assert($user !== null);
        $updater->update($user, [
            'name' => $this->name,
            'email' => $this->email,
        ]);

        $this->dispatch('saved');
    }

    public function render(): View
    {
        return view('lq-auth::livewire.profile.update-profile-information');
    }
}
