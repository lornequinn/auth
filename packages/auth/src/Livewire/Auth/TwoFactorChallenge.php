<?php

declare(strict_types=1);

namespace LorneQuinn\Auth\Livewire\Auth;

use Illuminate\View\View;
use Livewire\Component;

class TwoFactorChallenge extends Component
{
    public bool $recovery = false;

    public function toggleRecovery(): void
    {
        $this->recovery = ! $this->recovery;
    }

    public function render(): View
    {
        return view('lq-auth::livewire.auth.two-factor-challenge')
            ->layout(config('lq-auth.guest_layout', 'lq-auth::layouts.guest'));
    }
}
