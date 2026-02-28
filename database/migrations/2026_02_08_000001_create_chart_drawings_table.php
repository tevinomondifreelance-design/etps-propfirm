<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chart_drawings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('symbol', 20);
            $table->string('interval', 10);
            $table->json('lines');
            $table->timestamps();

            $table->unique(['user_id', 'symbol', 'interval'], 'chart_drawings_user_symbol_interval_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chart_drawings');
    }
};
