<?php

declare(strict_types=1);

namespace App\Database\Seeds;

use App\Enums\Admin\ServicosUsuariosEnum;
use App\Models\Admin\ServicoModel;
use CodeIgniter\Database\Seeder;

/**
 * Popula a tabela tb_servicos com os serviços baseados nos grupos
 * definidos em ServicosUsuariosEnum::servico().
 */
class ServicosSeed extends Seeder
{
    public function run(): void
    {
        $model = new ServicoModel();
        $agora = date('Y-m-d H:i:s');

        $servicos = [];
        foreach (ServicosUsuariosEnum::cases() as $permissao) {
            $servico = $permissao->servico();
            $servicos[$servico->nome()] = [
                'ds_codigo_servico' => $servico->value,
                'ds_nome_servico'   => $servico->nome(),
                'ds_grupo'          => $servico->grupo(),
                'ds_icone'          => null,
                'fl_ativo'          => 1,
            ];
        }

        foreach ($servicos as $servico) {
            $existe = $model->where('ds_codigo_servico', $servico['ds_codigo_servico'])->first();

            if ($existe === null) {
                $servico['dt_criado']     = $agora;
                $servico['dt_atualizado'] = $agora;
                $model->insert($servico);
                continue;
            }

            $servico['dt_atualizado'] = $agora;
            unset($servico['dt_criado']);
            $model->update($existe->pk_id_servico, $servico);
        }
    }

}
