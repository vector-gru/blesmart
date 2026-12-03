<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Insert default settings rows if they don't already exist.
     *
     * This runs on both fresh installs (table is empty) and upgrades from an
     * earlier version (table already exists but rows may be missing).
     * Using insertOrIgnore means admin-configured values are never overwritten.
     */
    public function up(): void
    {
        $now = now();

        DB::table('settings')->insertOrIgnore([
            ['key' => 'price_decimals', 'value' => '0', 'created_at' => $now, 'updated_at' => $now],
            ['key' => 'price_use_k',    'value' => '0', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        // Intentionally a no-op — don't delete settings on rollback
    }
};
