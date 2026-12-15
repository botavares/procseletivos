<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Adiciona o campo ds_codigo_oficial às tabelas de aditivos e rescisões de contratos,
 * conforme exigência de auditoria para vincular publicação no Diário Oficial.
 */
class AddDsCodigoOficialTbContratosAditivosRescisoes extends Migration
{
    public function up(): void
    {
        $fields = [
            'ds_codigo_oficial' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
                'comment'    => 'Código/identificação da publicação no Diário Oficial',
            ],
        ];

        $this->forge->addColumn('tb_contratos_aditivos', $fields);
        $this->forge->addColumn('tb_contratos_rescisao', $fields);
    }

    public function down(): void
    {
        $this->forge->dropColumn('tb_contratos_aditivos', 'ds_codigo_oficial');
        $this->forge->dropColumn('tb_contratos_rescisao', 'ds_codigo_oficial');
    }
}
