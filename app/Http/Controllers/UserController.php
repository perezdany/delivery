<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\Admin;
use DB;

class UserController extends Controller
{
    //
    public function TryDelete(Request $request)
    {
        $v = DB::table('deliveries')->where('id_user', $request->id)->count();
        
        if($v == 0)
        {
            //ON PEUT SUPPRIMER
            User::destroy($request->id);
            return back()->with('success', 'Elément supprimé');

        }
        else
        {
            return back()->with('error', 'Vous ne pouvez pas supprimer cet utilisateur, 
            car il a des livraison enregistrée, Vous pouvez plutôt le désactiver');
        }
    }

    public function DisableUser(Request $request)
    {
        $affected = User::where('id', $request->id)
        ->update([
            'active' => 0
        ]);
        return back()->with('success', 'Utilisateur désactivé');
    }

    public function EnableUser(Request $request)
    {
        $affected = User::where('id', $request->id)
        ->update([
            'active' => 1
        ]);
        return back()->with('success', 'Utilisateur désactivé');
    }

    public function ResetUser(Request $request)
    {
        $user_password = Hash::make("12345678");
        $affected = User::where('id', $request->id)
        ->update([
            'password' => $user_password,
        ]);
        return back()->with('success', 'Mot de passe Utilisateur réinitialisé à 12345678');
    }

    public function GoUserProfile()
    {
        //dd(auth()->user()->id);
        $user_count = User::where('id', auth()->user()->id)
        ->where('login', auth()->user()->login)->count();
        $admin_count = Admin::where('id', auth()->user()->id)
        ->where('login', auth()->user()->login)->count();

        if($user_count != 0)
        {
           return view('user_profile', [
                'id' => auth()->user()->id
            ]);
        }
        else
        {
           return view('profile', [
                'id' => auth()->user()->id
            ]);
        }    
       
    }

    public function UserProfile()
    {
        $user_count = User::where('id', auth()->user()->id)
        ->where('login', auth()->user()->login)->count();
        $admin_count = Admin::where('id', auth()->user()->id)
        ->where('login', auth()->user()->login)->count();

        if($user_count != 0)
        {
            $user =  User::where('id', auth()->user()->id)->get();
            return $user;
        }
        else
        {
            $admin = Admin::where('id', auth()->user()->id)->get();
            return $admin;
        }    
        
    }

    public function ChangeInfo(Request $request)
    {
        //dd($request->all());
         $user_count = User::where('id', auth()->user()->id)
        ->where('login', auth()->user()->login)->count();
        $admin_count = Admin::where('id', auth()->user()->id)
        ->where('login', auth()->user()->login)->count();

        $user_password = Hash::make($request->pwd);

        if($user_count != 0)
        {
            //dd('ici');
            $affected = DB::table('users')
            ->where('id', $request->user_id)
            ->update([
                'login' => $request->login,
                'email' => $request->email,
                'user_tel' => $request->user_tel,
                'user_nom_prenoms' => $request->user_nom_prenoms,
                'password' => $user_password,
            ]);
            return view('user_profile', [
                'id' => $request->id_user,
                'success' => 'Modification effectuée avec succès'
            ]);
        }
        else
        { 
            //dd('la');
            $affected = DB::table('admins')
            ->where('id', $request->user_id)
            ->update([
                'login' => $request->login,
                'email' => $request->email,
                'nom_prenoms' => $request->nom_prenoms,
                'password' => $user_password,
            ]);

            return view('profile', [
                'id' => $request->id_user,
                'success' => 'Modification effectuée avec succès'
            ]);
        }    

        
    }

    
}

