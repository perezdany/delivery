<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    //
    public $timestamps = true;

    protected $fillable = [
        'id_user', 'id_customer', 'date_deliv', 'address_deliv', 
        'tel_destinataire', 'amount', 'state', 
    ];
}
