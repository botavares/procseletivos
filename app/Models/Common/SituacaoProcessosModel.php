<?php

declare(strict_types=1);

namespace App\Models\Common;

use CodeIgniter\Model;

class SituacaoProcessosModel extends Model
{
    protected $table            = 'tb_situacao_processos';
    protected $primaryKey       = 'pk_id_situacao_processo';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useTimestamps    = false;
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'fk_id_processo',
        'nm_id_situacao',
        'dt_ultima_alteracao',
        'ds_codigo_oficial',
    ];

    protected $validationRules = [
        'fk_id_processo'    => 'required|integer',
        'nm_id_situacao'    => 'permit_empty|integer',
        'ds_codigo_oficial' => 'permit_empty|max_length[128]',
    ];

    /**
     * Busca situação por ID do processo.
     */
    public function porProcesso(int $processoId): ?object
    {
        return $this->where('fk_id_processo', $processoId)->first();
    }

    /**
     * Código oficial da matéria do Diário Oficial dos Municípios
     * publicada para o processo (usada no link de verificação
     * da desclassificação: /amm-mg/materia/[código oficial]).
     */
    public function getCodigoOficialProcesso(int $processoId): ?string
    {
        $registro = $this->select('ds_codigo_oficial')
            ->where('fk_id_processo', $processoId)
            ->first();

        $codigo = $registro->ds_codigo_oficial ?? null;

        return ($codigo === null || $codigo === '') ? null : (string) $codigo;
    }
}
