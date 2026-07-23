<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('marks', function (Blueprint $table) {
            // Add missing columns if they don't exist
            if (!Schema::hasColumn('marks', 'division')) {
                $table->string('division')->nullable()->after('grade');
            }
            if (!Schema::hasColumn('marks', 'grade_point')) {
                $table->integer('grade_point')->nullable()->after('division');
            }
            if (!Schema::hasColumn('marks', 'remarks')) {
                $table->string('remarks')->nullable()->after('grade_point');
            }
            if (!Schema::hasColumn('marks', 'subject_score')) {
                $table->decimal('subject_score', 5, 2)->nullable()->after('academic_year_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('marks', function (Blueprint $table) {
            if (Schema::hasColumn('marks', 'division')) {
                $table->dropColumn('division');
            }
            if (Schema::hasColumn('marks', 'grade_point')) {
                $table->dropColumn('grade_point');
            }
            if (Schema::hasColumn('marks', 'remarks')) {
                $table->dropColumn('remarks');
            }
            if (Schema::hasColumn('marks', 'subject_score')) {
                $table->dropColumn('subject_score');
            }
        });
    }
};