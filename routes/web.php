<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\TechnicienController;
use App\Http\Controllers\ReparationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Page d'accueil - Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Routes pour les véhicules
Route::resource('vehicles', VehicleController::class);

// Routes pour les techniciens
Route::resource('techniciens', TechnicienController::class);

// Routes pour les réparations
Route::resource('reparations', ReparationController::class);
