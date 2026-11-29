<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_banners', function (Blueprint $table) {
            $table->id();
            $table->string('label', 100)->nullable();      // small text above title
            $table->string('title', 255);                  // large headline
            $table->text('description')->nullable();       // body paragraph
            $table->string('cta_text', 100)->default('Shop Now');
            $table->enum('link_type', ['tag', 'cat', 'shop', 'url'])->default('shop');
            $table->string('link_value', 255)->nullable();
            $table->string('bg_from', 7)->default('#e8f8ff'); // gradient start
            $table->string('bg_to', 7)->default('#00bcd4');   // gradient end
            $table->enum('theme', ['light', 'dark'])->default('light'); // text colours
            $table->string('image_path', 255)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_banners');
    }
};
