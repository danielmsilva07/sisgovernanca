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
        // 1. Tabela Auxiliar: om_origem
        Schema::create('om_origem', function (Blueprint $table) {
            $table->bigIncrements('id_om_origem');
            $table->string('nome_om_origem');
            $table->string('sigla_om_origem');
            $table->timestamps();
        });

        // 2. Tabela Auxiliar: om_responsavel
        Schema::create('om_responsavel', function (Blueprint $table) {
            $table->bigIncrements('id_om_resp');
            $table->string('nome_om_resp');
            $table->string('sigla_om_resp');
            $table->timestamps();
        });

        // 3. Tabela Auxiliar: subchefia_lider
        Schema::create('subchefia_lider', function (Blueprint $table) {
            $table->bigIncrements('id_sub_lider');
            $table->string('nome_sub_lider');
            $table->string('sigla_sub_lider');
            $table->timestamps();
        });

        // 4. Tabela Auxiliar: subchefia_apoio
        Schema::create('subchefia_apoio', function (Blueprint $table) {
            $table->bigIncrements('id_sub_apoio');
            $table->string('nome_sub_apoio');
            $table->string('sigla_sub_apoio');
            $table->timestamps();
        });

        // 5. Tabela Auxiliar: status_ordem
        Schema::create('status_ordem', function (Blueprint $table) {
            $table->bigIncrements('id_status_ordem');
            $table->string('nome_status_ordem');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('status_ordem');
        Schema::dropIfExists('subchefia_apoio');
        Schema::dropIfExists('subchefia_lider');
        Schema::dropIfExists('om_responsavel');
        Schema::dropIfExists('om_origem');
    }
};