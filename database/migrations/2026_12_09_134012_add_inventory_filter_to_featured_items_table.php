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
        Schema::table('featured_items', function (Blueprint $table) {
            $table->string('filter_type')->nullable()->after('detail_url');
            $table->string('filter_value')->nullable()->after('filter_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('featured_items', function (Blueprint $table) {
            $table->dropColumn(['filter_type', 'filter_value']);
        });
    }
};
