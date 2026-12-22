<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use App\Enums\Admin\ServicosUsuariosEnum;

/**
 * Finaliza a migração: torna nr_permissao NOT NULL e remove ds_permissao.
 *
 * Falha (e fica pendente) se ainda existir nr_permissao NULL — nesse caso
 * revise os vínculos listados no log da migração 2026-12-22-121000 e rode
 * "php spark migrate" novamente.
 *
 * down() recria ds_permissao e reverte os nomes a partir dos valores,
 * para compatibilidade com a versão anterior do código.
 */
class MakeNrPermissaoNotNullDropDsPermissao extends Migration
{
    public function up(): void
    {
        $this->forge->modifyColumn('tb_servicos_usuarios', [
            'nr_permissao' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => false,
            ],
        ]);

        $this->forge->dropColumn('tb_servicos_usuarios', 'ds_permissao');
    }

    public function down(): void
    {
        $this->forge->addColumn('tb_servicos_usuarios', [
            'ds_permissao' => [
                'type'       => 'VARCHAR',
                'constraint' => 80,
                'null'       => true,
                'after'      => 'nr_permissao',
            ],
        ]);

        $ramos = [];
        foreach (ServicosUsuariosEnum::cases() as $case) {
            $ramos[] = sprintf('WHEN %d THEN %s', $case->value, $this->db->escape($case->name));
        }

        $this->db->query(
            'UPDATE ' . $this->db->prefixTable('tb_servicos_usuarios')
            . ' SET ds_permissao = CASE nr_permissao ' . implode(' ', $ramos)
            . ' ELSE NULL END WHERE ds_permissao IS NULL'
        );
    }
}
