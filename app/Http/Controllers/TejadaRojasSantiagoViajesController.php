<?php

namespace App\Http\Controllers;

use App\Models\Destino;
use App\Models\TejadaRojasSantiagoViaje;

class TejadaRojasSantiagoViajesController extends Controller
{
    public function TejadaRojasSantiagoVerViaje($id)
    {
        // Código desarrollado por TejadaRojasSantiago

        // Busca el viaje con su ruta y su vehículo; si no existe, muestra error 404
        $viaje = TejadaRojasSantiagoViaje::with(['ruta', 'vehiculo'])->findOrFail($id);

        // La ruta guarda los ids de las ciudades de origen y destino
        $origen  = Destino::find($viaje->ruta->origen_id);
        $destino = Destino::find($viaje->ruta->destino_id);

        return view('TejadaRojasViaje.show', compact('viaje', 'origen', 'destino'));
    }
}