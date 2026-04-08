<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Hash;
use LorneQuinn\Auth\Tests\User;

it('renders the confirm password page', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => Hash::make('Password123!'),
    ]);

    $this->actingAs($user)
        ->get('/user/confirm-password')
        ->assertOk();
});

it('confirms a valid password', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => Hash::make('Password123!'),
    ]);

    $this->actingAs($user)
        ->post('/user/confirm-password', ['password' => 'Password123!'])
        ->assertRedirect();
});

it('rejects an invalid password', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => Hash::make('Password123!'),
    ]);

    $this->actingAs($user)
        ->post('/user/confirm-password', ['password' => 'wrong-password'])
        ->assertSessionHasErrors();
});
