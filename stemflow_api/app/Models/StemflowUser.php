<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens; 

class StemflowUser extends Model
{
  use HasApiTokens, HasFactory;

    protected $table = 'stemflow_users';

    protected $fillable = [
        'username',
        'email',
        'password',
        'otp_code'
    ];

    protected $hidden = [
        'password',
        'otp_code',
    ];
}
