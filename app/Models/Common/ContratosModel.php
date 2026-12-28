<?php
declare(strict_types=1);

namespace App\Models\Common;

use App\Enums\Admin\ContratoStatusEnum;
use CodeIgniter\Model;

class ContratosModel extends Model
{
    protected $table = 'tb_contratos';
    protected $primaryKey = 'pk_id_contrato';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $useSoftDeletes = true;
    protected $deletedField = 'dt_deletado';
    protected $returnType = 'object';
    protected $allowedFields = [
    'nm_numero_contrato'        ,
    'nm_ano_contrato'           ,
    'fk_id_processo'            ,
    'fk_id_candidato'           ,
    'fk_id_cargo'               ,
    'fk_id_setor'               ,
    'ds_codigo_oficial'         ,
    'dt_data_inicio'            ,
    'dt_data_termino'           ,
    'ds_situacao'               ,
    ];

    protected $validationRules = [
        'nm_numero_contrato'    => 'required',
        'nm_ano_contrato'       => 'required',
        'fk_id_processo'        => 'required',
        'fk_id_candidato'       => 'required',
        'fk_id_cargo'           => 'required',
        'fk_id_setor'           => 'required',
        'ds_codigo_oficial'     => 'required',
        'dt_data_inicio'        => 'required',
        'dt_data_termino'       => 'required',
        'ds_situacao'           => 'required',
    ];

    public function getDadosContrato()
    {
        return $this->consultarGrid()
                    ->orderBy('tb_contratos.dt_data_inicio', 'DESC')
                    ->findAll();
    }

    public function getDadoContrato($id)
    {
        return $this->consultarGrid()
                    ->where('tb_contratos.pk_id_contrato', $id)
                    ->first();
    }

    private function consultarGrid()
    {
        $this->select([
            'tb_contratos.pk_id_contrato',
            'tb_contratos.nm_numero_contrato',
            'tb_contratos.nm_ano_contrato',
            "CONCAT(tb_processos.nm_numero_processo, '/', tb_processos.nm_ano_processo) AS processo",
            'tb_cadastrados.ds_nome AS candidato',
            'tb_cargos.ds_nome_cargo AS cargo',
            'tb_setores.ds_nome_setor AS setor',
            'tb_contratos.dt_data_inicio',
            'tb_contratos.dt_data_termino',
            'tb_contratos.ds_situacao',
            'tb_contratos.ds_codigo_oficial',
        ]);

        $this->join('tb_processos', 'tb_processos.pk_id_processo = tb_contratos.fk_id_processo', 'left');
        $this->join('tb_cadastrados', 'tb_cadastrados.pk_id_cadastrado = tb_contratos.fk_id_candidato', 'left');
        $this->join('tb_cargos', 'tb_cargos.pk_id_cargo = tb_contratos.fk_id_cargo', 'left');
        $this->join('tb_setores', 'tb_setores.pk_id_setor = tb_contratos.fk_id_setor', 'left');

        return $this;
    }

    /**
     * Retorna contratos ativos/aditivados com término dentro do prazo informado (em dias).
     */
    public function getContratosExpirando($prazoDias)
    {
        $dataLimite = date('Y-m-d', strtotime("+{$prazoDias} days"));
        $statusAtivos = [
            ContratoStatusEnum::ATIVO->value,
            ContratoStatusEnum::ADITIVADO->value,
        ];

        return $this->consultarGrid()
                    ->whereIn('tb_contratos.ds_situacao', $statusAtivos)
                    ->where('tb_contratos.dt_data_termino <=', $dataLimite)
                    ->orderBy('tb_contratos.dt_data_termino', 'ASC')
                    ->findAll();
    }

    /**
     * Retorna contratos ativos ou aditivados, com dados do processo, candidato, cargo e setor.
     */
    public function getContratosAtivos()
    {
        $statusAtivos = [
            ContratoStatusEnum::ATIVO->value,
            ContratoStatusEnum::ADITIVADO->value,
        ];

        return $this->consultarGrid()
                    ->whereIn('tb_contratos.ds_situacao', $statusAtivos)
                    ->orderBy('tb_contratos.dt_data_termino', 'ASC')
                    ->findAll();
    }

    /**
     * Retorna os contratos de um determinado candidato.
     */
    public function getContratosPorCandidato(int $idCandidato = null): array
    {
        return $this->consultarGrid()
                    ->where('tb_contratos.fk_id_candidato', $idCandidato)
                    ->findAll();
    }

    /**
     * Retorna os contratos vinculados a um processo seletivo, com dados do
     * candidato, cargo, setor e situação.
     */
    public function getContratosPorProcesso(int $processoId): array
    {
        return $this->consultarGrid()
                    ->where('tb_contratos.fk_id_processo', $processoId)
                    ->orderBy('tb_contratos.dt_data_inicio', 'DESC')
                    ->findAll();
    }
}
