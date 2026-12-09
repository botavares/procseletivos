<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNmRemuneracaoToTbProcessosCargos extends Migration
{
    public function up(): void
    {
        if (! $this->db->fieldExists('nm_remuneracao', 'tb_processos_cargos')) {
            $this->forge->addColumn('tb_processos_cargos', [
                'nm_remuneracao' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '10,2',
                    'null'       => false,
                    'default'    => 0.00,
                    'comment'    => 'Remuneração do vínculo processo-cargo',
                ],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('nm_remuneracao', 'tb_processos_cargos')) {
            $this->forge->dropColumn('tb_processos_cargos', 'nm_remuneracao');
        }
    }
}
