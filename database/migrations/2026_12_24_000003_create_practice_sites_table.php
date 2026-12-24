<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_sites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_program_id')->constrained('study_programs')->cascadeOnDelete();
            $table->string('name', 180);
            $table->string('slug', 200)->unique();
            $table->string('facility_type', 60);
            $table->string('accreditation_level', 60)->nullable();
            $table->string('city', 100);
            $table->text('address');
            $table->unsignedSmallInteger('student_capacity')->default(10);
            $table->string('mou_number', 100)->nullable();
            $table->date('mou_valid_until')->nullable();
            $table->string('clinical_units', 255)->nullable();
            $table->string('contact_person', 120)->nullable();
            $table->longText('description');
            $table->string('image_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['study_program_id', 'is_active']);
            $table->index('facility_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_sites');
    }
};
