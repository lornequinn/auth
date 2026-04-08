<?php

declare(strict_types=1);

namespace LorneQuinn\Auth\Livewire\Auth;

use Illuminate\View\View;
use Livewire\Component;

class Login extends Component
{
    public function render(): View
    {
        return view('lq-auth::livewire.auth.login')
            ->layout(config('lq-auth.guest_layout', 'lq-auth::layouts.guest'));
    }
}
