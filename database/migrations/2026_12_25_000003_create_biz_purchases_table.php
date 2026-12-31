<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biz_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('biz_product_id')
                  ->constrained('biz_products')
                  ->restrictOnDelete(); // prevent deletion of a product that has purchase history
            $table->unsignedInteger('quantity');
            $table->decimal('unit_cost', 12, 2);
            $table->decimal('total_cost', 12, 2);           // stored for fast reporting (qty × unit_cost)
            $table->string('supplier')->nullable();
            $table->text('notes')->nullable();
            $table->date('purchased_at');
            $table->foreignId('logged_by')
                  ->constrained('users')
                  ->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biz_purchases');
    }
};
