<?php

use App\Http\Controllers\TicketVargasCuellarController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::prefix('vargas-cuellar/tickets')
    ->name('vargas_cuellar.tickets.')
    ->group(function () {
        Route::get('/', [TicketVargasCuellarController::class, 'index'])->name('index');
        Route::get('/crear', [TicketVargasCuellarController::class, 'create'])->name('create');
        Route::post('/', [TicketVargasCuellarController::class, 'store'])->name('store');
    });
