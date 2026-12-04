<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product', function (Blueprint $table) {
            // Per-product trust/policy badge visibility flags.
            // Default true so all existing products keep all three badges showing.
            $table->boolean('policy_replacement')->default(true)->after('is_custom_cleared');
            $table->boolean('policy_delivery')->default(true)->after('policy_replacement');
            $table->boolean('policy_quality')->default(true)->after('policy_delivery');
        });
    }

    public function down(): void
    {
        Schema::table('product', function (Blueprint $table) {
            $table->dropColumn(['policy_replacement', 'policy_delivery', 'policy_quality']);
        });
    }
};
