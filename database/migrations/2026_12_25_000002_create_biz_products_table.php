<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biz_products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category')->nullable();         // free-text category (e.g. "Cables", "Batteries")
            $table->decimal('buying_price', 12, 2);         // unit cost when purchased from supplier
            $table->decimal('selling_price', 12, 2);        // unit price charged to customer
            $table->unsignedInteger('quantity')->default(0); // current stock on hand
            $table->unsignedInteger('low_stock_threshold')->default(5); // below this → yellow badge
            $table->string('image_path')->nullable();       // relative storage path
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->softDeletes();                          // preserve history when product is discontinued
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biz_products');
    }
};
