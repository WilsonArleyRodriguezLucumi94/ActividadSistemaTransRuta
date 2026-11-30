<?php

use App\Http\Controllers\SaavedraSarriaViajesController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/saavedra_sarria/viajes', [SaavedraSarriaViajesController::class, 'SaavedraSarriaConsultarViajes'])
    ->name('saavedra_sarria.viajes.consultar');
