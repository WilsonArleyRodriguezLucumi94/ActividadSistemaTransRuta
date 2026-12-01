<?php

namespace App\Http\Controllers;

use App\Models\Pasajero;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PasajeroController extends Controller
{
    // Mostrar todos los pasajeros
    public function index()
    {
        $pasajeros = Pasajero::orderBy('id', 'desc')->get();

        return view('pasajero.index', compact('pasajeros'));
    }

    // Mostrar formulario de registro
    public function create()
    {
        return view('pasajero.create');
    }

    // Guardar un nuevo pasajero
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'identificacion' => ['required', 'string', 'max:255', 'unique:pasajeros,identificacion'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'correo' => ['nullable', 'email', 'max:255', 'unique:pasajeros,correo'],
        ]);

        Pasajero::create($datos);

        return redirect()
            ->route('pasajero.index')
            ->with('success', 'Pasajero registrado correctamente.');
    }

    // Mostrar formulario de edición
    public function edit(Pasajero $pasajero)
    {
        return view('pasajero.edit', compact('pasajero'));
    }

    // Actualizar información del pasajero
    public function update(Request $request, Pasajero $pasajero)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'identificacion' => [
                'required',
                'string',
                'max:255',
                Rule::unique('pasajeros', 'identificacion')->ignore($pasajero->id),
            ],
            'telefono' => ['nullable', 'string', 'max:20'],
            'correo' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('pasajeros', 'correo')->ignore($pasajero->id),
            ],
        ]);

        $pasajero->update($datos);

        return redirect()
            ->route('pasajero.index')
            ->with('success', 'Información del pasajero actualizada correctamente.');
    }

    // Eliminar pasajero
    public function destroy(Pasajero $pasajero)
    {
        // No permitir eliminar pasajeros que tengan tiquetes asociados
        if ($pasajero->tickets()->exists()) {
            return redirect()
                ->route('pasajero.index')
                ->with('error', 'No se puede eliminar el pasajero porque tiene tiquetes asociados.');
        }

        $pasajero->delete();

        return redirect()
            ->route('pasajero.index')
            ->with('success', 'Pasajero eliminado correctamente.');
    }


}