<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('specialties', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // Cambiamos de enum a string para aceptar Enfermera, Secretaria, etc.
            $table->string('level')->default('C'); 
            $table->foreignId('specialty_id')->constrained();
            $table->timestamps();
        });

        Schema::create('beds', function (Blueprint $table) {
            $table->id();
            $table->string('room_number');
            $table->string('bed_number');
            $table->enum('status', ['available', 'occupied', 'maintenance'])->default('available');
            $table->timestamps();
        });

        Schema::create('insurances', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('cost', 10, 2);
            $table->timestamps();
        });

        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('status', ['hospitalized', 'outpatient', 'discharged'])->default('outpatient');
            $table->foreignId('bed_id')->nullable()->constrained();
            $table->foreignId('insurance_id')->nullable()->constrained();
            $table->timestamps();
        });

        Schema::create('datasets', function (Blueprint $table) {
            $table->id();
            $table->string('filename');
            $table->string('path');
            $table->enum('status', ['uploaded', 'processing', 'cleaned', 'ready'])->default('uploaded');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('patients');
        Schema::dropIfExists('services');
        Schema::dropIfExists('insurances');
        Schema::dropIfExists('beds');
        Schema::dropIfExists('staff');
        Schema::dropIfExists('specialties');
        Schema::dropIfExists('datasets');
    }
};
