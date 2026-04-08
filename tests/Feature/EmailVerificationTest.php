<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Hash;
use LorneQuinn\Auth\Tests\User;

it('renders the email verification page', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => Hash::make('Password123!'),
    ]);

    $this->actingAs($user)
        ->get('/email/verify')
        ->assertOk();
});
