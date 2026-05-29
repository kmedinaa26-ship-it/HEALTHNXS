<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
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
    }
};
