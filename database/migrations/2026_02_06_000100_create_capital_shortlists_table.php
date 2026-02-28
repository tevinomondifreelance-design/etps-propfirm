<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('capital_shortlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('capital_provider_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('trader_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['capital_provider_id', 'trader_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('capital_shortlists');
    }
};
