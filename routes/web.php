
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PasajeroController;
use App\Http\Controllers\DestinoController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\RutaController;
use App\Http\Controllers\ViajeController;
use App\Http\Controllers\TicketController;

/// modulo de pasajeros

Route::get('/pasajero', [PasajeroController::class, 'index'])
    ->name('pasajero.index');

Route::get('/pasajero/crear', [PasajeroController::class, 'create'])
    ->name('pasajero.create');

Route::post('/pasajero', [PasajeroController::class, 'store'])
    ->name('pasajero.store');

Route::get('/pasajero/editar/{pasajero}', [PasajeroController::class, 'edit'])
    ->name('pasajero.edit');

Route::put('/pasajero/{pasajero}', [PasajeroController::class, 'update'])
    ->name('pasajero.update');

Route::delete('/pasajero/{pasajero}', [PasajeroController::class, 'destroy'])
    ->name('pasajero.destroy');


    //// modulo de destinos

Route::get('/destino', [DestinoController::class, 'index'])
    ->name('destino.index');

Route::get('/destino/crear', [DestinoController::class, 'create'])
    ->name('destino.create');

Route::post('/destino', [DestinoController::class, 'store'])
    ->name('destino.store');

Route::get('/destino/editar/{destino}', [DestinoController::class, 'edit'])
    ->name('destino.edit');

Route::put('/destino/{destino}', [DestinoController::class, 'update'])
    ->name('destino.update');

Route::delete('/destino/{destino}', [DestinoController::class, 'destroy'])
    ->name('destino.destroy');


// Rutas del módulo de vehículos

Route::get('/vehiculo', [VehiculoController::class, 'index'])
    ->name('vehiculo.index');

Route::get('/vehiculo/crear', [VehiculoController::class, 'create'])
    ->name('vehiculo.create');

Route::post('/vehiculo', [VehiculoController::class, 'store'])
    ->name('vehiculo.store');

Route::get('/vehiculo/editar/{vehiculo}', [VehiculoController::class, 'edit'])
    ->name('vehiculo.edit');

Route::put('/vehiculo/{vehiculo}', [VehiculoController::class, 'update'])
    ->name('vehiculo.update');

Route::delete('/vehiculo/{vehiculo}', [VehiculoController::class, 'destroy'])
    ->name('vehiculo.destroy');


    // Rutas del módulo de rutas


Route::get('/ruta', [RutaController::class, 'index'])
    ->name('ruta.index');

Route::get('/ruta/crear', [RutaController::class, 'create'])
    ->name('ruta.create');

Route::post('/ruta', [RutaController::class, 'store'])
    ->name('ruta.store');

Route::get('/ruta/editar/{ruta}', [RutaController::class, 'edit'])
    ->name('ruta.edit');

Route::put('/ruta/{ruta}', [RutaController::class, 'update'])
    ->name('ruta.update');

Route::delete('/ruta/{ruta}', [RutaController::class, 'destroy'])
    ->name('ruta.destroy');

    // Rutas del módulo de viajes


// Rutas del módulo de viajes

Route::get('/viaje', [ViajeController::class, 'index'])
    ->name('viaje.index');

Route::get('/viaje/crear', [ViajeController::class, 'create'])
    ->name('viaje.create');

Route::post('/viaje', [ViajeController::class, 'store'])
    ->name('viaje.store');

Route::get('/viaje/editar/{viaje}', [ViajeController::class, 'edit'])
    ->name('viaje.edit');

Route::put('/viaje/{viaje}', [ViajeController::class, 'update'])
    ->name('viaje.update');

Route::delete('/viaje/{viaje}', [ViajeController::class, 'destroy'])
    ->name('viaje.destroy');



// Rutas del módulo de tickets


// Rutas del módulo de tiquetes

Route::get('/ticket', [TicketController::class, 'index'])
    ->name('ticket.index');

Route::get('/ticket/crear', [TicketController::class, 'create'])
    ->name('ticket.create');

Route::post('/ticket', [TicketController::class, 'store'])
    ->name('ticket.store');

Route::get('/ticket/editar/{ticket}', [TicketController::class, 'edit'])
    ->name('ticket.edit');

Route::put('/ticket/{ticket}', [TicketController::class, 'update'])
    ->name('ticket.update');

Route::get('/ticket/detalle/{ticket}', [TicketController::class, 'show'])
    ->name('ticket.show');

Route::delete('/ticket/{ticket}', [TicketController::class, 'destroy'])
    ->name('ticket.destroy');
