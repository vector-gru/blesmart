<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('push_subscriptions', function (Blueprint $table) {
            $table->id();

            // null for anonymous visitors, FK for registered users
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();

            // The browser-issued push endpoint URL (globally unique per browser+device+site)
            $table->text('endpoint');

            // ECDH public key and auth secret from the PushSubscription.getKey() calls
            $table->string('public_key', 200)->nullable();
            $table->string('auth_token', 100)->nullable();

            // 'aesgcm' (older) or 'aes128gcm' (modern default)
            $table->string('content_encoding', 20)->default('aes128gcm');

            $table->timestamp('created_at')->useCurrent();

            // One record per browser+device — upsert on re-subscribe
            $table->string('endpoint_hash', 64)->unique();

            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('push_subscriptions');
    }
};
