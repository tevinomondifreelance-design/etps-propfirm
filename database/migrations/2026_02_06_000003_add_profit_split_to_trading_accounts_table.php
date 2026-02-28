<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('trading_accounts', function (Blueprint $table) {
            $table->decimal('trader_split_pct', 5, 2)->nullable()->after('daily_drawdown');
            $table->decimal('provider_split_pct', 5, 2)->nullable()->after('trader_split_pct');
        });
    }

    public function down(): void
    {
        Schema::table('trading_accounts', function (Blueprint $table) {
            $table->dropColumn(['trader_split_pct', 'provider_split_pct']);
        });
    }
};
