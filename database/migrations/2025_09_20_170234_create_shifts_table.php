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
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('shift_date');
            $table->enum('shift_type', ['morning', 'afternoon', 'evening', 'night']);
            $table->time('start_time');
            $table->time('end_time');
            $table->text('notes')->nullable();
            $table->enum('status', ['scheduled', 'completed', 'missed', 'cancelled'])->default('scheduled');
            $table->timestamps();

            // Indexes for better performance
            $table->index(['user_id', 'shift_date']);
            $table->index('shift_date');
            $table->index('shift_type');

            // Prevent duplicate shifts for same user on same date and time
            $table->unique(['user_id', 'shift_date', 'start_time'], 'unique_user_shift');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
