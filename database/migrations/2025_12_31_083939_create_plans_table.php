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
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "Basic Menu", "Full Package"
            $table->string('slug')->unique();

            // Pricing logic
            $table->decimal('price_monthly', 10, 2);
            $table->decimal('price_yearly', 10, 2);

            // Feature Toggles (JSON allows flexibility without schema changes)
            // Example: {"whatsapp_ordering": true, "max_tables": 50}
            $table->json('features');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
