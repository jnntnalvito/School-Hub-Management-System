<?php

use App\Enums\GradeType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained()->cascadeOnDelete();
            $table->enum('type', GradeType::values());
            $table->decimal('score', 5, 2); // 0.00 - 100.00 (validated in the application layer)
            $table->unsignedTinyInteger('semester'); // 1 or 2
            $table->string('academic_year', 9);
            $table->date('graded_at')->nullable();
            $table->string('notes')->nullable();
            $table->timestamps();

            $table->index(['student_id', 'academic_year', 'semester']);
            $table->index(['subject_id', 'academic_year', 'semester']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
