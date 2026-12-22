<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Adiciona contador de versão de sessão em tb_users.
 *
 * É incrementado pelo UsuarioServicoRepository a cada alteração de
 * permissões; o AdminAuthFilter compara com a versão guardada na
 * sessão no login e, se divergir, recarrega as permissões do usuário
 * sem exigir novo login.
 */
class AddNrSessaoVersaoToUsers extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('tb_users', [
            'nr_sessao_versao' => [
                'type'       => 'BIGINT',
                'constraint' => 20,
                'default'    => 0,
                'null'       => false,
                'after'      => 'ds_senha_user',
            ],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('tb_users', 'nr_sessao_versao');
    }
}
