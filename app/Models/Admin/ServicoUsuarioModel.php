<?php

declare(strict_types=1);

namespace App\Models\Admin;

use CodeIgniter\Model;

class ServicoUsuarioModel extends Model
{
    protected $table            = 'tb_servicos_usuarios';
    protected $primaryKey       = 'pk_id_servico_usuario';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useTimestamps    = false;
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'fk_id_usuario',
        'fk_id_servico',
        'nr_permissao',
        'fl_permissao',
        'dt_criado',
        'dt_atualizado',
    ];

    protected $validationRules = [
        'fk_id_usuario' => 'required|integer',
        'fk_id_servico' => 'required|integer',
        'nr_permissao'  => 'required|integer|max_length[11]',
        'fl_permissao'  => 'required|in_list[0,1]',
    ];
}
