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
        Schema::create('provider_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('business_name');
            $table->text('bio');
            $table->json('specializations');
            $table->string('location');
            $table->decimal('hourly_rate', 10, 2)->nullable();
            $table->integer('years_experience');
            $table->json('equipment')->nullable();
            $table->json('portfolio_images')->nullable();
            $table->string('website')->nullable();
            $table->string('instagram')->nullable();
            $table->string('portfolio_url')->nullable();
            $table->decimal('rating', 3, 2)->default(0);
            $table->integer('reviews_count')->default(0);
            $table->integer('jobs_completed')->default(0);
            $table->decimal('response_rate', 5, 2)->default(0);
            $table->string('response_time')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_available')->default(true);
            $table->enum('status', ['pending', 'approved', 'rejected', 'suspended'])->default('pending');
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('location');
            $table->index('rating');
            $table->index('is_verified');
            $table->index('is_available');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('provider_profiles');
    }
};