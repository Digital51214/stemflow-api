<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $table = 'stemflow_admins'; 

    protected $fillable = [
        'full_name', 'username', 'email', 'password', 'profile_pic',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];
}