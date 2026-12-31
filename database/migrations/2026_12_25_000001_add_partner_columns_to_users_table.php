<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Partner role — grants access to /backoffice (view-only by default)
            $table->boolean('is_partner')->default(false)->after('is_admin');

            // Granular write permissions for partners (meaningless when is_partner = false)
            $table->boolean('biz_can_log_sales')->default(false)->after('is_partner');
            $table->boolean('biz_can_log_expenses')->default(false)->after('biz_can_log_sales');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_partner', 'biz_can_log_sales', 'biz_can_log_expenses']);
        });
    }
};
