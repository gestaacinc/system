<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Add new columns after the 'description' column
            $table->string('course_type')->default('custom')->after('description'); // 'tesda' or 'custom'
            $table->string('tesda_program_type')->nullable()->after('course_type'); // 'cs' or 'tr'
            $table->string('qualification')->nullable()->after('tesda_program_type');
            $table->string('level')->nullable()->after('qualification');
            $table->string('duration')->nullable()->after('level');
            $table->string('category')->nullable()->after('duration');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Define how to reverse the changes
            $table->dropColumn([
                'course_type',
                'tesda_program_type',
                'qualification',
                'level',
                'duration',
                'category',
            ]);
        });
    }
};