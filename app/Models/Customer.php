<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    //
    public $timestamps = true;
    protected $fillable = [
        'nom', 'email', 'telephone', 'id_user'
    ];
}
