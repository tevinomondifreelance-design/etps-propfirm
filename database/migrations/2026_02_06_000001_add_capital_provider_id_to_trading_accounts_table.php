<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('trading_accounts', function (Blueprint $table) {
            $table->foreignId('capital_provider_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->after('user_id');
        });
    }

    public function down(): void
    {
        Schema::table('trading_accounts', function (Blueprint $table) {
            $table->dropForeign(['capital_provider_id']);
            $table->dropColumn('capital_provider_id');
        });
    }
};
