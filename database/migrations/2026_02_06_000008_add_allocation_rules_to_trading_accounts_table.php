<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('trading_accounts', function (Blueprint $table) {
            $table->text('allowed_instruments')->nullable()->after('provider_split_pct');
            $table->text('stop_conditions')->nullable()->after('allowed_instruments');
        });
    }

    public function down(): void
    {
        Schema::table('trading_accounts', function (Blueprint $table) {
            $table->dropColumn(['allowed_instruments', 'stop_conditions']);
        });
    }
};
