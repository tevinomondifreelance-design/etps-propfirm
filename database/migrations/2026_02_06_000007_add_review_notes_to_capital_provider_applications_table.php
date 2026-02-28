<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('capital_provider_applications', function (Blueprint $table) {
            $table->text('review_notes')->nullable()->after('notes');
        });
    }

    public function down(): void
    {
        Schema::table('capital_provider_applications', function (Blueprint $table) {
            $table->dropColumn('review_notes');
        });
    }
};
