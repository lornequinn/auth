<?php

declare(strict_types=1);

it('renders the registration page', function () {
    $this->get('/register')->assertOk();
});

it('creates a new user', function () {
    $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ])->assertRedirect('/dashboard');

    $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
});

it('requires a name', function () {
    $this->post('/register', [
        'email' => 'test@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ])->assertSessionHasErrors('name');
});

it('requires a valid email', function () {
    $this->post('/register', [
        'name' => 'Test User',
        'email' => 'not-an-email',
        'password' => 'Password123!',
        'password_confirmation' => 'Password123!',
    ])->assertSessionHasErrors('email');
});

it('requires password confirmation', function () {
    $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'Password123!',
        'password_confirmation' => 'DifferentPassword!',
    ])->assertSessionHasErrors('password');
});
