<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('item_id');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->text('comment');
            // Admin must approve before the comment is publicly visible.
            // The author always sees their own comment regardless of this flag.
            $table->boolean('is_approved')->default(false);
            $table->timestamps();

            // One comment per user per product — re-submitting edits the existing row
            $table->unique(['item_id', 'user_id']);

            $table->foreign('item_id')
                  ->references('item_id')
                  ->on('product')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_reviews');
    }
};
