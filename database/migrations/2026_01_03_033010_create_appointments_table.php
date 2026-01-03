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
            Schema::create('appointments', function (Blueprint $table) {
                $table->id();
                
                // Relación: Una cita pertenece a un Paciente
                $table->foreignId('patient_id')->constrained()->onDelete('cascade');
                
                // Relación: Una cita pertenece a un Usuario (Médico)
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                
                $table->dateTime('fecha_cita');
                $table->string('motivo');
                $table->string('estado')->default('pendiente'); // pendiente, atendida, cancelada
                
                $table->timestamps();
            });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
