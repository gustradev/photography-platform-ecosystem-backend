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
        Schema::create('calendar_entries', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';

            $table->id();
            $table->foreignId('photographer_id')->constrained('photographer_profiles')->cascadeOnDelete();
            $table->date('date');
            $table->enum('slot', ['morning', 'afternoon', 'evening', 'night']);
            $table->enum('status', ['available', 'booked', 'blocked', 'pending', 'vacation'])->default('available');
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
            $table->string('notes', 500)->nullable();
            $table->timestamps();

            $table->unique(['photographer_id', 'date', 'slot'], 'cal_uniq_slot');
            $table->index(['photographer_id', 'date'], 'cal_photographer_date');
            $table->index(['date', 'status'], 'cal_date_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calendar_entries');
    }
};
