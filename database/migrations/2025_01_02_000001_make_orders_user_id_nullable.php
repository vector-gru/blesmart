<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Change orders.user_id to nullable + SET NULL on delete.
 *
 * Previously the cascade deleted every order when a user was deleted —
 * losing business records. Now deleting a user preserves order history
 * with user_id set to NULL.
 *
 * Run on production:  php artisan migrate
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Drop the existing FK before changing the column
            $table->dropForeign(['user_id']);

            // Make the column nullable
            $table->unsignedBigInteger('user_id')->nullable()->change();

            // Re-add FK with SET NULL instead of CASCADE
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['user_id']);

            $table->unsignedBigInteger('user_id')->nullable(false)->change();

            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }
};
