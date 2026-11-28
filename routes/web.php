
<?php
use App\Http\Controllers\UrbinaCantoniViajesController;

// Rutas desarrolladas por Urbina Cantoni (RF19)
Route::get('/urbina_cantoni/viajes', [UrbinaCantoniViajesController::class, 'UrbinaCantoniListarViajes'])
    ->name('urbinacantoni.viajes.listar');

Route::get('/urbina_cantoni/viajes/{id}/editar', [UrbinaCantoniViajesController::class, 'UrbinaCantoniEditarViaje'])
    ->name('urbinacantoni.viajes.editar');

Route::put('/urbina_cantoni/viajes/{id}', [UrbinaCantoniViajesController::class, 'UrbinaCantoniActualizarViaje'])
    ->name('urbinacantoni.viajes.actualizar');

    
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
