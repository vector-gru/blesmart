<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product', function (Blueprint $table) {
            // Denormalised cache — updated every time a rating is submitted
            // so product cards/lists never need a JOIN or N+1 to show stars.
            $table->decimal('rating_average', 3, 2)->default(0)->after('is_active');
            $table->unsignedInteger('rating_count')->default(0)->after('rating_average');

            // Admin rating boost (Step 3).
            // The displayed average formula is:
            //   (sum_real + admin_score × admin_weight) / (count_real + admin_weight)
            // When admin_weight = 0 (the default) it degrades to the pure user average.
            $table->decimal('admin_rating_score', 3, 1)->default(0)->after('rating_count');
            $table->unsignedSmallInteger('admin_rating_weight')->default(0)->after('admin_rating_score');
        });
    }

    public function down(): void
    {
        Schema::table('product', function (Blueprint $table) {
            $table->dropColumn(['rating_average', 'rating_count', 'admin_rating_score', 'admin_rating_weight']);
        });
    }
};
