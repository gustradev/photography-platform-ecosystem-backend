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
        Schema::create('notification_settings', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';

            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->boolean('channel_email')->default(true);
            $table->boolean('channel_whatsapp')->default(true);
            $table->boolean('channel_inapp')->default(true);
            $table->boolean('booking_new')->default(true);
            $table->boolean('booking_accepted')->default(true);
            $table->boolean('booking_delivered')->default(true);
            $table->boolean('payment_released')->default(true);
            $table->boolean('review_received')->default(true);
            $table->boolean('system_announcement')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_settings');
    }
};
