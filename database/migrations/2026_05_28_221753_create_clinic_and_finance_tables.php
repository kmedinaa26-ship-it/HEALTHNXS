<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        if (!Schema::hasTable('medical_records')) {
            Schema::create('medical_records', function (Blueprint $table) {
                $table->id();
                $table->foreignId('patient_id')->constrained();
                $table->foreignId('staff_id')->constrained();
                $table->string('specialty')->default('Oftalmología');
                $table->date('visit_date');
                $table->text('reason')->nullable();
                $table->text('physical_exploration')->nullable();
                $table->string('diagnosis_cie10')->nullable();
                $table->text('diagnosis_desc')->nullable();
                $table->text('prescription')->nullable();
                $table->json('antecedents')->nullable();
                $table->json('specialty_data')->nullable();
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('hospital_finances')) {
            Schema::create('hospital_finances', function (Blueprint $table) {
                $table->id();
                $table->string('concept');
                $table->string('type');
                $table->decimal('amount', 12, 2);
                $table->string('category');
                $table->string('status')->default('pending');
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('lab_studies')) {
            Schema::create('lab_studies', function (Blueprint $table) {
                $table->id();
                $table->foreignId('patient_id')->constrained();
                $table->string('study_name');
                $table->text('results')->nullable();
                $table->string('status')->default('pending');
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('imaging_studies')) {
            Schema::create('imaging_studies', function (Blueprint $table) {
                $table->id();
                $table->foreignId('patient_id')->constrained();
                $table->string('study_name');
                $table->text('results')->nullable();
                $table->string('status')->default('pending');
                $table->timestamps();
            });
        }
    }
    public function down() {
        Schema::dropIfExists('imaging_studies');
        Schema::dropIfExists('lab_studies');
        Schema::dropIfExists('hospital_finances');
        Schema::dropIfExists('medical_records');
    }
};
