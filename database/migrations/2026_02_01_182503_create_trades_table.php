<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('trades', function (Blueprint $table) {
            $table->id();

            $table->foreignId('trading_account_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('symbol');
            $table->enum('side', ['buy', 'sell']);
            $table->decimal('lot_size', 10, 2);

            $table->decimal('entry_price', 12, 5);
            $table->decimal('exit_price', 12, 5)->nullable();

            $table->decimal('profit', 12, 2)->default(0);
            $table->boolean('closed')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trades');
    }
};
