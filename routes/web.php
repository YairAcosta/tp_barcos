<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarcoController;

// Login / Registro
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas protegidas
Route::middleware('auth')->group(function () {
    Route::get('/', [BarcoController::class, 'index'])->name('barcos.index');
    Route::resource('barcos', BarcoController::class);
});
