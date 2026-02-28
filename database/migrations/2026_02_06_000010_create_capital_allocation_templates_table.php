<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('capital_allocation_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('capital_provider_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->string('name');
            $table->decimal('amount', 12, 2);
            $table->decimal('max_drawdown_pct', 6, 2);
            $table->decimal('daily_drawdown_pct', 6, 2)->nullable();
            $table->decimal('trader_split_pct', 5, 2)->default(80);
            $table->text('allowed_instruments')->nullable();
            $table->text('stop_conditions')->nullable();
            $table->string('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('capital_allocation_templates');
    }
};
