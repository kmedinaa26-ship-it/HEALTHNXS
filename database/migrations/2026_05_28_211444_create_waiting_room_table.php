<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        if (!Schema::hasTable('waiting_room')) {
            Schema::create('waiting_room', function (Blueprint $table) {
                $table->id();
                $table->foreignId('patient_id')->constrained();
                $table->text('reason');
                $table->enum('status', ['waiting', 'called'])->default('waiting');
                $table->timestamps();
            });
        }
    }
    public function down() {
        Schema::dropIfExists('waiting_room');
    }
};
