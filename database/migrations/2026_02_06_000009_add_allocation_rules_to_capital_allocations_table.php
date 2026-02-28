<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('capital_allocations', function (Blueprint $table) {
            $table->text('allowed_instruments')->nullable()->after('daily_drawdown');
            $table->text('stop_conditions')->nullable()->after('allowed_instruments');
        });
    }

    public function down(): void
    {
        Schema::table('capital_allocations', function (Blueprint $table) {
            $table->dropColumn(['allowed_instruments', 'stop_conditions']);
        });
    }
};
