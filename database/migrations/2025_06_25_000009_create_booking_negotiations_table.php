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
        Schema::create('booking_negotiations', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';

            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->enum('actor_type', ['client', 'photographer', 'studio', 'admin']);
            $table->unsignedBigInteger('actor_id');
            $table->enum('action', [
                'initial_offer',
                'counter_offer',
                'accept',
                'reject',
                'modify_terms',
                'status_update',
            ]);
            $table->decimal('offered_price_idr', 10, 2)->nullable();
            $table->decimal('price_idr', 10, 2)->nullable();
            $table->decimal('duration_offer', 3, 1)->nullable();
            $table->string('location_offer', 255)->nullable();
            $table->json('delivery_offer')->nullable();
            $table->text('message')->nullable();
            $table->text('internal_notes')->nullable();
            $table->json('terms_changed')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('responded_at')->useCurrent();

            $table->index('booking_id', 'bkn_booking');
            $table->index(['actor_type', 'actor_id'], 'bkn_actor');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_negotiations');
    }
};
