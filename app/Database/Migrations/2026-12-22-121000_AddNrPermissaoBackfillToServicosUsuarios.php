<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use App\Enums\Admin\ServicosUsuariosEnum;

/**
 * Adiciona nr_permissao em tb_servicos_usuarios e converte os vínculos
 * existentes do nome do case do enum para o valor inteiro (append-only).
 *
 * Linhas cujo ds_permissao não corresponde a nenhum case ficam com NULL
 * e são logadas; a segunda fase (2026-12-22-121500) só torna NOT NULL e
 * remove ds_permissao — assim é possível revisar manualmente antes.
 */
class AddNrPermissaoBackfillToServicosUsuarios extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('tb_servicos_usuarios', [
            'nr_permissao' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
                'after'      => 'ds_permissao',
            ],
        ]);

        $ramos = [];
        foreach (ServicosUsuariosEnum::cases() as $case) {
            $ramos[] = sprintf('WHEN %s THEN %d', $this->db->escape($case->name), $case->value);
        }

        $this->db->query(
            'UPDATE ' . $this->db->prefixTable('tb_servicos_usuarios')
            . ' SET nr_permissao = CASE ds_permissao ' . implode(' ', $ramos)
            . ' ELSE NULL END WHERE nr_permissao IS NULL'
        );

        $inconversiveis = $this->db
            ->table('tb_servicos_usuarios')
            ->select('pk_id_servico_usuario, fk_id_usuario, ds_permissao')
            ->where('nr_permissao', null)
            ->get();

        if ($inconversiveis !== false) {
            foreach ($inconversiveis->getResult() as $linha) {
                log_message(
                    'warning',
                    'Migração 121000: vínculo {id} do usuário {usuario} tem ds_permissao não reconhecida ("{permissao}") e ficou com nr_permissao NULL.',
                    [
                        'id'        => (int) $linha->pk_id_servico_usuario,
                        'usuario'   => (int) $linha->fk_id_usuario,
                        'permissao' => (string) ($linha->ds_permissao ?? ''),
                    ]
                );
            }
        }
    }

    public function down(): void
    {
        $this->forge->dropColumn('tb_servicos_usuarios', 'nr_permissao');
    }
}
