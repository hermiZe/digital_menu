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

            // Link to owner (user)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Basic info
            $table->string('name');
            $table->string('slug')->unique(); // important for URLs
            $table->string('location');

            // Optional fields
            $table->text('description')->nullable();
            $table->string('logo')->nullable(); // image path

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
