<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::create('urbina_cantoni_viajes', function (Blueprint $table) {
            $table->id();
            $table->string('origen');
            $table->string('destino');
            $table->string('vehiculo');
            $table->date('fecha');
            $table->time('hora');
            $table->decimal('precio', 10, 2);
            $table->timestamps();
        });
    }

   
    public function down(): void
    {
        Schema::dropIfExists('urbina_cantoni_viajes');
    }
};