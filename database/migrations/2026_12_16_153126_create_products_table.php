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
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Optional relations (uncomment or adjust if your tables exist)
            $table->foreignId('vendor_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();

            $table->string('product_name');
            $table->string('slug')->unique();
            $table->string('sku')->unique()->nullable();
            $table->string('brand')->nullable();

            // Media
            $table->string('thumbnail')->nullable();
            $table->json('gallery')->nullable();

            // Pricing & inventory
            $table->decimal('price', 10, 2);
            $table->decimal('discount_price', 10, 2)->nullable();
            $table->unsignedInteger('quantity')->default(0);
            $table->string('unit')->nullable(); // e.g., pcs, kg, set

            // Product attributes
            $table->string('color')->nullable();
            $table->string('size')->nullable();
            $table->decimal('weight', 8, 2)->nullable();

            // Descriptions & status
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->string('status')->default('active'); // active, inactive, out_of_stock
            $table->boolean('is_featured')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};