<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TabelasAuxiliaresOrdensCmSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // 1. om_origem
        $omOrigem = [
            ['id_om_origem' => 1, 'nome_om_origem' => 'Comandante da Marinha', 'sigla_om_origem' => 'CM'],
            ['id_om_origem' => 2, 'nome_om_origem' => 'Gabinete do Comandante da Marinha', 'sigla_om_origem' => 'GCM'],
            ['id_om_origem' => 3, 'nome_om_origem' => 'Diretoria Geral de Navegação', 'sigla_om_origem' => 'DGN'],
        ];
        foreach ($omOrigem as $row) {
            DB::table('om_origem')->updateOrInsert(
                ['id_om_origem' => $row['id_om_origem']],
                ['nome_om_origem' => $row['nome_om_origem'], 'sigla_om_origem' => $row['sigla_om_origem'], 'created_at' => $now, 'updated_at' => $now]
            );
        }

        // 2. om_responsavel
        $omResponsavel = [
            ['id_om_resp' => 1, 'nome_om_resp' => 'Estado-Maior da Armada', 'sigla_om_resp' => 'EMA'],
            ['id_om_resp' => 2, 'nome_om_resp' => 'Comando de Operações Navais', 'sigla_om_resp' => 'ComOpNav'],
            ['id_om_resp' => 3, 'nome_om_resp' => 'Diretoria-Geral do Material da Marinha', 'sigla_om_resp' => 'DGMM'],
            ['id_om_resp' => 4, 'nome_om_resp' => 'Diretoria-Geral de Navegação', 'sigla_om_resp' => 'DGN'],
            ['id_om_resp' => 5, 'nome_om_resp' => 'Diretoria-Geral de Pessoal da Marinha', 'sigla_om_resp' => 'DGPM'],
            ['id_om_resp' => 6, 'nome_om_resp' => 'Secretaria-Geral da Marinha', 'sigla_om_resp' => 'SGM'],
            ['id_om_resp' => 7, 'nome_om_resp' => 'Diretoria-Geral de Desenvolvimento Nuclear e Tecnológico da Marinha', 'sigla_om_resp' => 'DGDNTM'],
            ['id_om_resp' => 8, 'nome_om_resp' => 'Comando-Geral do Corpo de Fuzileiros Navais', 'sigla_om_resp' => 'CGCFN'],
            ['id_om_resp' => 9, 'nome_om_resp' => 'Todos ODS', 'sigla_om_resp' => 'TODODS'],
        ];
        foreach ($omResponsavel as $row) {
            DB::table('om_responsavel')->updateOrInsert(
                ['id_om_resp' => $row['id_om_resp']],
                ['nome_om_resp' => $row['nome_om_resp'], 'sigla_om_resp' => $row['sigla_om_resp'], 'created_at' => $now, 'updated_at' => $now]
            );
        }

        // 3. subchefia_lider
        $subLider = [
            ['id_sub_lider' => 1, 'nome_sub_lider' => 'Subchefia de Organização', 'sigla_sub_lider' => 'M-10'],
            ['id_sub_lider' => 2, 'nome_sub_lider' => 'Subchefia de Orçamento e Plano Diretor', 'sigla_sub_lider' => 'M-20'],
            ['id_sub_lider' => 3, 'nome_sub_lider' => 'Subchefia de Estratégia', 'sigla_sub_lider' => 'M-30'],
            ['id_sub_lider' => 4, 'nome_sub_lider' => 'Subchefia de Logística', 'sigla_sub_lider' => 'M-40'],
            ['id_sub_lider' => 5, 'nome_sub_lider' => 'Subchefia de Assuntos Marítimos', 'sigla_sub_lider' => 'M-50'],
            ['id_sub_lider' => 6, 'nome_sub_lider' => 'Subchefia de Assuntos Internacionais', 'sigla_sub_lider' => 'M-60'],
            ['id_sub_lider' => 7, 'nome_sub_lider' => 'Assessoria de Governança da MB', 'sigla_sub_lider' => 'AGMB'],
        ];
        foreach ($subLider as $row) {
            DB::table('subchefia_lider')->updateOrInsert(
                ['id_sub_lider' => $row['id_sub_lider']],
                ['nome_sub_lider' => $row['nome_sub_lider'], 'sigla_sub_lider' => $row['sigla_sub_lider'], 'created_at' => $now, 'updated_at' => $now]
            );
        }

        // 4. subchefia_apoio
        $subApoio = [
            ['id_sub_apoio' => 1, 'nome_sub_apoio' => 'Subchefia de Organização', 'sigla_sub_apoio' => 'M-10'],
            ['id_sub_apoio' => 2, 'nome_sub_apoio' => 'Subchefia de Orçamento e Plano Diretor', 'sigla_sub_apoio' => 'M-20'],
            ['id_sub_apoio' => 3, 'nome_sub_apoio' => 'Subchefia de Estratégia', 'sigla_sub_apoio' => 'M-30'],
            ['id_sub_apoio' => 4, 'nome_sub_apoio' => 'Subchefia de Logística', 'sigla_sub_apoio' => 'M-40'],
            ['id_sub_apoio' => 5, 'nome_sub_apoio' => 'Subchefia de Assuntos Marítimos', 'sigla_sub_apoio' => 'M-50'],
            ['id_sub_apoio' => 6, 'nome_sub_apoio' => 'Subchefia de Assuntos Internacionais', 'sigla_sub_apoio' => 'M-60'],
            ['id_sub_apoio' => 7, 'nome_sub_apoio' => 'Assessoria de Governança da MB', 'sigla_sub_apoio' => 'AGMB'],
        ];
        foreach ($subApoio as $row) {
            DB::table('subchefia_apoio')->updateOrInsert(
                ['id_sub_apoio' => $row['id_sub_apoio']],
                ['nome_sub_apoio' => $row['nome_sub_apoio'], 'sigla_sub_apoio' => $row['sigla_sub_apoio'], 'created_at' => $now, 'updated_at' => $now]
            );
        }

        // 5. status_ordem (5 registros atualizados)
        $statusOrdem = [
            ['id_status_ordem' => 1, 'nome_status_ordem' => 'Ordem Nova'],
            ['id_status_ordem' => 2, 'nome_status_ordem' => 'Correlacionada'],
            ['id_status_ordem' => 3, 'nome_status_ordem' => 'Em andamento com atualização rotineira'],
            ['id_status_ordem' => 4, 'nome_status_ordem' => 'Em andamento com atualização relevante'],
            ['id_status_ordem' => 5, 'nome_status_ordem' => 'Cumprida'],
        ];
        foreach ($statusOrdem as $row) {
            DB::table('status_ordem')->updateOrInsert(
                ['id_status_ordem' => $row['id_status_ordem']],
                ['nome_status_ordem' => $row['nome_status_ordem'], 'created_at' => $now, 'updated_at' => $now]
            );
        }

        // Sincronizar sequências no PostgreSQL (evita erro de chave duplicada em novos cadastros)
        if (DB::getDriverName() === 'pgsql') {
            $tables = [
                'om_origem'       => 'id_om_origem',
                'om_responsavel'  => 'id_om_resp',
                'subchefia_lider' => 'id_sub_lider',
                'subchefia_apoio' => 'id_sub_apoio',
                'status_ordem'    => 'id_status_ordem',
            ];
            foreach ($tables as $table => $pk) {
                DB::statement("SELECT setval(pg_get_serial_sequence('{$table}', '{$pk}'), COALESCE((SELECT MAX({$pk}) FROM {$table}), 1))");
            }
        }
    }
}
