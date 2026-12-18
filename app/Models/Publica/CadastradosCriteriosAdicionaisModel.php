<?php

declare(strict_types=1);

namespace App\Models\Publica;

use CodeIgniter\Model;

class CadastradosCriteriosAdicionaisModel extends Model
{
    protected $table = 'tb_cadastrados_criterios';
    protected $primaryKey = 'pk_id_criterios';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useTimestamps = false;
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'fk_id_cadastrado',
        'fk_id_processo',
        'fk_id_cargo',
        'fk_id_secretaria',
        'fk_id_criterio',
        'ds_quantidade',
        'ds_multiplicador',
    ];

    protected $validationRules = [
        'fk_id_cadastrado' => 'required|integer',
        'fk_id_processo' => 'required|integer',
        'fk_id_cargo' => 'required|integer',
        'fk_id_secretaria' => 'permit_empty|integer',
        'fk_id_criterio' => 'required|integer',
        'ds_quantidade' => 'permit_empty|integer',
        'ds_multiplicador' => 'permit_empty|numeric',
    ];
}
