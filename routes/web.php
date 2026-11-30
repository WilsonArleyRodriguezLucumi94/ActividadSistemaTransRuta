<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HistorialTiquetesController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/historial-tiquetes', [HistorialTiquetesController::class, 'index'])
    ->name('historial-tiquetes.index');
