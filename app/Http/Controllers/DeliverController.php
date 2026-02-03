<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Delivery;
use App\Models\Customer;

use DB;

class DeliverController extends Controller
{
    //
    public function AddLivraison(Request $request)
    {
        //dd($request->all());
        //SI C'EST UN NOUVEAU CLIENT
        if($request->test == 0)
        {
            $customer = Customer::create(
                [
                    'nom' => $request->nom, 'email' => $request->email, 'telephone' => $request->telephone,
                ]
            );

            $create = Delivery::create(
                [ 
                    'id_user' => auth()->user()->id, 'id_customer' => $customer->id,
                    'date_deliv' => $request->date_deliv, 'address_deliv' => $request->address_deliv, 
                    'tel_destinataire' => $request->tel_destinataire, 'amount' => $request->amount, 'state' => 0, 
                ]
            );
        }
        else
        {
            $create = Delivery::create(
                [ 
                    'id_user' => auth()->user()->id, 'id_customer' => $request->destinataire,
                    'date_deliv' => $request->date_deliv, 'address_deliv' => $request->address_deliv, 
                    'tel_destinataire' => $request->tel_destinataire, 'amount' => $request->amount, 'state' => 0, 
                ]
            );
        }
       
        return back()->with('success', 'Enregistrement effectué');
    }

    public function MyDelivInProcess()
    {
        $get = DB::table('deliveries')
            ->join('customers', 'deliveries.id_customer', '=', 'customers.id')
            ->where('state', 0)->where('id_user', auth()->user()->id)
            ->get(['deliveries.*', 'customers.nom']);
        return $get;
    }

    public function DelivInProcess()
    {
        $get = DB::table('deliveries')
            ->join('customers', 'deliveries.id_customer', '=', 'customers.id')
            //->where('state', 0)->where('id_user', auth()->user()->id)
            ->get(['deliveries.*', 'customers.nom']);
        return $get;
    }
}
