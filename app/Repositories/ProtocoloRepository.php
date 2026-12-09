<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Repositories\Interfaces\IProtocoloRepository;
use App\Models\Admin\ProtocolosModel;

class ProtocoloRepository implements IProtocoloRepository
{
    protected ProtocolosModel $model;

    public function __construct(ProtocolosModel $model)
    {
        $this->model = $model;
    }

    public function buscarProtocolosDoCandidato(int $idCandidato): array
    {
        try {
            $query = $this->model
                ->select('tb_cadastrados_protocolo.*, tb_processos.nm_numero_processo, tb_processos.nm_ano_processo, tb_cargos.ds_nome_cargo, tb_cargos.fk_id_secretaria')
                ->join('tb_processos', 'tb_processos.pk_id_processo = tb_cadastrados_protocolo.fk_id_processo', 'left')
                ->join('tb_cargos', 'tb_cargos.pk_id_cargo = tb_cadastrados_protocolo.fk_id_cargo')
                ->where('tb_cadastrados_protocolo.fk_id_cadastrado', $idCandidato)
                ->orderBy('tb_cadastrados_protocolo.pk_id_processo', 'DESC')
                ->get();

            return $query ? $query->getResult() : [];
        } catch (\Exception $e) {
            log_message('error', 'Erro ao buscar protocolos do candidato ' . $idCandidato . ': ' . $e->getMessage());
            return [];
        }
    }
}
