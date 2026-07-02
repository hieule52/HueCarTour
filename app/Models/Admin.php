<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $guard = 'admin';

    protected $fillable = ['name', 'email', 'password', 'avatar', 'is_super'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'is_super' => 'boolean',
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}
