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
        Schema::create('deliverables', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';

            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('photographer_id')->constrained('photographer_profiles')->cascadeOnDelete();
            $table->enum('type', ['upload', 'zip', 'cloud_link', 'offline']);
            $table->json('files');
            $table->text('cloud_url')->nullable();
            $table->string('offline_proof_url', 500)->nullable();
            $table->text('offline_proof_description')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();

            $table->index('booking_id', 'dlv_booking');
            $table->index('photographer_id', 'dlv_photographer');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliverables');
    }
};
