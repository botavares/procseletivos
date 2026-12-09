<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RenameIsDeletadoToDtDeletado extends Migration
{
    /**
     * Renomeia a coluna de soft delete legada `is_deletado` para `dt_deletado`
     * nas tabelas que ainda não foram migradas no banco de dados existente.
     */
    public function up(): void
    {
        $tabelas = [
            'tb_processos',
            'tb_processos_documentos',
            'tb_contratos',
            'tb_convocados',
        ];

        foreach ($tabelas as $tabela) {
            if (!$this->db->tableExists($tabela)) {
                continue;
            }

            $colunas = $this->db->getFieldNames($tabela);

            if (!in_array('is_deletado', $colunas, true) || in_array('dt_deletado', $colunas, true)) {
                continue;
            }

            if ($this->db->DBDriver === 'SQLite3') {
                // SQLite não suporta CHANGE COLUMN diretamente. Como as tabelas
                // de teste são criadas manualmente com dt_deletado, ignoramos.
                continue;
            }

            $this->db->query(
                "ALTER TABLE {$tabela} CHANGE is_deletado dt_deletado DATETIME NULL DEFAULT NULL"
            );
        }
    }

    public function down(): void
    {
        $tabelas = [
            'tb_processos',
            'tb_processos_documentos',
            'tb_contratos',
            'tb_convocados',
        ];

        foreach ($tabelas as $tabela) {
            if (!$this->db->tableExists($tabela)) {
                continue;
            }

            $colunas = $this->db->getFieldNames($tabela);

            if (!in_array('dt_deletado', $colunas, true) || in_array('is_deletado', $colunas, true)) {
                continue;
            }

            if ($this->db->DBDriver === 'SQLite3') {
                continue;
            }

            $this->db->query(
                "ALTER TABLE {$tabela} CHANGE dt_deletado is_deletado DATETIME NULL DEFAULT NULL"
            );
        }
    }
}
