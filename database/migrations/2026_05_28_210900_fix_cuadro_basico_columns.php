<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up() {
        Schema::table('cuadro_basico', function (Blueprint $table) {
            if (!Schema::hasColumn('cuadro_basico', 'expiry_date')) {
                $table->date('expiry_date')->nullable()->after('stock');
            }
            if (!Schema::hasColumn('cuadro_basico', 'lote')) {
                $table->string('lote')->nullable()->after('expiry_date');
            }
            if (!Schema::hasColumn('cuadro_basico', 'supplier_id')) {
                $table->foreignId('supplier_id')->nullable()->after('lote')->constrained();
            }
        });
    }
    public function down() { /* No rollback needed for safe migration */ }
};
