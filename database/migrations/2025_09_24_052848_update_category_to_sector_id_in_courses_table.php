<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Drop the old column
            $table->dropColumn('category');
            // Add the new foreign key column after 'duration'
            $table->foreignId('sector_id')->nullable()->after('duration')->constrained()->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // How to reverse the change
            $table->dropForeign(['sector_id']);
            $table->dropColumn('sector_id');
            $table->string('category')->nullable()->after('duration');
        });
    }
};