<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        if (!Schema::hasTable('patients')) {
            Schema::create('patients', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('curp')->nullable();
                $table->integer('age');
                $table->string('gender');
                $table->string('status')->default('waiting'); // waiting, hospitalized, discharged, critical
                $table->string('diagnosis')->nullable();
                $table->string('allergies')->nullable();
                $table->timestamps();
            });
        }
    }
    public function down() {}
};
