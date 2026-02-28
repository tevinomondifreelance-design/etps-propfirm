<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('challenges', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('trading_account_id')->constrained()->cascadeOnDelete();

        $table->enum('phase', ['phase_1', 'phase_2', 'funded']);
        $table->enum('status', ['active', 'passed', 'failed'])->default('active');

        // ✅ Risk / rules (REQUIRED)
        $table->decimal('starting_balance', 12, 2);
        $table->decimal('profit_target', 12, 2);
        $table->decimal('max_drawdown', 12, 2);
        $table->decimal('daily_drawdown', 12, 2)->nullable();
        $table->integer('min_trading_days')->default(0);

        $table->timestamps();
    });


    }

};
