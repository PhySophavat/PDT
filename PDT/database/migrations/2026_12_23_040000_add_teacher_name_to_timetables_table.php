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
            if (! Schema::hasColumn('timetables', 'teacher_name')) {
                $table->string('teacher_name')->nullable();
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('timetables')) {
            return;
        }

        Schema::table('timetables', function (Blueprint $table) {
            if (Schema::hasColumn('timetables', 'teacher_name')) {
                $table->dropColumn('teacher_name');
            }
        });
    }
};