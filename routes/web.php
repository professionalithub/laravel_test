<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RegistrationController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function () {
    return view('registration');
});

Route::post('/registration',  [RegistrationController::class, 'registration']);