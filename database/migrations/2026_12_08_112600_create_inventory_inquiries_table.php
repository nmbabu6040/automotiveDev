
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_inquiries', function (Blueprint $table) {
            $table->id();

            $table->foreignId('inventory_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('inquiry_type');
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();

            $table->date('preferred_date')->nullable();
            $table->decimal('offer_amount', 12, 2)->nullable();

            $table->longText('message')->nullable();

            $table->string('status')->default('pending');

            $table->timestamps();

            $table->index(['inventory_id', 'inquiry_type']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_inquiries');
    }
};
