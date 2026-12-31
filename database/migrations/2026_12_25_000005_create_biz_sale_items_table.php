<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biz_sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('biz_sale_id')
                  ->constrained('biz_sales')
                  ->cascadeOnDelete(); // remove items when the parent sale is deleted
            $table->foreignId('biz_product_id')
                  ->constrained('biz_products')
                  ->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 12, 2);           // actual price charged (may differ from product's selling_price)
            $table->decimal('total_price', 12, 2);          // qty × unit_price
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biz_sale_items');
    }
};
