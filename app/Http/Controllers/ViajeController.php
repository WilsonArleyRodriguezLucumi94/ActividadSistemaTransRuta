<?php

namespace App\Http\Controllers;

use App\Models\Viaje;
use App\Models\Ruta;
use App\Models\Vehiculo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ViajeController extends Controller
{
    // Mostrar todos los viajes
    public function index()
    {
        $viajes = Viaje::with([
            'ruta.origen',
            'ruta.destino',
            'vehiculo'
        ])
        ->orderBy('fecha', 'desc')
        ->orderBy('hora', 'desc')
        ->get();

        return view('viaje.index', compact('viajes'));
    }

    // Mostrar formulario de registro
    public function create()
    {
        $rutas = Ruta::with(['origen', 'destino'])->get();

        $vehiculos = Vehiculo::where('estado', 'disponible')
            ->orderBy('placa')
            ->get();

        return view('viaje.create', compact('rutas', 'vehiculos'));
    }

    // Guardar un nuevo viaje
    public function store(Request $request)
    {
        $datos = $request->validate([
            'ruta_id' => ['required', 'exists:rutas,id'],

            'vehiculo_id' => [
                'required',
                Rule::exists('vehiculos', 'id')
                    ->where('estado', 'disponible'),
            ],

            'fecha' => ['required', 'date'],
            'hora' => ['required', 'date_format:H:i'],
            'precio' => ['required', 'numeric', 'gt:0'],
        ]);

        Viaje::create($datos);

        return redirect()
            ->route('viaje.index')
            ->with('success', 'Viaje programado correctamente.');
    }

    // Mostrar formulario de edición
    public function edit(Viaje $viaje)
    {
        $rutas = Ruta::with(['origen', 'destino'])->get();

        $vehiculos = Vehiculo::where(function ($query) use ($viaje) {
            $query->where('estado', 'disponible')
                ->orWhere('id', $viaje->vehiculo_id);
        })
        ->orderBy('placa')
        ->get();

        return view('viaje.edit', compact(
            'viaje',
            'rutas',
            'vehiculos'
        ));
    }

    // Actualizar información del viaje
    public function update(Request $request, Viaje $viaje)
    {
        $datos = $request->validate([
            'ruta_id' => ['required', 'exists:rutas,id'],

            'vehiculo_id' => [
                'required',
                Rule::exists('vehiculos', 'id')
                    ->where(function ($query) use ($viaje) {
                        $query->where('estado', 'disponible')
                            ->orWhere('id', $viaje->vehiculo_id);
                    }),
            ],

            'fecha' => ['required', 'date'],
            'hora' => ['required', 'date_format:H:i'],
            'precio' => ['required', 'numeric', 'gt:0'],
        ]);

        $viaje->update($datos);

        return redirect()
            ->route('viaje.index')
            ->with('success', 'Viaje actualizado correctamente.');
    }

    // Eliminar un viaje
    public function destroy(Viaje $viaje)
    {
        if ($viaje->tickets()->exists()) {
            return redirect()
                ->route('viaje.index')
                ->with('error', 'No se puede eliminar el viaje porque tiene tiquetes asociados.');
        }

        $viaje->delete();

        return redirect()
            ->route('viaje.index')
            ->with('success', 'Viaje eliminado correctamente.');
    }
}
