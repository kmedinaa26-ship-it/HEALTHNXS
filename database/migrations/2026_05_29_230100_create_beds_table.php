<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        if (!Schema::hasTable('beds')) {
            Schema::create('beds', function (Blueprint $table) {
                $table->id();
                $table->string('code'); // EJ: UCI-01, P1-03
                $table->string('floor'); // Piso 1, Piso 2
                $table->string('zone'); // UCI, Urgencias, General
                $table->string('status')->default('free'); // free, reserved, occupied, maintenance
                $table->foreignId('patient_id')->nullable();
                $table->string('priority_level')->nullable(); // Critico, Estable
                $table->timestamps();
            });
        }
    }
    public function down() {}
};
