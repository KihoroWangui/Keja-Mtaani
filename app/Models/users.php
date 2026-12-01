<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;


class user extends Authenticatable
{
    use Notifiable, HasFactory;
}
protected $fillable=['email'];
protected $hidden=['password'];
