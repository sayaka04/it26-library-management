<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as AuthenticatableUser;
use Illuminate\Notifications\Notifiable;

class User extends AuthenticatableUser implements Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'User_ID';
    protected $table = 'User';
    
    protected $fillable = [
        'User_ID',
        'User_Name',
        'Username',
        'Password',
        'Email',
        'Address',
        'Birthdate',
        'Gender',
        'Is_Admin'
    ];


}
