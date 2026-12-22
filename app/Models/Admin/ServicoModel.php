<?php

declare(strict_types=1);

namespace App\Models\Admin;

use CodeIgniter\Model;

class ServicoModel extends Model
{
    protected $table            = 'tb_servicos';
    protected $primaryKey         = 'pk_id_servico';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useTimestamps    = false;
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'ds_codigo_servico',
        'ds_nome_servico',
        'ds_grupo',
        'ds_icone',
        'fl_ativo',
        'dt_criado',
        'dt_atualizado',
    ];

    protected $validationRules = [
        'ds_codigo_servico' => 'required|string|max_length[60]',
        'ds_nome_servico'    => 'required|string|max_length[120]',
        'ds_grupo'           => 'permit_empty|string|max_length[60]',
        'ds_icone'           => 'permit_empty|string|max_length[60]',
        'fl_ativo'           => 'required|in_list[0,1]',
    ];
}
