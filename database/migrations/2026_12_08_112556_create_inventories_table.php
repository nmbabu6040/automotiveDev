
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();

            // Basic Information
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('stock_number')->unique();
            $table->string('vin_number')->nullable()->unique();

            // Description
            $table->string('short_description')->nullable();
            $table->longText('description')->nullable();

            // Pricing
            $table->decimal('price', 12, 2)->default(0);
            $table->decimal('sale_price', 12, 2)->nullable();

            // Vehicle Information
            $table->string('body_style')->nullable();
            $table->string('engine')->nullable();
            $table->string('transmission')->nullable();
            $table->string('drivetrain')->nullable();
            $table->string('exterior_color')->nullable();
            $table->string('interior_color')->nullable();

            // Specifications
            $table->unsignedInteger('mileage')->default(0);
            $table->unsignedTinyInteger('doors')->nullable();
            $table->unsignedTinyInteger('passengers')->nullable();
            $table->string('fuel_type')->nullable();
            $table->string('fuel_mileage')->nullable();
            $table->string('condition')->default('used');
            $table->string('owners')->nullable();
            $table->string('warranty')->nullable();

            // Fuel Efficiency
            $table->decimal('city_mpg', 8, 2)->nullable();
            $table->decimal('highway_mpg', 8, 2)->nullable();

            // Location
            $table->string('location')->nullable();
            $table->text('map_embed_url')->nullable();

            // Additional Information
            $table->longText('other_comments')->nullable();
            $table->string('brochure')->nullable();

            // Management
            $table->boolean('is_featured')->default(false);
            $table->boolean('status')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'is_featured']);
            $table->index('price');
            $table->index('condition');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
