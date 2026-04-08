<?php

declare(strict_types=1);

namespace LorneQuinn\Auth\Livewire;

use Illuminate\View\View;
use Livewire\Component;

class Dashboard extends Component
{
    public function render(): View
    {
        return view('lq-auth::livewire.dashboard')
            ->layout(config('lq-auth.app_layout', 'lq-auth::layouts.app'));
    }
}
