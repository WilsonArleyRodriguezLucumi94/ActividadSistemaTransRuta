<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


use App\Http\Controllers\VelascoBenitezTicketsController;

// Rutas desarrolladas por VelascoBenitez - RF21
Route::get('/velasco_benitez/tickets', [VelascoBenitezTicketsController::class, 'VelascoBenitezConsultarTickets'])
    ->name('velascobenitez.tickets.consultar');