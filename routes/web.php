<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RomeroRodriguezViajesController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas desarrolladas(RF15)
Route::get('/romero_rodriguez/viajes', [RomeroRodriguezViajesController::class, 'RomeroRodriguezConsultarViajes'])
    ->name('romerorodriguez.viajes.consultar');

Route::get('/romero_rodriguez/viajes/crear', [RomeroRodriguezViajesController::class, 'RomeroRodriguezCrearViaje'])
    ->name('romerorodriguez.viajes.crear');

Route::post('/romero_rodriguez/viajes/guardar', [RomeroRodriguezViajesController::class, 'RomeroRodriguezGuardarViaje'])
    ->name('romerorodriguez.viajes.guardar');