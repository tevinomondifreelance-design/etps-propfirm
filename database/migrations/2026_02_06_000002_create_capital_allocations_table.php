<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('capital_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('capital_provider_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('trader_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('trading_account_id')
                ->nullable()
                ->constrained('trading_accounts')
                ->nullOnDelete();
            $table->decimal('amount', 12, 2);
            $table->decimal('trader_split_pct', 5, 2)->default(80);
            $table->decimal('provider_split_pct', 5, 2)->default(20);
            $table->decimal('max_drawdown', 12, 2);
            $table->decimal('daily_drawdown', 12, 2)->nullable();
            $table->enum('status', ['allocated', 'paused', 'closed'])->default('allocated');
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('capital_allocations');
    }
};
