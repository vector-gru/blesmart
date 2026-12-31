<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biz_rent_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('month');           // 1–12
            $table->decimal('amount_paid', 12, 2);
            $table->date('paid_at');
            $table->text('notes')->nullable();
            $table->foreignId('logged_by')
                  ->constrained('users')
                  ->restrictOnDelete();
            $table->timestamps();

            // Only one record per calendar month
            $table->unique(['year', 'month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biz_rent_payments');
    }
};
