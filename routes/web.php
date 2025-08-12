<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});
Route::get('/login', function () {
    return view('login');
});
Route::get('register',function(){
    return view('register');
});

// User Registration ka post method yaha se start he 

Route::post('registeruser', [UserController::class , 'register'])->name('registeruser');

// login user wala yaha se start he 

Route::post('loginuser',[UserController::class,'login'])->name('loginuser');

// dashobar ka route 

Route::get('dashboard', function(){
    return view('dashboard');
});

Route::post('/logout', function () {
    auth()->logout();
    return redirect('/login');
})->name('logout');



