<?php

namespace App\Http\Controllers;

use App\Models\Destino;
use Illuminate\Http\Request;

class DestinoController extends Controller
{
    // Mostrar todos los destinos
    public function index()
    {
        $destinos = Destino::orderBy('id', 'desc')->get();

        return view('destino.index', compact('destinos'));
    }

    // Mostrar formulario de registro
    public function create()
    {
        return view('destino.create');
    }

    // Guardar un nuevo destino
    public function store(Request $request)
    {
        $datos = $request->validate([
            'ciudad' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
        ]);

        Destino::create($datos);

        return redirect()
            ->route('destino.index')
            ->with('success', 'Destino registrado correctamente.');
    }

    // Mostrar formulario de edición
    public function edit(Destino $destino)
    {
        return view('destino.edit', compact('destino'));
    }

    // Actualizar información del destino
    public function update(Request $request, Destino $destino)
    {
        $datos = $request->validate([
            'ciudad' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
        ]);

        $destino->update($datos);

        return redirect()
            ->route('destino.index')
            ->with('success', 'Destino actualizado correctamente.');
    }

    // Eliminar destino
    public function destroy(Destino $destino)
    {
        if (
            $destino->rutasOrigen()->exists() ||
            $destino->rutasDestino()->exists()
        ) {
            return redirect()
                ->route('destino.index')
                ->with('error', 'No se puede eliminar el destino porque está asociado a una o varias rutas.');
        }

        $destino->delete();

        return redirect()
            ->route('destino.index')
            ->with('success', 'Destino eliminado correctamente.');
    }
}
