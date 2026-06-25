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
        Schema::create('messages', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';

            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->unsignedBigInteger('sender_id');
            $table->enum('sender_type', ['client', 'photographer', 'studio', 'admin']);
            $table->text('content');
            $table->json('attachment_urls')->nullable();
            $table->boolean('content_scanned')->default(false);
            $table->json('scan_result')->nullable();
            $table->boolean('contains_pii')->default(false);
            $table->boolean('contains_external_ref')->default(false);
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->boolean('is_deleted')->default(false);
            $table->boolean('is_system_message')->default(false);
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->index('booking_id', 'msg_booking');
            $table->index(['booking_id', 'created_at'], 'msg_conversation');
            $table->index('is_read', 'msg_read');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
