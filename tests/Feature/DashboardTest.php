<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Hash;
use LorneQuinn\Auth\Tests\User;

it('renders the dashboard for authenticated users', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => Hash::make('Password123!'),
        'email_verified_at' => now(),
    ]);

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertOk();
});

it('redirects guests to login', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});
