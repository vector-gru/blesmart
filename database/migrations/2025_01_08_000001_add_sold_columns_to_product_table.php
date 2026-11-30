<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product', function (Blueprint $table) {
            // Social proof columns — updated when an order transitions to 'completed'.
            $table->unsignedInteger('total_sold')->default(0)->after('admin_rating_weight');
            $table->timestamp('last_purchased_at')->nullable()->after('total_sold');
        });
    }

    public function down(): void
    {
        Schema::table('product', function (Blueprint $table) {
            $table->dropColumn(['total_sold', 'last_purchased_at']);
        });
    }
};
