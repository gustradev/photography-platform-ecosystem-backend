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
        Schema::create('hotel_referrals', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';

            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('hotel_name', 255);
            $table->text('address')->nullable();
            $table->string('contact_person', 255)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('npwp', 50)->nullable();
            $table->string('bank_name', 100)->nullable();
            $table->string('bank_account_number', 50)->nullable();
            $table->string('bank_account_name', 255)->nullable();
            $table->string('unique_referral_code', 50)->unique();
            $table->decimal('commission_rate', 5, 2)->default(5.00);
            $table->enum('status', ['active', 'inactive', 'pending']);
            $table->integer('total_referrals')->default(0);
            $table->decimal('total_payout', 12, 2)->default(0);
            $table->timestamps();

            $table->index('user_id', 'htt_user');
            $table->index('unique_referral_code', 'htt_referral_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotel_referrals');
    }
};
