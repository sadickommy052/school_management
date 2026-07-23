<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('marks', function (Blueprint $table) {
            // Add subject_score column
            if (!Schema::hasColumn('marks', 'subject_score')) {
                $table->decimal('subject_score', 5, 2)->nullable()->after('academic_year_id');
            }
            
            // Make old columns nullable (CA, Mid, End are not used in O-Level)
            $table->decimal('continuous_assessment', 5, 2)->nullable()->change();
            $table->decimal('mid_term_exam', 5, 2)->nullable()->change();
            $table->decimal('end_term_exam', 5, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('marks', function (Blueprint $table) {
            if (Schema::hasColumn('marks', 'subject_score')) {
                $table->dropColumn('subject_score');
            }
        });
    }
};