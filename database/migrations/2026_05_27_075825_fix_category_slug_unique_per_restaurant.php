<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // Remove the global unique constraint
            $table->dropUnique(['slug']);

            // Add a composite unique constraint — slug must be
            // unique only within the same restaurant
            $table->unique(['restaurant_id', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['restaurant_id', 'slug']);
            $table->unique(['slug']);
        });
    }
};
