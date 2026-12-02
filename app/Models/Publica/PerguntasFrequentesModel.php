<?php

declare(strict_types=1);

namespace App\Models\Publica;

use CodeIgniter\Model;

class PerguntasFrequentesModel extends Model
{
    protected $table = 'tb_perguntas_frequentes';
    protected $primaryKey = 'pk_id_pergunta';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useTimestamps = false;
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        'nm_tipo_pergunta',
        'ds_pergunta',
        'ds_resposta',
    ];

    protected $validationRules = [
        'nm_tipo_pergunta' => 'required|in_list[1,2,3,4,5]',
        'ds_pergunta'      => 'required|string',
        'ds_resposta'      => 'required|string',
    ];
}
