<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biz_sales', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();          // e.g. SALE-20241225-0001
            $table->foreignId('logged_by')
                  ->constrained('users')
                  ->restrictOnDelete();
            $table->decimal('total_amount', 12, 2);         // sum of all items (denormalised for speed)
            $table->text('notes')->nullable();
            $table->datetime('sold_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biz_sales');
    }
};
