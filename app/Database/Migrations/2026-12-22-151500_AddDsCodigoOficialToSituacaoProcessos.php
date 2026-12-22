<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Adiciona o código oficial da matéria do Diário Oficial dos Municípios
 * em tb_situacao_processos. A partir dele é gerado o link
 * https://www.diariomunicipal.com.br/amm-mg/materia/[código oficial]
 * para o candidato conferir a publicação de sua desclassificação.
 *
 * Guardado por fieldExists: a coluna pode já ter sido adicionada
 * manualmente em ambientes anteriores a esta migration.
 */
class AddDsCodigoOficialToSituacaoProcessos extends Migration
{
    public function up(): void
    {
        if (! $this->db->fieldExists('ds_codigo_oficial', 'tb_situacao_processos')) {
            $this->forge->addColumn('tb_situacao_processos', [
                'ds_codigo_oficial' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 128,
                    'null'       => true,
                    'after'      => 'dt_ultima_alteracao',
                ],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('ds_codigo_oficial', 'tb_situacao_processos')) {
            $this->forge->dropColumn('tb_situacao_processos', 'ds_codigo_oficial');
        }
    }
}
