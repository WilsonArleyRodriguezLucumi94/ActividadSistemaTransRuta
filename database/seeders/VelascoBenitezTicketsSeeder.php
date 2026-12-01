<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Destino;
use App\Models\Ruta;
use App\Models\Vehiculo;
use App\Models\Viaje;
use App\Models\Pasajero;
use App\Models\Ticket;

// Código desarrollado por VelascoBenitez
class VelascoBenitezTicketsSeeder extends Seeder
{
    public function run(): void
    {
        $origen = Destino::firstOrCreate(
            ['ciudad' => 'Santander de Quilichao'],
            ['descripcion' => 'Terminal de transporte de Santander de Quilichao']
        );

        $destino = Destino::firstOrCreate(
            ['ciudad' => 'Cali'],
            ['descripcion' => 'Terminal de transportes de Cali']
        );

        $ruta = Ruta::firstOrCreate(
            ['origen_id' => $origen->id, 'destino_id' => $destino->id],
            ['distancia' => 45]
        );

        $vehiculo = Vehiculo::firstOrCreate(
            ['placa' => 'TRN-202'],
            ['tipo' => 'Buseta', 'capacidad' => 24, 'estado' => 'disponible']
        );

        $viaje = Viaje::firstOrCreate(
            [
                'ruta_id' => $ruta->id,
                'vehiculo_id' => $vehiculo->id,
                'fecha' => now()->addDay()->toDateString(),
                'hora' => '08:30:00',
            ],
            ['precio' => 14000]
        );

        $pasajerosData = [
            ['nombre' => 'Carlos Velasco', 'identificacion' => '1061700101', 'telefono' => '3101112233', 'correo' => 'carlos.velasco@correo.com'],
            ['nombre' => 'Laura Benítez', 'identificacion' => '1061700102', 'telefono' => '3102223344', 'correo' => 'laura.benitez@correo.com'],
            ['nombre' => 'Andrés Gómez', 'identificacion' => '1061700103', 'telefono' => '3103334455', 'correo' => 'andres.gomez@correo.com'],
            ['nombre' => 'Sofía Martínez', 'identificacion' => '1061700104', 'telefono' => '3104445566', 'correo' => 'sofia.martinez@correo.com'],
            ['nombre' => 'Julián Torres', 'identificacion' => '1061700105', 'telefono' => '3105556677', 'correo' => 'julian.torres@correo.com'],
        ];

        $estados = ['pagado', 'pendiente', 'cancelado', 'pagado', 'pendiente'];

        foreach ($pasajerosData as $index => $pData) {
            $pasajero = Pasajero::firstOrCreate(
                ['identificacion' => $pData['identificacion']],
                $pData
            );

            Ticket::firstOrCreate(
                [
                    'viaje_id' => $viaje->id,
                    'numero_asiento' => $index + 1,
                ],
                [
                    'pasajero_id' => $pasajero->id,
                    'estado' => $estados[$index],
                ]
            );
        }
    }
}