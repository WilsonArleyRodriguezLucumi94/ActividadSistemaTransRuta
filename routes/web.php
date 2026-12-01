<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HewittLeivaViajesController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hewitt_leiva/viajes', [HewittLeivaViajesController::class, 'HewittLeivaConsultarViajes'])
    ->name('hewittleiva.viajes.consultar');