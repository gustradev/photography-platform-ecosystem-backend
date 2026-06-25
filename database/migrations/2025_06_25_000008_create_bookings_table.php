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
        Schema::create('bookings', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';

            $table->id();
            $table->char('booking_reference', 10)->unique();
            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('photographer_id')->nullable()->constrained('photographer_profiles')->nullOnDelete();
            $table->foreignId('studio_id')->nullable()->constrained('studios')->nullOnDelete();
            $table->foreignId('assigned_photographer_id')->nullable()->constrained('photographer_profiles')->nullOnDelete();
            $table->text('shoot_location');
            $table->decimal('latitude', 9, 6)->nullable();
            $table->decimal('longitude', 9, 6)->nullable();
            $table->string('accommodation_hotel', 255)->nullable();
            $table->date('shoot_date');
            $table->time('shoot_time_start')->nullable();
            $table->time('shoot_time_end')->nullable();
            $table->string('time_display', 50)->nullable();
            $table->decimal('duration_hours', 3, 1)->default(2.0);
            $table->enum('event_type', ['wedding', 'honeymoon', 'vacation', 'family', 'couple', 'proposal', 'corporate', 'other']);
            $table->string('event_type_other', 100)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('package_id')->nullable()->constrained('packages')->nullOnDelete();
            $table->string('selected_package_name', 255)->nullable();
            $table->decimal('base_price_idr', 10, 2);
            $table->decimal('travel_fee_idr', 10, 2)->default(0);
            $table->json('special_fees_idr')->nullable();
            $table->decimal('total_price_idr', 10, 2);
            $table->enum('currency_agreed', ['IDR', 'USD', 'EUR', 'AUD', 'SGD'])->default('IDR');
            $table->decimal('exchange_rate_idr', 10, 4)->default(16000);
            $table->enum('price_mode', ['package', 'custom'])->default('package');
            $table->decimal('custom_budget_offer_idr', 10, 2)->nullable();
            $table->decimal('client_initial_offer_idr', 10, 2)->nullable();
            $table->enum('status', [
                'pending_photographer',
                'pending_client',
                'agreement_reached',
                'confirmed',
                'escrow_locked',
                'in_progress',
                'delivered',
                'under_review',
                'completed',
                'cancelled_client',
                'cancelled_photographer',
                'cancelled_admin',
                'disputed',
                'refunded',
                'expired',
            ])->default('pending_photographer');
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('cancellation_policy', 100)->nullable();
            $table->integer('negotiation_rounds')->default(0);
            $table->json('negotiation_history')->nullable();
            $table->decimal('final_agreed_price_idr', 10, 2)->nullable();
            $table->timestamp('offer_expires_at')->nullable();
            $table->enum('source', ['direct', 'hotel_referral', 'studio_dispatch', 'other'])->default('direct');
            $table->foreignId('hotel_referral_id')->nullable()->constrained('hotel_referrals')->nullOnDelete();
            $table->string('utm_source', 100)->nullable();
            $table->string('utm_medium', 100)->nullable();
            $table->string('utm_campaign', 100)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('client_id', 'bk_client');
            $table->index('photographer_id', 'bk_photographer');
            $table->index('studio_id', 'bk_studio');
            $table->index('status', 'bk_status');
            $table->index('shoot_date', 'bk_shoot_date');
            $table->index('source', 'bk_source');
            $table->index('booking_reference', 'bk_reference');
            $table->index('created_at', 'bk_created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
