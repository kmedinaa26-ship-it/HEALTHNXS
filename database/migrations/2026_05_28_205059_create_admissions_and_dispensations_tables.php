<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up() {
        Schema::create('admissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained();
            $table->foreignId('bed_id')->nullable()->constrained();
            $table->foreignId('staff_id')->constrained(); // Recepcionista
            $table->foreignId('assigned_doctor_id')->nullable()->constrained('staff'); // Médico asignado
            $table->text('reason')->nullable();
            $table->enum('status', ['waiting', 'admitted', 'discharged'])->default('waiting');
            $table->timestamps();
        });

        Schema::create('dispensations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescription_id')->constrained();
            $table->foreignId('staff_id')->constrained(); // Farmacéutico
            $table->enum('status', ['dispensed', 'partial'])->default('dispensed');
            $table->timestamps();
        });
    }
    public function down() {
        Schema::dropIfExists('dispensations');
        Schema::dropIfExists('admissions');
    }
};
