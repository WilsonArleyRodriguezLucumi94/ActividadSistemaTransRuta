<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\CamargoLassoJuanPasajerosController;

// Rutas desarrolladas por Juan Camargo
Route::get('/camargo_lasso/pasajeros', [CamargoLassoJuanPasajerosController::class, 'CamargoLassoJuanConsultarPasajeros'])
    ->name('camargolasso.pasajeros.consultar');
