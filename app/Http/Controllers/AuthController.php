<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

use App\Models\User;
use App\Models\Admin;
use App\Mail\ResetPassword;
use DB;
use Cookie;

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
                    //VOIR SI IL A COCHé LA CASE REMEMBER
                    if($request->has('rememberuser'))
                    {
                        //dd('ici');
                        Cookie::queue('loginuser', $request->login, 1440);
                        Cookie::queue('pwduser', $request->password, 1440);
                    }
                    else
                    {
                        //dd('la');
                        Cookie::queue('loginuser', $request->login, -1440);
                        Cookie::queue('pwduser', $request->password, -1440);
                    }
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

    public function ResetAdminPass(Request $request)
    {
        if(Admin::where('email', $request->email)->count() != 0) 
        {
            $mdp = rand(0, 1234567);
            $user_password = Hash::make($mdp);
            $affected = DB::table('admins')->where('email', $request->email)
            ->update([
                'password' => $user_password
            ]);
            
            $data = ['pass' => $mdp];
            //dd($data['mdp']);
            Mail::to($request->email)->send(new ResetPassword($data));

            return back()->with('success', 'Un mail vous a été envoyé à l\'adresse '.$request->email.'. Consultez votre messagerie');
        }
        else
        {
            return back()->with('error', 'Email incorrect');
        }
    }

    public function ResetUserPass(Request $request)
    {
        if(User::where('user_tel', $request->tel)->count() != 0) 
        {
            $mdp = rand(0, 1234567);
            $user_password = Hash::make($mdp);
            $affected = DB::table('users')->where('user_tel', $request->tel)
            ->update([
                'password' => $user_password
            ]);
            //$data = ['mdp' => $mdp];
           // Mail::to($user->login)->send(new ResetPassword($data));

            return back()->with('rst', $mdp);
        }
        else
        {
            return back()->with('error', 'Numéro de téléphone incorrect');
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
