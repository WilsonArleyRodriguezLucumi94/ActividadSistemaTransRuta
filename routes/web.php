<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\TejadaRojasSantiagoViajesController;

// Rutas desarrolladas por Santiago Tejada Rojas
Route::get('/tejada_rojas/viajes/{id}', [TejadaRojasSantiagoViajesController::class, 'TejadaRojasSantiagoVerViaje'])
    ->name('tejadarojassantiago.viajes.ver');
