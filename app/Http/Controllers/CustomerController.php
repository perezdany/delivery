<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Customer;

use DB;

class CustomerController extends Controller
{
    //
    public function TryDelete(Request $request)
    {
        $v = DB::table('deliveries')->where('id_customer', $request->id)->count();

        //SI LA LIVRAISON EST VALIDEE ON PEUT LA SUPPRIMER
        if($v == 0)
        {
            //ON PEUT SUPPRIMER
            Customer::destroy($request->id);
            return back()->with('success', 'Elément supprimé');

        }
        else
        {
            return back()->with('error', 'Vous ne pouvez pas supprimer cet utilisateur. 
            En effet, des livraisons lui sont associées');
        }
    }
}
