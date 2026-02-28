<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('trading_accounts', function (Blueprint $table) {
            $table->id();

            // Ownership
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Account identity
            $table->string('account_number')->unique();

            // Account type
            $table->enum('type', [
                'challenge_phase_1',
                'challenge_phase_2',
                'funded'
            ]);

            // Financials
            $table->decimal('balance', 12, 2);
            $table->decimal('equity', 12, 2);
            $table->decimal('starting_balance', 12, 2);

            // Risk limits
            $table->decimal('daily_drawdown', 12, 2)->nullable();
            $table->decimal('max_drawdown', 12, 2);

            // Status
            $table->enum('status', [
                'active',
                'breached',
                'passed',
                'failed',
                'disabled'
            ])->default('active');

            // Flags
            $table->boolean('is_live')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trading_accounts');
    }
};

