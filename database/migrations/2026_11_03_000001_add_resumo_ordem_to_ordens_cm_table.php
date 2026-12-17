<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ordens_cm', function (Blueprint $table) {
            if (!Schema::hasColumn('ordens_cm', 'resumo_ordem')) {
                $table->text('resumo_ordem')->nullable()->after('determinacao');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ordens_cm', function (Blueprint $table) {
            if (Schema::hasColumn('ordens_cm', 'resumo_ordem')) {
                $table->dropColumn('resumo_ordem');
            }
        });
    }
};
