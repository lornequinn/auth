<?php

declare(strict_types=1);

namespace LorneQuinn\Auth\Livewire\Auth;

use Illuminate\View\View;
use Livewire\Component;

class ConfirmPassword extends Component
{
    public function render(): View
    {
        return view('lq-auth::livewire.auth.confirm-password')
            ->layout(config('lq-auth.guest_layout', 'lq-auth::layouts.guest'));
    }
}
