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
        Schema::table('inventories', function (Blueprint $table) {
            $table->unsignedSmallInteger('year')->nullable()->after('name');
            $table->string('make')->nullable()->after('year');
            $table->string('model')->nullable()->after('make');

            $table->index('year');
            $table->index('make');
            $table->index('model');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventories', function (Blueprint $table) {
            $table->dropIndex(['year']);
            $table->dropIndex(['make']);
            $table->dropIndex(['model']);

            $table->dropColumn(['year', 'make', 'model']);
        });
    }
};
