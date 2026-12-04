<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitor_logs', function (Blueprint $table) {
            $table->id();

            // User identity
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->string('session_id', 64)->nullable(); // SHA-256 of the raw session token
            $table->string('ip_address', 45)->nullable();   // supports IPv6

            // Device / browser info (raw + parsed)
            $table->text('user_agent')->nullable();
            $table->string('browser', 60)->nullable();
            $table->string('browser_version', 25)->nullable();
            $table->string('os', 60)->nullable();
            $table->enum('device_type', ['desktop', 'mobile', 'tablet', 'bot', 'unknown'])
                  ->default('unknown');

            // Page info
            $table->string('url', 1000)->nullable();
            $table->string('path', 500)->nullable();
            $table->string('referer', 1000)->nullable();

            // Event classification
            $table->string('event_type', 30)->default('page_view');
            // event_type values: home_view, shop_view, product_view, cart_view, page_view

            // Product reference (nullable — only set for product_view events)
            // Uses item_id PK of the product table, so no FK constraint here
            $table->unsignedBigInteger('product_id')->nullable();

            $table->timestamp('created_at')->useCurrent();

            // ── Indexes ──────────────────────────────────────────────────────
            $table->index('created_at');
            $table->index('user_id');
            $table->index('ip_address');
            $table->index('device_type');
            $table->index('event_type');
            $table->index('product_id');
            $table->index('browser');
            $table->index('os');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitor_logs');
    }
};
