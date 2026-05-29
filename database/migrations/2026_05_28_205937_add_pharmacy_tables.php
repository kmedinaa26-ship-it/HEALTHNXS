<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        if (!Schema::hasTable('suppliers')) {
            Schema::create('suppliers', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('contact')->nullable();
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('cuadro_basico')) {
            Schema::create('cuadro_basico', function (Blueprint $table) {
                $table->id();
                $table->string('nombre_medicamento');
                $table->string('sustancia_activa')->nullable();
                $table->integer('stock')->default(0);
                $table->decimal('costo_aprox', 8, 2)->default(0);
                $table->date('expiry_date')->nullable();
                $table->string('lote')->nullable();
                $table->foreignId('supplier_id')->nullable()->constrained();
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('stock_movements')) {
            Schema::create('stock_movements', function (Blueprint $table) {
                $table->id();
                $table->foreignId('cuadro_basico_id')->constrained();
                $table->string('type');
                $table->integer('quantity');
                $table->string('reference')->nullable();
                $table->timestamps();
            });
        }
    }
    public function down() {
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('cuadro_basico');
        Schema::dropIfExists('suppliers');
    }
};
