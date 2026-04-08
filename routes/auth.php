<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use LorneQuinn\Auth\Livewire\Auth\ConfirmPassword;
use LorneQuinn\Auth\Livewire\Auth\ForgotPassword;
use LorneQuinn\Auth\Livewire\Auth\Login;
use LorneQuinn\Auth\Livewire\Auth\Register;
use LorneQuinn\Auth\Livewire\Auth\ResetPassword;
use LorneQuinn\Auth\Livewire\Auth\TwoFactorChallenge;
use LorneQuinn\Auth\Livewire\Auth\VerifyEmail;
use LorneQuinn\Auth\Livewire\Dashboard;
use LorneQuinn\Auth\Livewire\Profile\Show as ProfileShow;

// Guest routes
Route::middleware(['web', 'guest'])->group(function () {
    Route::get('/login', Login::class)->name('login');

    if (Features::enabled(Features::registration())) {
        Route::get('/register', Register::class)->name('register');
    }

    if (Features::enabled(Features::resetPasswords())) {
        Route::get('/forgot-password', ForgotPassword::class)->name('password.request');
        Route::get('/reset-password/{token}', ResetPassword::class)->name('password.reset');
    }

    Route::get('/two-factor-challenge', TwoFactorChallenge::class)->name('two-factor.login');
});

// Auth routes (not necessarily verified)
Route::middleware(['web', 'auth'])->group(function () {
    if (Features::enabled(Features::emailVerification())) {
        Route::get('/email/verify', VerifyEmail::class)->name('verification.notice');
    }

    Route::get('/user/confirm-password', ConfirmPassword::class)->name('password.confirm');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

// Authenticated + verified routes
Route::middleware(config('lq-auth.middleware', ['web', 'auth', 'verified']))->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::get('/profile', ProfileShow::class)->name('profile.show');
});
