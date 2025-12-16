<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaymentController;

// =======================
// AUTH PAGE (PUBLIC)
// =======================
Route::get('/auth', [AuthController::class, 'showAuthForm'])
    ->name('auth.form');

// =======================
// AUTH ACTIONS (POST)
// =======================
Route::post('/register', [AuthController::class, 'register'])
    ->name('register');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// =======================
// PROTECTED PAGES
// =======================
Route::get('/', function () {
    return view('index');
})->middleware('auth')->name('home');

Route::get('/restaurant', function () {
    return view('restaurant');
})->middleware('auth');

Route::get('/manage', function () {
    return view('manage');
})->middleware('auth');


Route::get('/payment/{plan}', function ($plan) {
    return view('payment', compact('plan'));
})->name('payment');
