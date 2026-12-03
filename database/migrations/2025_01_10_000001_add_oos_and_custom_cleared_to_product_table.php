<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product', function (Blueprint $table) {
            // Admin can explicitly mark a product as out of stock regardless of stock_quantity
            $table->boolean('is_out_of_stock')->default(false)->after('is_active');
            // Indicates the product has been officially customs cleared
            $table->boolean('is_custom_cleared')->default(false)->after('is_out_of_stock');
        });
    }

    public function down(): void
    {
        Schema::table('product', function (Blueprint $table) {
            $table->dropColumn(['is_out_of_stock', 'is_custom_cleared']);
        });
    }
};
