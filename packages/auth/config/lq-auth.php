<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Layouts
    |--------------------------------------------------------------------------
    |
    | The Blade layout views used for guest (login, register, etc.) and
    | authenticated (dashboard, profile) pages. Override these to use
    | your own layouts or the UI package layouts.
    |
    */

    'guest_layout' => 'lq-auth::layouts.guest',

    'app_layout' => 'lq-auth::layouts.app',

    /*
    |--------------------------------------------------------------------------
    | Features
    |--------------------------------------------------------------------------
    |
    | Toggle Fortify features on or off. These map directly to Fortify's
    | feature flags.
    |
    */

    'features' => [
        'registration' => true,
        'reset-passwords' => true,
        'email-verification' => true,
        'update-profile-information' => true,
        'update-passwords' => true,
        'two-factor-authentication' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Middleware
    |--------------------------------------------------------------------------
    |
    | Middleware applied to authenticated routes (dashboard, profile).
    |
    */

    'middleware' => ['web', 'auth', 'verified'],

    /*
    |--------------------------------------------------------------------------
    | Home
    |--------------------------------------------------------------------------
    |
    | Where to redirect after login.
    |
    */

    'home' => '/dashboard',

    /*
    |--------------------------------------------------------------------------
    | Actions
    |--------------------------------------------------------------------------
    |
    | Override Fortify action classes. Set to null to use package defaults.
    |
    */

    'actions' => [
        'create_user' => null,
        'update_profile' => null,
        'update_password' => null,
        'reset_password' => null,
    ],

];
