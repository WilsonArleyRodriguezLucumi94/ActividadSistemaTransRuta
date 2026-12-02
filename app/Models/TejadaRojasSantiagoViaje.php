<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TejadaRojasSantiagoViaje extends Model
{
    // Usa la tabla 'viajes' que ya creó la migración del proyecto
    protected $table = 'viajes';

    protected $fillable = ['ruta_id', 'vehiculo_id', 'fecha', 'hora', 'precio'];

    protected $casts = [
        'fecha' => 'date',
    ];

    // Un viaje pertenece a una ruta
    public function ruta(): BelongsTo
    {
        return $this->belongsTo(Ruta::class, 'ruta_id');
    }

    // Un viaje tiene asignado un vehículo
    public function vehiculo(): BelongsTo
    {
        return $this->belongsTo(Vehiculo::class, 'vehiculo_id');
    }
}