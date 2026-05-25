<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\CustomerRegisterController;

Route::get('/', function () {
    return view('home');
});

Route::get('/register-customer', [CustomerRegisterController::class, 'showRegister']);

Route::post('/register-customer', [CustomerRegisterController::class, 'register']);

Route::get('/login-customer', [CustomerAuthController::class, 'showLogin']);

Route::post('/login-customer', [CustomerAuthController::class, 'login']);

Route::post('/logout', [CustomerAuthController::class, 'logout']);