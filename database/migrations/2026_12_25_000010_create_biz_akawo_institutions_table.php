<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biz_akawo_institutions', function (Blueprint $table) {
            $table->id();
            $table->string('name');                         // e.g. "Campost", "Express Union"
            $table->string('agent_name')->nullable();       // name of the daily collection agent
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biz_akawo_institutions');
    }
};
