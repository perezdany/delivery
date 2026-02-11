<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    //

    public $timestamps = true;
    protected $fillable = [
        'login', 
        'password',
        'email', 
        'nom_prenoms', 
        'active', 
        'remember_token',
    ];

    
    protected $hidden = [
        'password',
        'remember_token',
    ];
}
