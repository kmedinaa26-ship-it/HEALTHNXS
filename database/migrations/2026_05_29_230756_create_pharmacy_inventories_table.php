<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        if (!Schema::hasTable('pharmacy_inventories')) {
            Schema::create('pharmacy_inventories', function (Blueprint $table) {
                $table->id();
                $table->string('name'); // Nombre del medicamento/insumo
                $table->string('type'); // medicamento, insumo, equipo
                $table->string('active_ingredient')->nullable(); // Para sustitución inteligente
                $table->integer('stock')->default(0);
                $table->integer('min_stock')->default(10); // Punto de reorden
                $table->date('expiry_date')->nullable();
                $table->string('lote')->nullable();
                $table->decimal('cost', 10, 2)->default(0);
                $table->timestamps();
            });
        }
    }
    public function down() {}
};
