<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HernandezSarriaRutasController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas desarrolladas por HernandezSarria - RF09
Route::get('/hernandez_sarria/rutas', [HernandezSarriaRutasController::class, 'HernandezSarriaConsultarRutas'])
    ->name('hernandezsarria.rutas.consultar');