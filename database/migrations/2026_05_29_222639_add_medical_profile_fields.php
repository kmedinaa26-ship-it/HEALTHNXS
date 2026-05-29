<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::table('staff', function (Blueprint $table) {
            // Agregar solo si NO existen para evitar el error de duplicados
            if (!Schema::hasColumn('staff', 'is_in_padron')) {
                $table->boolean('is_in_padron')->default(false)->after('is_verified');
            }
            if (!Schema::hasColumn('staff', 'level')) {
                $table->string('level')->default('General')->after('is_in_padron');
            }
            if (!Schema::hasColumn('staff', 'has_doctorate')) {
                $table->boolean('has_doctorate')->default(false)->after('level');
            }
            if (!Schema::hasColumn('staff', 'certifications_count')) {
                $table->integer('certifications_count')->default(0)->after('has_doctorate');
            }
        });
    }
    public function down() { }
};
