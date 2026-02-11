<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
use App\Models\Admin;

class AuthController extends Controller
{
    //

    public function DoLogin(Request $request)
    {
        //ON VA VERIFIER SI L'UTILISATEUR EST ACTIF
        //dd($request->all());
        
        $user_a = Admin::where('login', $request->login)->count();
        $user_u = User::where('login', $request->login)->count();

        if($user_a == 0)//PEUT ETRE C'EST UN UTILISATEUR STANDARD
        {
            //dd('ll') ;
            if($user_u == 0)
            {     
                return back()->with('error', 'Nom d\'utilisateur ou mot de passe incorrect');   
            }
            else
            {
                if(Auth::guard('web')->attempt(['login' => $request->login, 'password' => $request->password, ])) 
                {
                    //dd('ici');
                    $request->session()->regenerate();//regeneger la session

                    return redirect()->route('start');

                }
                else
                {
                    return back()->with('error', 'Login ou mot de passe incorrect');
                }
            }
        }
        else
        {
            //dd('o');
            $user = Admin::where('login', $request->login)->get();

            foreach($user as $user)
            {
                if($user->active == 0)
                {
                    //dd($user);
                    return back()->with('error', 'Utilisateur inactif! Veuillez contacter l\'administrateur.');
                }     
                else
                {
                    //dd(Auth::guard('admin')->attempt(['login' => $request->login, 'password' => $request->password, ])) ;
                    
                    if(Auth::guard('admin')->attempt(['login' => $request->login, 'password' => $request->password, ])) 
                    {
                        //dd('ici');
                        $request->session()->regenerate();//regeneger la session

                        return redirect()->route('dash');
        
                      
                    }
                    else
                    {
                        return back()->with('error', 'Login ou mot de passe incorrect');
                    }
                    
                }

            }

        }
       
    }

    public function Logout(Request $request)
    {
        //dd('ici');
        Auth::logout();
    
        $request->session()->invalidate();
    
        $request->session()->regenerateToken();

        //dd(session('pseudo'));
        return  redirect()->route('home');
    }
    
}
