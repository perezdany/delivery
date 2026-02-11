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
                    'id_user' => auth()->user()->id,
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
            ->where('deliveries.state', 0)->where('deliveries.id_user', auth()->user()->id)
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

    public function DeleteDelivery(Request $request)
    {
        $v = DB::table('deliveries')->where('id', $request->id)->get();

        //SI LA LIVRAISON EST VALIDEE ON PEUT LA SUPPRIMER
        
        foreach($v as $v)
        {
            if($v->state == 0)
            {
                //ON PEUT SUPPRIMER
                Delivery::destroy($request->id);
                return back()->with('success', 'Elément supprimé');

            }
            else
            {
                return back()->with('error', 'Vous ne pouvez pas supprimer cet élément, car la livraison est déja validée et enregistrée');
            }
        }

        /* $findit = Suivicommercial::find($id);
        if(! $findit)
        {
            return response()->json([
                'error' => 'Impossible de retrouver l\'élément'
            ], 404);
        }
        $findit->delete();
        return response($findit);//->json('Modification effectuée');;*/
    
    }
}
