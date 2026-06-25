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
        Schema::create('hotel_referral_payouts', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';

            $table->id();
            $table->foreignId('hotel_referral_id')->constrained('hotel_referrals')->cascadeOnDelete();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->decimal('amount_idr', 10, 2);
            $table->enum('status', ['pending', 'processing', 'completed', 'failed', 'cancelled']);
            $table->enum('payout_method', ['bank_transfer', 'ewallet']);
            $table->string('payout_reference', 255)->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->index('hotel_referral_id', 'htp_hotel');
            $table->index('booking_id', 'htp_booking');
            $table->index('status', 'htp_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotel_referral_payouts');
    }
};
