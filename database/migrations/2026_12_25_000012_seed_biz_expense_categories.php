<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('biz_expense_categories')->insert([
            ['name' => 'Rent',          'color' => 'danger',    'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Utilities',     'color' => 'warning',   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Transport',     'color' => 'info',      'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Salary',        'color' => 'primary',   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Stock Purchase','color' => 'success',   'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Maintenance',   'color' => 'secondary', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Miscellaneous', 'color' => 'dark',      'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        DB::table('biz_expense_categories')->truncate();
    }
};
