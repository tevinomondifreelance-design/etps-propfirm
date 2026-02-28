<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('capital_provider_daily_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('capital_provider_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->date('report_date');
            $table->json('summary');
            $table->timestamps();

            $table->unique(['capital_provider_id', 'report_date'], 'cp_daily_reports_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('capital_provider_daily_reports');
    }
};
