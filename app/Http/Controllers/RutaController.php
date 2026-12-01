<?php

namespace App\Http\Controllers;

use App\Models\Ruta;
use App\Models\Destino;
use Illuminate\Http\Request;

class RutaController extends Controller
{
    // Mostrar todas las rutas
    public function index()
    {
        $rutas = Ruta::with(['origen', 'destino'])
            ->orderBy('id', 'desc')
            ->get();

        return view('ruta.index', compact('rutas'));
    }

    // Mostrar formulario de registro
    public function create()
    {
        $destinos = Destino::orderBy('ciudad')->get();

        return view('ruta.create', compact('destinos'));
    }

    // Guardar una nueva ruta
    public function store(Request $request)
    {
        $datos = $request->validate([
            'origen_id' => ['required', 'exists:destinos,id', 'different:destino_id'],
            'destino_id' => ['required', 'exists:destinos,id'],
            'distancia' => ['required', 'numeric', 'gt:0'],
        ]);

        Ruta::create($datos);

        return redirect()
            ->route('ruta.index')
            ->with('success', 'Ruta registrada correctamente.');
    }

    // Mostrar formulario de edición
    public function edit(Ruta $ruta)
    {
        $destinos = Destino::orderBy('ciudad')->get();

        return view('ruta.edit', compact('ruta', 'destinos'));
    }

    // Actualizar información de la ruta
    public function update(Request $request, Ruta $ruta)
    {
        $datos = $request->validate([
            'origen_id' => ['required', 'exists:destinos,id', 'different:destino_id'],
            'destino_id' => ['required', 'exists:destinos,id'],
            'distancia' => ['required', 'numeric', 'gt:0'],
        ]);

        $ruta->update($datos);

        return redirect()
            ->route('ruta.index')
            ->with('success', 'Ruta actualizada correctamente.');
    }

    // Eliminar una ruta
    public function destroy(Ruta $ruta)
    {
        if ($ruta->viajes()->exists()) {
            return redirect()
                ->route('ruta.index')
                ->with('error', 'No se puede eliminar la ruta porque tiene viajes asociados.');
        }

        $ruta->delete();

        return redirect()
            ->route('ruta.index')
            ->with('success', 'Ruta eliminada correctamente.');
    }
}
