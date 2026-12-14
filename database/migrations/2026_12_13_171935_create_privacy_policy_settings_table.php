
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('privacy_policy_settings', function (Blueprint $table) {
            $table->id();

            $table->string('banner_title')->default('Privacy Policy');
            $table->text('banner_description')->nullable();

            $table->string('page_title')->default('Privacy Policy');
            $table->text('page_description')->nullable();

            $table->longText('content')->nullable();

            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('privacy_policy_settings');
    }
};
