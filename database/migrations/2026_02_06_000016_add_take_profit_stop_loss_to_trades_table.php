<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('trades', function (Blueprint $table) {
            $table->decimal('take_profit', 12, 5)->nullable()->after('entry_price');
            $table->decimal('stop_loss', 12, 5)->nullable()->after('take_profit');
        });
    }

    public function down(): void
    {
        Schema::table('trades', function (Blueprint $table) {
            $table->dropColumn(['take_profit', 'stop_loss']);
        });
    }
};
