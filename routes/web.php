<?php

use App\Http\Controllers\CarabaliYeriPasajerosController;
use App\Http\Controllers\DiazOrozcoDestinosController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/diaz_orozco/destinos', [DiazOrozcoDestinosController::class, 'diazOrozcoConsultarDestinos'])
    ->name('diaz_orozco.destinos.consultar');

    Route::get('/carabali_lucumi/pasajeros', [CarabaliYeriPasajerosController::class, 'carabaliYeriBuscarPasajeros'])
    ->name('carabali_lucumi.pasajeros.buscar');