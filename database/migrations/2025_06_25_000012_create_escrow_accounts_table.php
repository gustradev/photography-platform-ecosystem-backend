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
        Schema::create('escrow_accounts', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';

            $table->id();
            $table->char('escrow_reference', 16)->unique();
            $table->foreignId('booking_id')->unique()->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('photographer_id')->constrained('photographer_profiles')->cascadeOnDelete();
            $table->decimal('total_amount_idr', 12, 2);
            $table->decimal('held_amount_idr', 12, 2);
            $table->decimal('photographer_amount_idr', 12, 2);
            $table->decimal('platform_commission_idr', 10, 2);
            $table->decimal('hotel_referral_idr', 10, 2)->default(0);
            $table->enum('status', [
                'pending_deposit',
                'funds_locked',
                'pending_release',
                'releasing',
                'released',
                'refunding',
                'refunded',
                'disputed',
                'partially_paid',
                'cancelled',
            ])->default('pending_deposit');
            $table->timestamp('deposit_due_at')->nullable();
            $table->timestamp('funds_locked_at')->nullable();
            $table->timestamp('release_initiated_at')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->timestamp('dispute_opened_at')->nullable();
            $table->timestamp('payment_due_at')->nullable();
            $table->timestamp('auto_cancel_at')->nullable();
            $table->integer('release_after_days')->default(7);
            $table->boolean('auto_release_enabled')->default(true);
            $table->string('payment_gateway_txn_id', 255)->nullable();
            $table->string('payout_gateway_txn_id', 255)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('booking_id', 'esc_booking');
            $table->index('status', 'esc_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('escrow_accounts');
    }
};
