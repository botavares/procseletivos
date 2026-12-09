<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RenameFkIdProcessosSeletivoTbCargosAperfeicoamentos extends Migration
{
    public function up(): void
    {
        if ($this->db->fieldExists('fk_id_processos_seletivo', 'tb_cargos_aperfeicoamentos')) {
            $this->forge->modifyColumn('tb_cargos_aperfeicoamentos', [
                'fk_id_processos_seletivo' => [
                    'name'       => 'fk_id_processo_seletivo',
                    'type'       => 'INT',
                    'constraint' => 11,
                    'null'       => true,
                    'default'    => null,
                ],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('fk_id_processo_seletivo', 'tb_cargos_aperfeicoamentos')) {
            $this->forge->modifyColumn('tb_cargos_aperfeicoamentos', [
                'fk_id_processo_seletivo' => [
                    'name'       => 'fk_id_processos_seletivo',
                    'type'       => 'INT',
                    'constraint' => 11,
                    'null'       => true,
                    'default'    => null,
                ],
            ]);
        }
    }
}
