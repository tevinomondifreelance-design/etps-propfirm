<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('public_stats', function (Blueprint $table) {
            $table->id();
            $table->decimal('pass_rate', 5, 2)->nullable();
            $table->unsignedInteger('active_challenges')->nullable();
            $table->json('top_traders')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('public_stats');
    }
};
