<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('market_data_usages', function (Blueprint $table) {
            $table->id();
            $table->string('provider');
            $table->date('usage_date');
            $table->unsignedInteger('requests')->default(0);
            $table->timestamp('last_hit_at')->nullable();
            $table->timestamps();

            $table->unique(['provider', 'usage_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('market_data_usages');
    }
};
