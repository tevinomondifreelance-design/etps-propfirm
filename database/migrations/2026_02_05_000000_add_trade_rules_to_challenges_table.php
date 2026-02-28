<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('challenges', function (Blueprint $table) {
            $table->unsignedInteger('min_trades')->default(3)->after('min_trading_days');
            $table->unsignedInteger('trade_window_days')->default(30)->after('min_trades');
        });
    }

    public function down(): void
    {
        Schema::table('challenges', function (Blueprint $table) {
            $table->dropColumn(['min_trades', 'trade_window_days']);
        });
    }
};
