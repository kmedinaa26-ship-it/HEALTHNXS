<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up() {
        // Indicaciones del Médico A al Médico B
        Schema::create('indications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_medico_id')->constrained('staff');
            $table->foreignId('to_medico_id')->constrained('staff');
            $table->foreignId('patient_id')->constrained();
            $table->text('message');
            $table->enum('priority', ['normal', 'urgente'])->default('normal');
            $table->boolean('read')->default(false);
            $table->timestamps();
        });

        // Derivaciones a otros hospitales
        Schema::create('referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained();
            $table->foreignId('medico_id')->constrained('staff');
            $table->string('hospital_destino');
            $table->enum('tipo_hospital', ['publico', 'privado']);
            $table->string('especialidad_requerida');
            $table->text('razon');
            $table->text('ficha_medica_resumen');
            $table->enum('status', ['pendiente', 'aceptada', 'rechazada'])->default('pendiente');
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('referrals');
        Schema::dropIfExists('indications');
    }
};
