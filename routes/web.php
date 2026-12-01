<?php

// Importa la clase encargada de gestionar las rutas.
use Illuminate\Support\Facades\Route;

// Importa nuestro controlador de gestión de tiquetes.
use App\Http\Controllers\VelascoOteroTicketsController;

// Ruta principal original del proyecto.
Route::get('/', function () {
    return view('welcome');
});

// RF23: Consultar los tiquetes y sus estados.
Route::get('/velasco-otero/tickets', [
    VelascoOteroTicketsController::class,
    'VelascoOteroConsultarTickets'
])->name('velascootero.tickets.consultar');

// RF23: Actualizar el estado de un tiquete.
Route::patch('/velasco-otero/tickets/{id}/estado', [
    VelascoOteroTicketsController::class,
    'VelascoOteroActualizarEstado'
])->name('velascootero.tickets.actualizar');