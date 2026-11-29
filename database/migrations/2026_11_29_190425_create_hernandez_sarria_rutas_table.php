<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hernandez_sarria_rutas', function (Blueprint $table) {
            $table->id();
            $table->string('ciudad_origen', 100);
            $table->string('ciudad_destino', 100);
            $table->decimal('distancia_km', 8, 2);
            $table->boolean('disponible')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hernandez_sarria_rutas');
    }
};