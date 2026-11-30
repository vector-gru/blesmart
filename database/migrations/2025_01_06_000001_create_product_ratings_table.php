<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_ratings', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('item_id');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->tinyInteger('rating'); // 1–5

            // One rating per user per product; re-submitting updates the existing row
            $table->unique(['item_id', 'user_id']);

            $table->timestamps();

            $table->foreign('item_id')
                  ->references('item_id')
                  ->on('product')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_ratings');
    }
};
