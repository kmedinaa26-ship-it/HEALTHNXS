<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        if (!Schema::hasColumn('staff', 'trust_score')) {
            Schema::table('staff', function (Blueprint $table) {
                $table->integer('trust_score')->default(20); // Inician en 20% (No confiable)
                $table->string('cedula_profesional')->nullable();
                $table->string('specialty')->nullable();
                $table->boolean('is_verified')->default(false);
            });
        }
        
        // Hacer specialty_id nullable si existe y causa problemas
        if (Schema::hasColumn('staff', 'specialty_id')) {
            \DB::statement('ALTER TABLE staff MODIFY specialty_id BIGINT UNSIGNED NULL');
        }
    }
    public function down() { }
};
