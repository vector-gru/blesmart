<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biz_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('biz_expense_category_id')
                  ->nullable()
                  ->constrained('biz_expense_categories')
                  ->nullOnDelete(); // keep expense record even if category is removed
            $table->string('description');
            $table->decimal('amount', 12, 2);
            $table->date('expense_date');
            $table->foreignId('logged_by')
                  ->constrained('users')
                  ->restrictOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biz_expenses');
    }
};
