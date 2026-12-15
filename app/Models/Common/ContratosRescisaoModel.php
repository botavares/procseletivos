<?php

declare(strict_types=1);

namespace App\Models\Common;

use CodeIgniter\Model;

/**
 * Model para a tabela de rescisões de contratos (tb_contratos_rescisao).
 */
class ContratosRescisaoModel extends Model
{
    protected $table            = 'tb_contratos_rescisao';
    protected $primaryKey       = 'pk_id_rescisao';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useTimestamps    = false;
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'fk_id_contrato',
        'ds_codigo_oficial',
        'dt_rescisao',
        'ds_observacao',
    ];

    protected $validationRules = [
        'fk_id_contrato'    => 'required|integer',
        'ds_codigo_oficial' => 'required',
        'dt_rescisao'       => 'required|valid_date[Y-m-d]',
    ];

    /**
     * Retorna as rescisões de um contrato específico.
     */
    public function buscarPorContrato(int $contratoId): array
    {
        return $this->where('fk_id_contrato', $contratoId)
                    ->orderBy('pk_id_rescisao', 'DESC')
                    ->findAll();
    }

    /**
     * Retorna a rescisão mais recente de um contrato.
     */
    public function buscarMaisRecentePorContrato(int $contratoId): ?object
    {
        return $this->where('fk_id_contrato', $contratoId)
                    ->orderBy('pk_id_rescisao', 'DESC')
                    ->first();
    }
}
