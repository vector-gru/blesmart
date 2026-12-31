<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biz_akawo_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('biz_akawo_institution_id')
                  ->constrained('biz_akawo_institutions')
                  ->restrictOnDelete();
            $table->decimal('amount', 12, 2);
            $table->date('entry_date');
            $table->foreignId('logged_by')
                  ->constrained('users')
                  ->restrictOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biz_akawo_entries');
    }
};
