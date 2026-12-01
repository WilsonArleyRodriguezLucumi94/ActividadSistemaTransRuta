<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VehiculoController extends Controller
{
    // Mostrar todos los vehículos
    public function index()
    {
        $vehiculos = Vehiculo::orderBy('id', 'desc')->get();

        return view('vehiculo.index', compact('vehiculos'));
    }

    // Mostrar formulario de registro
    public function create()
    {
        return view('vehiculo.create');
    }

    // Guardar un nuevo vehículo
    public function store(Request $request)
    {
        $datos = $request->validate([
            'placa' => ['required', 'string', 'max:20', 'unique:vehiculos,placa'],
            'tipo' => ['required', 'string', 'max:100'],
            'capacidad' => ['required', 'integer', 'min:1'],
            'estado' => ['required', Rule::in(['disponible', 'mantenimiento'])],
        ]);

        Vehiculo::create($datos);

        return redirect()
            ->route('vehiculo.index')
            ->with('success', 'Vehículo registrado correctamente.');
    }

    // Mostrar formulario de edición
    public function edit(Vehiculo $vehiculo)
    {
        return view('vehiculo.edit', compact('vehiculo'));
    }

    // Actualizar información del vehículo
    public function update(Request $request, Vehiculo $vehiculo)
    {
        $datos = $request->validate([
            'placa' => [
                'required',
                'string',
                'max:20',
                Rule::unique('vehiculos', 'placa')->ignore($vehiculo->id),
            ],
            'tipo' => ['required', 'string', 'max:100'],
            'capacidad' => ['required', 'integer', 'min:1'],
            'estado' => ['required', Rule::in(['disponible', 'mantenimiento'])],
        ]);

        $vehiculo->update($datos);

        return redirect()
            ->route('vehiculo.index')
            ->with('success', 'Vehículo actualizado correctamente.');
    }

    // Eliminar vehículo
    public function destroy(Vehiculo $vehiculo)
    {
        if ($vehiculo->viajes()->exists()) {
            return redirect()
                ->route('vehiculo.index')
                ->with('error', 'No se puede eliminar el vehículo porque tiene viajes asociados.');
        }

        $vehiculo->delete();

        return redirect()
            ->route('vehiculo.index')
            ->with('success', 'Vehículo eliminado correctamente.');
    }
}
