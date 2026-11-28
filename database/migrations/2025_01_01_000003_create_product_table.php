<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product', function (Blueprint $table) {
            $table->increments('item_id');
            $table->string('item_brand');
            $table->string('item_name');
            $table->decimal('item_price', 10, 2);
            $table->decimal('old_price', 10, 2)->nullable();
            $table->string('item_image')->nullable(); // legacy single-image field
            $table->enum('currency', ['XAF', 'USD'])->default('XAF');
            $table->text('item_description')->nullable();
            $table->integer('stock_quantity')->default(0);
            $table->boolean('is_top_sale')->default(false);
            $table->boolean('is_special_price')->default(false);
            $table->boolean('is_new_arrival')->default(false);
            $table->boolean('is_fairly_used')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamp('item_register')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product');
    }
};
