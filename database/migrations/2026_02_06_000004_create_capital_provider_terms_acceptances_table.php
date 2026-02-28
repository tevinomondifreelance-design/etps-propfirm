<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('capital_provider_terms_acceptances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('capital_provider_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->string('version');
            $table->timestamp('accepted_at');
            $table->string('ip_address', 64)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();

            $table->unique(['capital_provider_id', 'version']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('capital_provider_terms_acceptances');
    }
};
