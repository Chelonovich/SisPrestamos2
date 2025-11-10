<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('prestamos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipo_id')->constrained('equipos');
            $table->foreignId('usuario_id')->constrained('users'); // Asume que tienes una tabla 'users'
            $table->dateTime('fecha_prestamo');
            $table->dateTime('fecha_devolucion_programada');
            $table->dateTime('fecha_devolucion_real')->nullable();
            $table->enum('estado', ['activo', 'devuelto', 'atrasado'])->default('activo');
            $table->string('google_event_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};
