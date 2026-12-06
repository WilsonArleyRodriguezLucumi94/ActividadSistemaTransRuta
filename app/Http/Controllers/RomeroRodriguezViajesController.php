<?php

namespace App\Http\Controllers;

use App\Models\Ruta;
use App\Models\Vehiculo;
use App\Models\Viaje;
use Illuminate\Http\Request;

class RomeroRodriguezViajesController extends Controller
{
    // Muestra el listado de viajes programados
    public function RomeroRodriguezConsultarViajes()
    {
        $viajes = Viaje::with(['ruta.origen', 'ruta.destino', 'vehiculo'])
            ->orderBy('fecha', 'desc')
            ->orderBy('hora', 'desc')
            ->get();

        return view('RomeroRodriguezViaje.index', compact('viajes'));
    }

    // Abre el formulario para programar un nuevo viaje
    public function RomeroRodriguezCrearViaje()
    {
        $rutas = Ruta::with(['origen', 'destino'])->get();
        $vehiculos = Vehiculo::all();

        return view('RomeroRodriguezViaje.create', compact('rutas', 'vehiculos'));
    }

    // Valida y guarda el viaje en la base de datos
    public function RomeroRodriguezGuardarViaje(Request $request)
    {
        $datos = $request->validate([
            'ruta_id' => 'required|exists:rutas,id',
            'vehiculo_id' => 'required|exists:vehiculos,id',
            'fecha' => 'required|date',
            'hora' => 'required',
            'precio' => 'required|numeric|min:0',
        ]);

        Viaje::create($datos);

        return redirect()
            ->route('romerorodriguez.viajes.consultar')
            ->with('mensaje', 'Viaje programado correctamente.');
    }
}