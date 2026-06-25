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
        Schema::create('packages', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';

            $table->id();
            $table->foreignId('photographer_id')->constrained('photographer_profiles')->cascadeOnDelete();
            $table->string('name', 255);
            $table->string('slug', 255)->nullable();
            $table->text('description')->nullable();
            $table->json('highlights')->nullable();
            $table->decimal('price_idr', 10, 2);
            $table->decimal('price_usd', 8, 2)->nullable();
            $table->boolean('is_negotiable')->default(true);
            $table->decimal('min_price_idr', 10, 2)->nullable();
            $table->decimal('duration_hours', 3, 1)->default(2.0);
            $table->string('duration_display', 50)->nullable();
            $table->json('includes')->nullable();
            $table->json('exclusions')->nullable();
            $table->boolean('is_bestseller')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->integer('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->string('cover_image_url', 500)->nullable();
            $table->json('gallery_images')->nullable();
            $table->string('meta_title', 255)->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_keywords', 500)->nullable();
            $table->timestamps();

            $table->index('photographer_id', 'pkg_photographer');
            $table->index('is_active', 'pkg_active');
            $table->index('is_featured', 'pkg_featured');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
