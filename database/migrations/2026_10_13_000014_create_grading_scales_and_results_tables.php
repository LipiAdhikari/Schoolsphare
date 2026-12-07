<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('grading_scales', function (Blueprint $table) {
            $table->id();
            $table->string('grade', 10); // A+, A, B+, B, C+, C, D, F
            $table->decimal('min_percentage', 5, 2); // e.g. 90.00
            $table->decimal('max_percentage', 5, 2); // e.g. 100.00
            $table->decimal('grade_point', 4, 2); // e.g. 4.00, 3.60, 3.20
            $table->string('remarks', 100)->nullable(); // Outstanding, Excellent, Fail
            $table->timestamps();

            $table->unique('grade');
        });

        Schema::create('exam_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_subject_id')->constrained('exam_subjects')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->decimal('marks_obtained', 8, 2)->nullable();
            $table->boolean('is_absent')->default(false);
            $table->string('grade', 10)->nullable();
            $table->decimal('grade_point', 4, 2)->nullable();
            $table->string('remarks', 255)->nullable();
            $table->timestamps();

            $table->unique(['exam_subject_id', 'student_id'], 'uniq_result_assessment_student');
            $table->index(['student_id', 'grade']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_results');
        Schema::dropIfExists('grading_scales');
    }
};
