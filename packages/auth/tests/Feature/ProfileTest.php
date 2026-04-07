<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use LorneQuinn\Auth\Livewire\Profile\UpdatePassword;
use LorneQuinn\Auth\Livewire\Profile\UpdateProfileInformation;
use LorneQuinn\Auth\Tests\User;

it('renders the profile page', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => Hash::make('Password123!'),
        'email_verified_at' => now(),
    ]);

    $this->actingAs($user)
        ->get('/profile')
        ->assertOk();
});

it('can update profile information', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => Hash::make('Password123!'),
        'email_verified_at' => now(),
    ]);

    Livewire::actingAs($user)
        ->test(UpdateProfileInformation::class)
        ->set('name', 'Updated Name')
        ->set('email', 'updated@example.com')
        ->call('updateProfileInformation')
        ->assertDispatched('saved');

    expect($user->fresh()->name)->toBe('Updated Name')
        ->and($user->fresh()->email)->toBe('updated@example.com');
});

it('can update password', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => Hash::make('Password123!'),
        'email_verified_at' => now(),
    ]);

    Livewire::actingAs($user)
        ->test(UpdatePassword::class)
        ->set('current_password', 'Password123!')
        ->set('password', 'NewPassword456!')
        ->set('password_confirmation', 'NewPassword456!')
        ->call('updatePassword')
        ->assertDispatched('saved');

    expect(Hash::check('NewPassword456!', $user->fresh()->password))->toBeTrue();
});
