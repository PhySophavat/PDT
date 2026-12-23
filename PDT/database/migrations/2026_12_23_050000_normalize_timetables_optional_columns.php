<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('timetables')) {
            return;
        }

        Schema::table('timetables', function (Blueprint $table) {
            if (Schema::hasColumn('timetables', 'teacher_id')) {
                $table->unsignedBigInteger('teacher_id')->nullable()->change();
            }
            if (Schema::hasColumn('timetables', 'course_subject_id')) {
                $table->unsignedBigInteger('course_subject_id')->nullable()->change();
            }
            if (Schema::hasColumn('timetables', 'room_number')) {
                $table->string('room_number')->nullable()->change();
            }
            if (Schema::hasColumn('timetables', 'day_of_week')) {
                // Force a text column so Khmer (UTF-8) values are never rejected by an ENUM.
                $table->string('day_of_week')->change();
            }
        });
    }

    public function down(): void
    {
        // Intentionally left empty: enforcing nullable/text is the safe target state.
    }
};