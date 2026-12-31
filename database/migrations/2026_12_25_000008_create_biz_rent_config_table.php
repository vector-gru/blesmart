<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Single-row config table — only one rent agreement is active at a time.
        // Using a standard table (not a settings key-value) keeps column-level types intact.
        Schema::create('biz_rent_config', function (Blueprint $table) {
            $table->id();
            $table->decimal('monthly_amount', 12, 2);
            $table->date('start_date');
            $table->unsignedSmallInteger('total_months')->nullable(); // null = open-ended lease
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biz_rent_config');
    }
};
