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
        Schema::create('test_drive_ctas', function (Blueprint $table) {
            $table->id();
            $table->string('heading');
            $table->string('highlight_text')->nullable();
            $table->string('button_text')->default('Schedule A Test Drive');
            $table->string('button_url')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_drive_ctas');
    }
};
