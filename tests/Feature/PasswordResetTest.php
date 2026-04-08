<?php

declare(strict_types=1);

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use LorneQuinn\Auth\Tests\User;

it('renders the forgot password page', function () {
    $this->get('/forgot-password')->assertOk();
});

it('sends a password reset link', function () {
    Notification::fake();

    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => Hash::make('Password123!'),
    ]);

    $this->post('/forgot-password', ['email' => 'test@example.com']);

    Notification::assertSentTo($user, ResetPassword::class);
});

it('renders the reset password page', function () {
    $this->get('/reset-password/test-token')->assertOk();
});
