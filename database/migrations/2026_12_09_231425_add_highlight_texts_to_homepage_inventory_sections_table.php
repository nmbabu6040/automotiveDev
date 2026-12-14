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
        Schema::table('homepage_inventory_sections', function (Blueprint $table) {
            $table->string('highlight_one')->nullable();
            $table->string('highlight_two')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('homepage_inventory_sections', function (Blueprint $table) {
            $table->dropColumn(['highlight_one', 'highlight_two']);
        });
    }
};
