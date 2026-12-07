<?php

namespace Tests\Feature;

use App\Models\Pasajero;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CarabaliYeriPasajerosTest extends TestCase
{
    use RefreshDatabase;

    private function crearPasajeros(): void
    {
        Pasajero::create([
            'nombre' => 'Maria Lopez',
            'identificacion' => '1002345678',
            'telefono' => '3112345678',
            'correo' => 'maria@gmail.com',
        ]);

        Pasajero::create([
            'nombre' => 'Carlos Perez',
            'identificacion' => '1001234567',
            'telefono' => '3101234567',
            'correo' => 'carlos@gmail.com',
        ]);
    }

    public function test_busca_pasajeros_por_nombre(): void
    {
        $this->crearPasajeros();

        $this->get(route('carabali_lucumi.pasajeros.buscar', ['buscar' => 'maria']))
            ->assertOk()
            ->assertSee('Maria Lopez')
            ->assertDontSee('Carlos Perez');
    }

    public function test_busca_pasajeros_por_identificacion(): void
    {
        $this->crearPasajeros();

        $this->get(route('carabali_lucumi.pasajeros.buscar', ['buscar' => '1001234567']))
            ->assertOk()
            ->assertSee('Carlos Perez')
            ->assertDontSee('Maria Lopez');
    }

    public function test_busqueda_por_nombre_ignora_tildes_y_mayusculas(): void
    {
        Pasajero::create([
            'nombre' => 'María Fernanda López',
            'identificacion' => '1009999999',
        ]);

        $this->get(route('carabali_lucumi.pasajeros.buscar', ['buscar' => 'MARIA']))
            ->assertOk()
            ->assertSee('María Fernanda López');
    }
}