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
        Schema::create('transactions', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';

            $table->id();
            $table->char('transaction_uuid', 36)->unique();
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('escrow_account_id')->nullable()->constrained('escrow_accounts')->nullOnDelete();
            $table->enum('type', [
                'escrow_deposit',
                'escrow_release',
                'commission',
                'refund',
                'payout',
                'hotel_referral',
                'dispute_refund',
                'partial_refund',
                'platform_fee',
                'adjustment',
            ]);
            $table->decimal('amount_idr', 12, 2);
            $table->enum('currency', ['IDR', 'USD'])->default('IDR');
            $table->decimal('exchange_rate', 10, 4)->default(16000);
            $table->enum('payment_method', [
                'midtrans',
                'doku',
                'xendit',
                'stripe',
                'bank_transfer',
                'ewallet',
            ])->nullable();
            $table->string('payment_gateway_ref', 255)->nullable();
            $table->enum('payment_status', [
                'pending',
                'processing',
                'completed',
                'failed',
                'refunded',
                'cancelled',
            ])->default('pending');
            $table->decimal('balance_before_idr', 12, 2)->nullable();
            $table->decimal('balance_after_idr', 12, 2)->nullable();
            $table->text('description')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('initiated_at')->useCurrent();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('failed_at')->nullable();

            $table->index('booking_id', 'txn_booking');
            $table->index('user_id', 'txn_user');
            $table->index('escrow_account_id', 'txn_escrow');
            $table->index('type', 'txn_type');
            $table->index('payment_status', 'txn_status');
            $table->index('completed_at', 'txn_completed');
            $table->index('initiated_at', 'txn_created');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
