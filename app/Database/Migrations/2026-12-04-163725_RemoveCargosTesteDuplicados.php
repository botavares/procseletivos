<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveCargosTesteDuplicados extends Migration
{
    public function up(): void
    {
        $db = $this->db;

        // Remove cargos de teste/duplicados nao referenciados por outras tabelas.
        $nomesRemover = ['Cargo Completo', 'Cargo Pendente', 'teste 1'];

        foreach ($nomesRemover as $nome) {
            $db->query(
                "DELETE FROM tb_cargos
                 WHERE ds_nome_cargo = ?
                   AND pk_id_cargo NOT IN (
                       SELECT fk_id_cargo FROM tb_processos_cargos
                       UNION
                       SELECT fk_id_cargo FROM tb_escolaridades_cargos_elegiveis
                       UNION
                       SELECT fk_id_cargo FROM tb_cargos_experiencias
                       UNION
                       SELECT fk_id_cargo FROM tb_cargos_escolaridades
                       UNION
                       SELECT fk_id_cargo FROM tb_cargos_aperfeicoamentos
                       UNION
                       SELECT fk_id_cargo FROM tb_cargos_criterios_adicionais
                       UNION
                       SELECT fk_id_cargo FROM tb_classificacao_desempates_config
                       UNION
                       SELECT fk_id_cargo FROM tb_aperfeicoamentos_cargos_elegiveis
                   )",
                [$nome]
            );
        }
    }

    public function down(): void
    {
        // Nao ha rollback seguro para dados de teste removidos.
    }
}
