<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('batches', function (Blueprint $table) {
            $table->string('schedule_type')->default('date_range')->after('name');
            $table->date('start_date')->nullable()->change();
            $table->date('end_date')->nullable()->change();
        });
    }
    public function down(): void {
        Schema::table('batches', function (Blueprint $table) {
            $table->dropColumn('schedule_type');
            $table->date('start_date')->nullable(false)->change();
            $table->date('end_date')->nullable(false)->change();
        });
    }
};