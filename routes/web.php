<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarmonaMontoyaPasajerosController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pasajeros/{id}/editar', [CarmonaMontoyaPasajerosController::class, 'editarPasajero'])
    ->name('carmona_montoya.pasajeros.editar');

Route::put('/pasajeros/{id}/actualizar', [CarmonaMontoyaPasajerosController::class, 'actualizarPasajero'])
    ->name('carmona_montoya.pasajeros.actualizar');
