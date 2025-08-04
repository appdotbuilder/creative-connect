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
        Schema::create('service_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained('provider_profiles')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('service_categories')->onDelete('cascade');
            $table->string('name');
            $table->text('description');
            $table->decimal('price', 10, 2);
            $table->integer('duration_hours');
            $table->integer('deliverables_count');
            $table->text('includes');
            $table->text('excludes')->nullable();
            $table->integer('revision_limit')->default(3);
            $table->integer('delivery_days');
            $table->json('add_ons')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('provider_id');
            $table->index('category_id');
            $table->index('price');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_packages');
    }
};