<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * "schedules" doubles as the teaching assignment table (teacher + class + subject).
 * Every role-based filter asks "does this teacher teach this class / subject?",
 * so give those lookups a dedicated index.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->index(['teacher_id', 'class_id', 'subject_id'], 'schedules_teacher_class_subject_index');
            $table->index(['class_id', 'subject_id'], 'schedules_class_subject_index');
        });
    }

    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropIndex('schedules_teacher_class_subject_index');
            $table->dropIndex('schedules_class_subject_index');
        });
    }
};
