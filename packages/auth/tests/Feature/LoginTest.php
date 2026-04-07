<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Hash;
use LorneQuinn\Auth\Tests\User;

it('renders the login page', function () {
    $this->get('/login')->assertOk();
});

it('authenticates a user', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => Hash::make('Password123!'),
    ]);

    $this->post('/login', [
        'email' => 'test@example.com',
        'password' => 'Password123!',
    ])->assertRedirect('/dashboard');

    $this->assertAuthenticatedAs($user);
});

it('rejects invalid credentials', function () {
    User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => Hash::make('Password123!'),
    ]);

    $this->post('/login', [
        'email' => 'test@example.com',
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

it('logs out an authenticated user', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => Hash::make('Password123!'),
    ]);

    $this->actingAs($user)
        ->post('/logout')
        ->assertRedirect('/');

    $this->assertGuest();
});

it('redirects guests from dashboard to login', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});
