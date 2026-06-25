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
        Schema::table('users', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';

            $table->char('uuid', 36)->unique()->after('id');
            $table->enum('role', ['client', 'photographer', 'studio', 'hotel', 'admin', 'superadmin'])->default('client')->after('uuid');
            $table->enum('status', ['active', 'pending', 'suspended', 'banned', 'inactive'])->default('active')->after('role');
            $table->string('whatsapp_number', 20)->unique()->nullable()->after('status');
            $table->boolean('whatsapp_verified')->default(false)->after('whatsapp_number');
            $table->string('verification_code', 6)->nullable()->after('whatsapp_verified');
            $table->timestamp('verification_code_expires_at')->nullable()->after('verification_code');
            $table->string('full_name', 255)->after('verification_code_expires_at');
            $table->string('display_name', 255)->nullable()->after('full_name');
            $table->string('profile_photo_url', 500)->nullable()->after('display_name');
            $table->text('bio')->nullable()->after('profile_photo_url');
            $table->enum('language_preference', ['en', 'id'])->default('id')->after('bio');
            $table->enum('currency_preference', ['IDR', 'USD', 'EUR', 'AUD', 'SGD'])->default('IDR')->after('language_preference');
            $table->string('timezone', 50)->default('Asia/Makassar')->after('currency_preference');
            $table->timestamp('last_login_at')->nullable()->after('timezone');
            $table->string('last_login_ip', 45)->nullable()->after('last_login_at');

            $table->index('role', 'usr_role');
            $table->index('status', 'usr_status');
            $table->index('whatsapp_number', 'usr_whatsapp');
            $table->index('email', 'usr_email');
            $table->index('created_at', 'usr_created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('usr_created_at');
            $table->dropIndex('usr_email');
            $table->dropIndex('usr_whatsapp');
            $table->dropIndex('usr_status');
            $table->dropIndex('usr_role');

            $table->dropColumn([
                'uuid',
                'role',
                'status',
                'whatsapp_number',
                'whatsapp_verified',
                'verification_code',
                'verification_code_expires_at',
                'full_name',
                'display_name',
                'profile_photo_url',
                'bio',
                'language_preference',
                'currency_preference',
                'timezone',
                'last_login_at',
                'last_login_ip',
            ]);
        });
    }
};
