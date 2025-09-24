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
        // In the up() method:
        Schema::create('waitlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('batch_id')->constrained()->onDelete('cascade');
            $table->timestamp('notified_at')->nullable(); // To track when an offer was sent
            $table->timestamp('expires_at')->nullable(); // When the offer to enroll expires
            $table->timestamps(); // Serves as the 'joined_at' timestamp for queue order

            $table->unique(['user_id', 'batch_id']); // A user can only be on the waitlist for a batch once
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waitlists');
    }
};
