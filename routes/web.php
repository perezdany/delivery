<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DeliverController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

/*Route::get('/', function () {
    return view('welcome');
});*/

/*Route::get('login', function () {
    return view('login');
})->name('login');*/

//Route::post('go_login', [AuthController::class, 'DoLogin']);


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


  

}); 

Route::middleware(['guest:admin'])->group(function(){

    Route::get('login', function () {
        return view('login');
    })->name('login');

    Route::post('go_login', [AuthController::class, 'DoLogin']);

});



                /*USER*/
Route::middleware(['auth'])->group(function(){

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
    
}); 


Route::middleware(['guest'])->group(function(){

    Route::get('login', function () {
        return view('login');
    })->name('login');

    Route::post('go_login', [AuthController::class, 'DoLogin']);

});



/*Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');*/

require __DIR__.'/settings.php';
