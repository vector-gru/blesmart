<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biz_capital_entries', function (Blueprint $table) {
            $table->id();

            // The person who made the contribution — stored as a name so external
            // investors (non-system-users) can be tracked too.
            $table->string('contributor_name');

            // Optional FK to a partner/admin user. Null for external contributors.
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete(); // keep the entry even if the user account is removed

            $table->decimal('amount', 12, 2);
            $table->date('contributed_at');

            // Short label for the reason — e.g. "Initial capital", "Stock top-up", "Renovation"
            $table->string('purpose')->nullable();

            $table->text('notes')->nullable();

            $table->foreignId('logged_by')
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biz_capital_entries');
    }
};
