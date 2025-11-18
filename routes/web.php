<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Routes d'authentification
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes protégées (nécessitent une connexion)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    });
    
    Route::get('/vehicles', [VehicleController::class, 'index']);
    Route::post('/calculate-price', [VehicleController::class, 'calculatePrice']);
 Route::post('/rentals', [RentalController::class, 'store']);
    Route::get('/my-rentals', [RentalController::class, 'index'])->name('rentals.index');
});