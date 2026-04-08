<?php

declare(strict_types=1);

namespace LorneQuinn\Auth;

use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;
use Livewire\Livewire;
use LorneQuinn\Auth\Actions\CreateNewUser;
use LorneQuinn\Auth\Actions\ResetUserPassword;
use LorneQuinn\Auth\Actions\UpdateUserPassword;
use LorneQuinn\Auth\Actions\UpdateUserProfileInformation;
use LorneQuinn\Auth\Livewire\Auth\ConfirmPassword;
use LorneQuinn\Auth\Livewire\Auth\ForgotPassword;
use LorneQuinn\Auth\Livewire\Auth\Login;
use LorneQuinn\Auth\Livewire\Auth\Register;
use LorneQuinn\Auth\Livewire\Auth\ResetPassword;
use LorneQuinn\Auth\Livewire\Auth\TwoFactorChallenge;
use LorneQuinn\Auth\Livewire\Auth\VerifyEmail;
use LorneQuinn\Auth\Livewire\Dashboard;
use LorneQuinn\Auth\Livewire\Profile\Show;
use LorneQuinn\Auth\Livewire\Profile\TwoFactorAuthentication;
use LorneQuinn\Auth\Livewire\Profile\UpdatePassword;
use LorneQuinn\Auth\Livewire\Profile\UpdateProfileInformation;

class AuthServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/lq-auth.php', 'lq-auth');

        // Must run before Fortify's boot() registers routes
        config(['fortify.views' => false]);

        $this->configureFortifyFeatures();
    }

    public function boot(): void
    {
        $this->configurePublishing();
        $this->configureViews();
        $this->configureLivewire();
        $this->configureFortify();
        $this->configureRoutes();
    }

    protected function configureLivewire(): void
    {
        Livewire::component('lq-auth.login', Login::class);
        Livewire::component('lq-auth.register', Register::class);
        Livewire::component('lq-auth.forgot-password', ForgotPassword::class);
        Livewire::component('lq-auth.reset-password', ResetPassword::class);
        Livewire::component('lq-auth.verify-email', VerifyEmail::class);
        Livewire::component('lq-auth.confirm-password', ConfirmPassword::class);
        Livewire::component('lq-auth.two-factor-challenge', TwoFactorChallenge::class);
        Livewire::component('lq-auth.dashboard', Dashboard::class);
        Livewire::component('lq-auth.profile.show', Show::class);
        Livewire::component('lq-auth.profile.update-profile-information', UpdateProfileInformation::class);
        Livewire::component('lq-auth.profile.update-password', UpdatePassword::class);
        Livewire::component('lq-auth.profile.two-factor-authentication', TwoFactorAuthentication::class);
    }

    protected function configurePublishing(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/lq-auth.php' => config_path('lq-auth.php'),
            ], 'lq-auth-config');

            $this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/lq-auth'),
            ], 'lq-auth-views');
        }
    }

    protected function configureViews(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'lq-auth');
    }

    protected function configureFortify(): void
    {
        config(['fortify.home' => config('lq-auth.home', '/dashboard')]);

        Fortify::createUsersUsing(
            config('lq-auth.actions.create_user') ?? CreateNewUser::class
        );
        Fortify::updateUserProfileInformationUsing(
            config('lq-auth.actions.update_profile') ?? UpdateUserProfileInformation::class
        );
        Fortify::updateUserPasswordsUsing(
            config('lq-auth.actions.update_password') ?? UpdateUserPassword::class
        );
        Fortify::resetUserPasswordsUsing(
            config('lq-auth.actions.reset_password') ?? ResetUserPassword::class
        );
    }

    protected function configureRoutes(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/auth.php');
    }

    protected function configureFortifyFeatures(): void
    {
        $features = [];
        $config = config('lq-auth.features', []);

        if ($config['registration'] ?? true) {
            $features[] = Features::registration();
        }
        if ($config['reset-passwords'] ?? true) {
            $features[] = Features::resetPasswords();
        }
        if ($config['email-verification'] ?? true) {
            $features[] = Features::emailVerification();
        }
        if ($config['update-profile-information'] ?? true) {
            $features[] = Features::updateProfileInformation();
        }
        if ($config['update-passwords'] ?? true) {
            $features[] = Features::updatePasswords();
        }
        if ($config['two-factor-authentication'] ?? true) {
            $features[] = Features::twoFactorAuthentication(['confirmPassword' => true]);
        }

        config(['fortify.features' => $features]);
    }
}
