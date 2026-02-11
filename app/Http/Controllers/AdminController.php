<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;

use App\Models\Admin;
use DB; 

class AdminController extends Controller
{
    //
    public function TryDelete(Request $request)
    {
        //dd($request->all());
        $v = DB::table('users')->where('id_admin', $request->id)->count();
        
        if($v == 0)
        {
            //ON PEUT SUPPRIMER
            Admin::destroy($request->id);
            return back()->with('success', 'Elément supprimé');

        }
        else
        {
            return back()->with('error', 'Vous ne pouvez pas supprimer cet utilisateur, 
            car il a des livraison enregistrée, Vous pouvez plutôt le désactiver');
        }
    }

    public function DisableAdmin(Request $request)
    {
        //dd($request->all());
        $affected = Admin::where('id', $request->id)
        ->update([
            'active' => 0
        ]);
        return back()->with('success', 'Utilisateur désactivé');
    }

    public function EnableAdmin(Request $request)
    {
        //dd($request->all());
        $affected = Admin::where('id', $request->id)
        ->update([
            'active' => 1
        ]);
        return back()->with('success', 'Utilisateur désactivé');
    }

    public function ResetAdmin(Request $request)
    {
        //dd($request->all());
        $user_password = Hash::make("12345678");
        $affected = Admin::where('id', $request->id)
        ->update([
            'password' => $user_password,
        ]);
        return back()->with('success', 'Mot de passe Utilisateur réinitialisé à 12345678');
    }
}
