<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up() {
        // 1. Agregar columna 'role' a staff si no existe
        if (!Schema::hasColumn('staff', 'role')) {
            Schema::table('staff', function (Blueprint $table) {
                $table->string('role', 50)->nullable()->after('user_id');
            });
        }

        // 2. Actualizar los roles de los médicos existentes
        DB::table('staff')->where('id', 2)->update(['role' => 'medico_b']);
        DB::table('staff')->where('id', 3)->update(['role' => 'medico_c']);

        // 3. Crear tabla 'referrals' si no existe
        if (!Schema::hasTable('referrals')) {
            Schema::create('referrals', function (Blueprint $table) {
                $table->id();
                $table->foreignId('patient_id')->constrained();
                $table->foreignId('from_staff_id')->constrained('staff');
                $table->foreignId('to_staff_id')->constrained('staff');
                $table->text('reason');
                $table->string('status', 50)->default('pending');
                $table->timestamps();
            });
        }
    }

    public function down() {
        Schema::dropIfExists('referrals');
        if (Schema::hasColumn('staff', 'role')) {
            Schema::table('staff', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }
    }
};
