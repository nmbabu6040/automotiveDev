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
        Schema::create('homepage_inventory_sections', function (Blueprint $table) {
            $table->id();
            $table->string('heading')->default('WELCOME');
            $table->string('sub_heading')->nullable();
            $table->text('description_one')->nullable();
            $table->text('description_two')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homepage_inventory_sections');
    }
};
