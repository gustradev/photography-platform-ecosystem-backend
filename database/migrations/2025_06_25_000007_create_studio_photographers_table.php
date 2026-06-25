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
        Schema::create('studio_photographers', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';

            $table->id();
            $table->foreignId('studio_id')->constrained('studios')->cascadeOnDelete();
            $table->foreignId('photographer_id')->constrained('photographer_profiles')->cascadeOnDelete();
            $table->string('role_in_studio', 50)->nullable();
            $table->decimal('base_salary_idr', 10, 2)->nullable();
            $table->decimal('commission_percentage', 5, 2)->default(0.00);
            $table->boolean('is_available')->default(true);
            $table->timestamp('added_at')->useCurrent();

            $table->unique(['studio_id', 'photographer_id'], 'stp_uniq_studio_photographer');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('studio_photographers');
    }
};
