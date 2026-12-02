<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\VelascoPortillaTicketController;

Route::get('/velasco_portilla/tickets/{id}', [VelascoPortillaTicketController::class, 'VelascoPortillaDetalleTicket'])
    ->name('velascoportilla.tickets.detalle');
