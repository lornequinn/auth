<?php

declare(strict_types=1);

namespace LorneQuinn\Auth\Livewire\Profile;

use Illuminate\View\View;
use Laravel\Fortify\Features;
use Livewire\Component;

class Show extends Component
{
    public function render(): View
    {
        return view('lq-auth::livewire.profile.show', [
            'canUpdateProfileInformation' => Features::canUpdateProfileInformation(),
            'canUpdatePassword' => Features::enabled(Features::updatePasswords()),
            'canManageTwoFactor' => Features::canManageTwoFactorAuthentication(),
        ])->layout(config('lq-auth.app_layout', 'lq-auth::layouts.app'));
    }
}
