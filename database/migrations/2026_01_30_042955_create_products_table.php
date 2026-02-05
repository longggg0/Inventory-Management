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

        // This line links the product to the category table
        $table->foreignId('category_id')->constrained()->onDelete('cascade');

        $table->string('name');              // e.g., "iPhone 15"
        $table->string('product_code');      // e.g., "IPH-15-BLU"
        $table->decimal('price', 10, 2);     // e.g., 999.99
        $table->integer('stock_quantity');   // e.g., 50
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
