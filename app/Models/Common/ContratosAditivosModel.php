<?php

declare(strict_types=1);

namespace App\Models\Common;

use CodeIgniter\Model;

/**
 * Model para a tabela de aditivos de contratos (tb_contratos_aditivos).
 */
class ContratosAditivosModel extends Model
{
    protected $table            = 'tb_contratos_aditivos';
    protected $primaryKey       = 'pk_id_aditivo';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useTimestamps    = false;
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'fk_id_contrato',
        'ds_codigo_oficial',
        'nm_tipo',
        'dt_data_inicio',
        'ds_data_termino',
        'ds_observacao',
    ];

    protected $validationRules = [
        'fk_id_contrato' => 'required|integer',
        'ds_codigo_oficial' => 'required',
        'dt_data_inicio' => 'required|valid_date[Y-m-d]',
        'ds_data_termino' => 'required|valid_date[Y-m-d]',
        'nm_tipo'        => 'required|integer|in_list[1,2]',
    ];

    /**
     * Retorna os aditivos de um contrato específico.
     */
    public function buscarPorContrato(int $contratoId): array
    {
        return $this->where('fk_id_contrato', $contratoId)
                    ->orderBy('pk_id_aditivo', 'DESC')
                    ->findAll();
    }
}
