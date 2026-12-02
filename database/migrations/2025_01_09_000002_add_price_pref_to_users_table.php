<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // 'default' = use whatever the admin configured (K or not)
            // 'full'    = always show full numbers regardless of admin K setting
            $table->string('price_pref', 10)->default('default')->after('last_name');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('price_pref');
        });
    }
};
