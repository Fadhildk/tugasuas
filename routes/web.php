<?php

use App\Http\Controllers\AuthController;

// halaman awal
Route::get('/', function () {
    return view('login'); // halaman awal kamu
});

// tujuan tombol MASUK
Route::get('/selamatdatang', function () {
    return view('selamatdatang');
});

// LOGIN
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);

// REGISTER
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// FORGOT
Route::get('/forgot-password', [AuthController::class, 'forgot'])->name('password.request');
