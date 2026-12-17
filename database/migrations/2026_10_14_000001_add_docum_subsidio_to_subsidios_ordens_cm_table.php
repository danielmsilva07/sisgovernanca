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
        Schema::table('subsidios_ordens_cm', function (Blueprint $table) {
            $table->string('docum_subsidio', 255)->nullable()->after('id_user');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subsidios_ordens_cm', function (Blueprint $table) {
            $table->dropColumn('docum_subsidio');
        });
    }
};
