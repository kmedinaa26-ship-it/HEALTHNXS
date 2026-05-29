<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::table('staff', function (Blueprint $table) {
            if (!Schema::hasColumn('staff', 'curp')) { $table->string('curp')->nullable(); }
            if (!Schema::hasColumn('staff', 'rfc')) { $table->string('rfc')->nullable(); }
            if (!Schema::hasColumn('staff', 'university')) { $table->string('university')->nullable(); }
            if (!Schema::hasColumn('staff', 'experience_years')) { $table->integer('experience_years')->default(0); }
            if (!Schema::hasColumn('staff', 'status')) { $table->string('status')->default('pending'); } // pending, validated, rejected
            if (!Schema::hasColumn('staff', 'assigned_department')) { $table->string('assigned_department')->nullable(); } // Medico A, Farmacia, UCI
            if (!Schema::hasColumn('staff', 'documents_verified')) { $table->boolean('documents_verified')->default(false); }
        });
    }
    public function down() {}
};
