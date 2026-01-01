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
        Schema::create('restaurants', function (Blueprint $table) {
            $table->id();
            // Relationship: Owner (1-to-1 for ownership)
            $table->foreignId('owner_id')->unique()->constrained('users')->cascadeOnDelete();

            // Identity
            $table->string('name');
            $table->string('slug')->unique(); // SEO & URL friendly (e.g., app.com/menu/tasty-burger)

            // Branding & Configuration (Onboarding Data)
            $table->string('logo_path')->nullable();
            $table->string('primary_color')->default('#000000'); // Hex code
            $table->string('whatsapp_number')->nullable(); // Where orders are sent

            // Status Control (System Admin can ban a restaurant)
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restaurants');
    }
};
