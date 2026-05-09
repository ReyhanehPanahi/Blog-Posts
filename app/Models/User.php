<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authentication;

class User extends Authentication
{
    use HasApiTokens;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];
}
