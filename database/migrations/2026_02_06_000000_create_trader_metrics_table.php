<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('trader_metrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('win_rate', 5, 2)->default(0);
            $table->decimal('max_drawdown', 12, 2)->default(0);
            $table->decimal('consistency', 5, 2)->default(0);
            $table->decimal('profit_factor', 8, 2)->default(0);
            $table->decimal('score', 8, 2)->default(0);
            $table->timestamp('computed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'computed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trader_metrics');
    }
};
