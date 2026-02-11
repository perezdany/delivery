<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Controllers\DeliverController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UserController;

use App\Models\Admin;
use App\Models\Delivery;
use App\Models\Customer;

use DB;

class Calculator extends Controller
{
    //
    public function CountInProgressDeliv()
    {
        $count = DB::table('deliveries')->where('state', 0)->count();
        return $count;
    }

    public function DelivDayAmount()
    {
        $today = Date('Y-m-d');
        $somme = 0;
        $count = DB::table('deliveries')->where('date_deliv', $today)->get();
        foreach($count as $count)
        {
            $somme = $somme + $count->amount;
        }
        return $somme;
    }

    public function CountUser()
    {
         $count = DB::table('users')->count();
        return $count;
    }

    public function CountCustomer()
    {
         $count = DB::table('customers')->count();
        return $count;
    }

    public function AmountMyDeliInProgress()
    {
        $today = Date('Y-m-d');
        $somme = 0;
        $count = DB::table('deliveries')->where('date_deliv', $today)
        ->where('id_user', auth()->user()->id)->get();
        foreach($count as $count)
        {
            $somme = $somme + $count->amount;
        }
        return $somme;
    }
    
    public function CountMyDeliInProgress()
    {
        $count = DB::table('deliveries')->where('state', 0)
        ->where('id_user', auth()->user()->id)->count();
        return $count;
    }
}
