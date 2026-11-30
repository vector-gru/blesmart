<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promo_banners', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('subtitle', 255)->nullable();
            $table->string('cta_text', 100)->default('Shop Now');
            $table->enum('link_type', ['tag', 'cat', 'shop', 'url'])->default('shop');
            $table->string('link_value', 255)->nullable(); // tag key, category slug, or URL
            $table->string('bg_from', 7)->default('#003859');   // gradient start colour
            $table->string('bg_to', 7)->default('#00A5C4');     // gradient end colour
            $table->string('image_path', 255)->nullable();      // optional hero image
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promo_banners');
    }
};
