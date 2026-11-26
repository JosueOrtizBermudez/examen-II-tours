<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        
        Schema::create('items_reserva', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reserva_id')->constrained('reservas')->cascadeOnDelete();
            $table->foreignId('salida_id')->constrained('salidas')->restrictOnDelete();
            $table->unsignedInteger('cantidad_personas');
            $table->decimal('precio_unitario', 10, 2); // precio vigente al reservar
            $table->timestamps();

            $table->unique(['reserva_id', 'salida_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items_reserva');
    }
};
