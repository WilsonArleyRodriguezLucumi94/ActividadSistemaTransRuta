<?php

namespace Tests\Feature;

use App\Models\Destino;
use App\Models\Ruta;
use App\Models\Vehiculo;
use App\Models\Viaje;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaavedraSarriaViajesTest extends TestCase
{
    use RefreshDatabase;

    public function test_saavedra_sarria_muestra_un_mensaje_si_no_hay_viajes(): void
    {
        $this->get('/saavedra_sarria/viajes')
            ->assertOk()
            ->assertSeeText('Todavía no hay viajes programados.');
    }

    public function test_saavedra_sarria_muestra_los_cinco_campos_ordenados_por_salida(): void
    {
        $cali = Destino::create(['ciudad' => 'Cali']);
        $popayan = Destino::create(['ciudad' => 'Popayán']);
        $ida = Ruta::create(['origen_id' => $cali->id, 'destino_id' => $popayan->id, 'distancia' => 140]);
        $regreso = Ruta::create(['origen_id' => $popayan->id, 'destino_id' => $cali->id, 'distancia' => 140]);
        $bus = Vehiculo::create(['placa' => 'RF1601', 'tipo' => 'Bus', 'capacidad' => 30]);

        foreach ([
            [$ida, '2027-02-04', '06:00:00', 30000],
            [$regreso, '2027-02-03', '14:00:00', 28000],
            [$ida, '2027-02-03', '08:15:00', 25500.50],
        ] as [$ruta, $fecha, $hora, $precio]) {
            Viaje::create(['ruta_id' => $ruta->id, 'vehiculo_id' => $bus->id,
                'fecha' => $fecha, 'hora' => $hora, 'precio' => $precio]);
        }

        $this->get(route('saavedra_sarria.viajes.consultar'))
            ->assertOk()
            ->assertSeeTextInOrder(['Origen', 'Destino', 'Fecha', 'Hora', 'Precio (COP)',
                'Cali', 'Popayán', '03/02/2027', '08:15', '$ 25.500,50',
                'Popayán', 'Cali', '03/02/2027', '14:00', '$ 28.000,00',
                'Cali', 'Popayán', '04/02/2027', '06:00', '$ 30.000,00'])
            ->assertDontSeeText('Todavía no hay viajes programados.');
    }
}
