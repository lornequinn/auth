<?php

declare(strict_types=1);

namespace LorneQuinn\Auth\Livewire\Auth;

use Illuminate\View\View;
use Livewire\Component;

class ResetPassword extends Component
{
    public string $token = '';

    public function mount(string $token): void
    {
        $this->token = $token;
    }

    public function render(): View
    {
        return view('lq-auth::livewire.auth.reset-password')
            ->layout(config('lq-auth.guest_layout', 'lq-auth::layouts.guest'));
    }
}
