<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. CUADRO BÁSICO (Medicamentos obligatorios)
        Schema::create('cuadro_basico', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_medicamento');
            $table->string('sustancia_activa');
            $table->decimal('costo_aprox', 10, 2);
            $table->boolean('vigente')->default(true); // Corregido: agregado el nombre 'vigente'
            $table->integer('stock')->default(100);
            $table->timestamps();
        });

        // 2. PRESCRIPCIONES MÉDICAS (Jerarquía A, B, C)
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained();
            $table->foreignId('medico_c_id')->nullable()->constrained('staff'); // Quien sugiere
            $table->foreignId('medico_b_id')->nullable()->constrained('staff'); // Quien aprueba
            $table->foreignId('medico_a_id')->nullable()->constrained('staff'); // Quien firma
            $table->string('medicamento');
            $table->text('dosis');
            $table->enum('status', ['suggested', 'approved_b', 'signed_a', 'rejected', 'override_a'])->default('suggested');
            $table->boolean('in_cuadro_basico')->default(false);
            $table->text('ia_notes')->nullable(); // Lo que dice Python/IA
            $table->text('override_reason')->nullable(); // Por qué el Médico A ignora la alerta
            $table->timestamps();
        });

        // 3. ACCESOS IoT (Trazabilidad RFID)
        Schema::create('access_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained();
            $table->string('location'); // Quirófano, Farmacia, Almacén
            $table->enum('action', ['entry', 'exit'])->default('entry');
            $table->timestamp('access_time')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('access_logs');
        Schema::dropIfExists('prescriptions');
        Schema::dropIfExists('cuadro_basico');
    }
};
