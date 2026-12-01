<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ZapataBaicueJhobanTicketsController;
Route::get('/zapata/tickets', [ZapataBaicueJhobanTicketsController::class, 'index'])
    ->name('zapata.tickets.index');

Route::patch('/zapata/tickets/{id}/cancelar', [ZapataBaicueJhobanTicketsController::class, 'cancelar'])
    ->name('zapata.tickets.cancelar');
