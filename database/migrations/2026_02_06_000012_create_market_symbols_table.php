<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('market_symbols', function (Blueprint $table) {
            $table->id();
            $table->string('internal_symbol')->unique();
            $table->string('provider_symbol');
            $table->string('asset_class')->nullable();
            $table->unsignedInteger('cache_seconds')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('market_symbols');
    }
};
