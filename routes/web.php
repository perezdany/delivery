<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DeliverController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

//MOT DE PASSE OUBLIÉ
Route::get('admin-reset-password', function () {
    return view('admin_reset_pass');
});
 
Route::get('user-reset-password', function () {
    return view('user_reset_pass');
});
 

Route::post('get_mail', [AuthController::class, 'ResetAdminPass']);

Route::post('get_tel', [AuthController::class, 'ResetUserPass']);


                    /*ADMIN*/
Route::middleware(['auth:admin'])->group(function(){

    //CONNEXION A L'ESPACE CLIENT
    Route::get('dash', function () {
        return view('admins/dashboard');
    })->name('dash');

 
    //DECONNEXION DE L'UTILISATEUR
    Route::get('logout', [AuthController::class, 'Logout']);

    Route::get('livraisons', function () {
        return view('admins/livraisons');
    });
   // Route::livewire('livraisons', 'livraisons');

    //SUPPRIMER UNE LIVRAISON 
    Route::post('deletelivraison', [DeliverController::class, 'DeleteDelivery']);

    //TABLEAU DES CLIENTS
    Route::get('customers', function () {
        return view('admins/customers');
    });

    //SUPPRIMER UN CLIENT
    Route::post('deleteclient', [CustomerController::class, 'TryDelete']);

    //TABLEAU DES UTILISATEURS
       Route::get('users', function () {
        return view('admins/users');
    });

    //SUPPRIMER L'UTILISATEUR
    Route::post('deleteutilisateur', [UserController::class, 'TryDelete']);

    //ACTIVER OU DESACTIVER L'UTILISATEUR
    Route::post('disableuser', [UserController::class, 'DisableUser']);
    Route::post('enableuser', [UserController::class, 'EnableUser']);

    //REINITIALISER L'UTILISATEUR
    Route::post('resetutilisateur', [UserController::class, 'ResetUser']);

    //TABLEAU DES ADMINISTRATEURS
       Route::get('admins', function () {
        return view('admins/administrateurs');
    });

     //SUPPRIMER L'ADMINISTRATEUR
    Route::post('deleteadministrateur', [AdminController::class, 'TryDelete']);

    //ACTIVER OU DESACTIVER L'UTILISATEUR
    Route::post('disableadmin', [AdminController::class, 'DisableAdmin']);
    Route::post('enableadmin', [AdminController::class, 'EnableAdmin']);

    //REINITIATLISER 
    Route::post('resetadministrateur', [AdminController::class, 'ResetAdmin']);
    //PROFIL UTILISATEUR
    Route::get('profile_admin', [UserController::class, 'GoUserProfile']);

    Route::post('change_info_admin', [UserController::class, 'ChangeInfo']);

   

}); 

Route::middleware(['guest:admin'])->group(function(){

    Route::get('login_admin', function () {
        return view('admin_login');
    })->name('loginadmin');

    Route::post('go_login_admin', [AuthController::class, 'DoLogin']);
    

    

});



                /*USER*/
Route::middleware(['auth:web'])->group(function(){

    //CONNEXION A L'ESPACE CLIENT
    Route::get('start', function () {
        return view('users/start');
    })->name('start');

    //DECONNEXION DE L'UTILISATEUR
    Route::get('logout', [AuthController::class, 'Logout']);

    //AJOUT D'UNE LIVRAISON
    Route::post('add_deliv', [DeliverController::class, 'AddLivraison']);

    //MES LIVRAISONS
    Route::get('mydeliveries', function () {
        return view('users/my_deliveries');
    });

    //SUPPRIMER UNE LIVRAISON DE MOI

      Route::get('ondaydeli', function () {
        return view('users/ondaydeli');
    });

    //PROFIL UTILISATEUR
    Route::get('profile', [UserController::class, 'GoUserProfile']);

    Route::post('change_info', [UserController::class, 'ChangeInfo']);

}); 


Route::middleware(['guest:web'])->group(function(){

    Route::get('login', function () {
        //dd('ici');
        return view('login');
    })->name('login');

    Route::post('go_login', [AuthController::class, 'DoLogin']);

});



/*Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');*/

require __DIR__.'/settings.php';
