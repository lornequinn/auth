<?php

declare(strict_types=1);

namespace LorneQuinn\Auth\Tests;

use Illuminate\Foundation\Auth\User as BaseUser;
use Illuminate\Notifications\Notifiable;

class User extends BaseUser
{
    use Notifiable;

    protected $table = 'users';
}
