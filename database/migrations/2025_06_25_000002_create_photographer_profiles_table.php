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
        Schema::create('photographer_profiles', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';

            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('studio_name', 255)->nullable();
            $table->integer('years_of_experience')->default(0);
            $table->json('specialties')->nullable();
            $table->json('equipment')->nullable();
            $table->string('base_location', 255);
            $table->decimal('latitude', 9, 6)->nullable();
            $table->decimal('longitude', 9, 6)->nullable();
            $table->decimal('base_price_idr', 10, 2)->nullable();
            $table->integer('total_projects')->default(0);
            $table->integer('total_reviews')->default(0);
            $table->decimal('avg_rating', 2, 1)->default(0.0);
            $table->decimal('response_rate_percentage', 5, 2)->default(100.0);
            $table->decimal('acceptance_rate_percentage', 5, 2)->default(0.0);
            $table->decimal('repeat_client_percentage', 5, 2)->default(0.0);
            $table->decimal('on_time_percentage', 5, 2)->default(100.0);
            $table->boolean('is_verified')->default(false);
            $table->text('verification_notes')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_available_for_booking')->default(true);
            $table->boolean('vacation_mode')->default(false);
            $table->json('blocked_dates')->nullable();
            $table->string('stripe_account_id', 255)->nullable();
            $table->boolean('stripe_charges_enabled')->default(false);
            $table->boolean('stripe_payouts_enabled')->default(false);
            $table->timestamps();

            $table->index('base_location', 'pfp_base_location');
            $table->index('avg_rating', 'pfp_rating');
            $table->index('is_available_for_booking', 'pfp_available');
            $table->index('is_verified', 'pfp_verified');
            // Spatial index for PostgreSQL (add in production migration if needed)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('photographer_profiles');
    }
};
