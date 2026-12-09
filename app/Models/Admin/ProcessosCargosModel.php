<?php

declare(strict_types=1);

namespace App\Models\Admin;

use CodeIgniter\Model;

class ProcessosCargosModel extends Model
{
    protected $table            = 'tb_processos_cargos';
    protected $primaryKey       = 'pk_id_processo_cargo';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useTimestamps    = false;
    protected $useSoftDeletes   = true;
    protected $deletedField     = 'dt_deletado';

    protected $allowedFields = [
        'fk_id_processo',
        'fk_id_cargo',
        'nm_vagas',
        'nm_vagas_pcd',
        'nm_cadastro_reserva',
        'ds_requisito_provimento',
        'nm_remuneracao',
    ];

    protected $validationRules = [
        'fk_id_processo'          => 'required|integer',
        'fk_id_cargo'             => 'required|integer',
        'nm_vagas'                => 'required|integer',
        'nm_vagas_pcd'            => 'permit_empty|integer',
        'nm_cadastro_reserva'     => 'required|integer|in_list[0,1]',
        'ds_requisito_provimento' => 'required|string|max_length[255]',
        'nm_remuneracao'          => 'required|decimal',
    ];

    protected $validationMessages = [
        'fk_id_processo' => [
            'required' => 'O processo é obrigatório.',
            'integer'  => 'O ID do processo deve ser um número inteiro.',
        ],
        'fk_id_cargo' => [
            'required' => 'O cargo é obrigatório.',
            'integer'  => 'O ID do cargo deve ser um número inteiro.',
        ],
        'nm_vagas' => [
            'required' => 'O número de vagas é obrigatório.',
            'integer'  => 'O número de vagas deve ser um número inteiro.',
        ],
        'nm_cadastro_reserva' => [
            'required'  => 'O campo cadastro reserva é obrigatório.',
            'integer'   => 'O campo cadastro reserva deve ser um número inteiro.',
            'in_list'   => 'O campo cadastro reserva deve ser 0 ou 1.',
        ],
        'ds_requisito_provimento' => [
            'required'    => 'O requisito de provimento é obrigatório.',
            'max_length'  => 'O requisito de provimento deve ter no máximo 255 caracteres.',
        ],
        'nm_remuneracao' => [
            'required' => 'A remuneração é obrigatória.',
            'decimal'  => 'A remuneração deve ser um valor decimal válido.',
        ],
    ];

    /**
     * Retorna todos os registros ordenados pelo ID descendente.
     */
    public function listarTodos(): array
    {
        return $this->orderBy('pk_id_processo_cargo', 'DESC')
                    ->findAll();
    }

    /**
     * Busca registro por ID.
     */
    public function buscarPorId(int $id): ?object
    {
        return $this->where('pk_id_processo_cargo', $id)
                    ->first();
    }

    /**
     * Busca cargos por processo seletivo, juntando os dados do cargo.
     *
     * Inclui flags indicando se o vínculo já possui dados classificatórios
     * cadastrados e se já possui critério de desempate configurado.
     */
    public function buscarPorProcesso(int $processoId): array
    {
        $id = (int) $processoId;

        $sqlDadosClassificatorios = sprintf('(
            SELECT 1 FROM tb_cargos_experiencias ce
            WHERE ce.fk_id_cargo = tb_processos_cargos.fk_id_cargo
              AND ce.fk_id_processo_seletivo = %1$d
            UNION ALL
            SELECT 1 FROM tb_cargos_escolaridades esc
            WHERE esc.fk_id_cargo = tb_processos_cargos.fk_id_cargo
              AND esc.fk_id_processo_seletivo = %1$d
            UNION ALL
            SELECT 1 FROM tb_cargos_aperfeicoamentos ap
            WHERE ap.fk_id_cargo = tb_processos_cargos.fk_id_cargo
              AND ap.fk_id_processo_seletivo = %1$d
            UNION ALL
            SELECT 1 FROM tb_cargos_criterios_adicionais cca
            WHERE cca.fk_id_cargo = tb_processos_cargos.fk_id_cargo
              AND cca.fk_id_processo_seletivo = %1$d
            LIMIT 1
        )', $id);

        $sqlCriterioDesempate = sprintf('(
            SELECT 1 FROM tb_classificacao_desempates_config cdc
            WHERE cdc.fk_id_cargo = tb_processos_cargos.fk_id_cargo
              AND cdc.fk_id_processo_seletivo = %d
              AND cdc.ds_tipo_criterio != \'PONTUACAO_TOTAL\'
            LIMIT 1
        )', $id);

        return $this->db->table('tb_processos_cargos')
            ->select([
                'tb_processos_cargos.*',
                'tb_cargos.ds_nome_cargo',
                'tb_cargos.nm_carga_horaria',
                'tb_cargos.nm_tipo_carga_horaria',
                "EXISTS {$sqlDadosClassificatorios} AS tem_dados_classificatorios",
                "EXISTS {$sqlCriterioDesempate} AS tem_criterio_desempate",
            ])
            ->join('tb_cargos', 'tb_cargos.pk_id_cargo = tb_processos_cargos.fk_id_cargo')
            ->where('tb_processos_cargos.fk_id_processo', $id)
            ->where("tb_processos_cargos.{$this->deletedField} IS NULL")
            ->orderBy('tb_cargos.ds_nome_cargo', 'ASC')
            ->get()
            ->getResult();
    }

    /**
     * Busca cargos vinculados a uma lista de processos seletivos.
     * Útil para popular selects dependentes no frontend.
     */
    public function buscarPorProcessos(array $processosIds): array
    {
        if (empty($processosIds)) {
            return [];
        }

        return $this->db->table('tb_processos_cargos')
            ->select('tb_processos_cargos.fk_id_processo, tb_processos_cargos.fk_id_cargo, tb_cargos.ds_nome_cargo')
            ->join('tb_cargos', 'tb_cargos.pk_id_cargo = tb_processos_cargos.fk_id_cargo')
            ->whereIn('tb_processos_cargos.fk_id_processo', $processosIds)
            ->where("tb_processos_cargos.{$this->deletedField} IS NULL")
            ->orderBy('tb_cargos.ds_nome_cargo', 'ASC')
            ->get()
            ->getResult();
    }

    /**
     * Busca registros por cargo.
     */
    public function buscarPorCargo(int $cargoId): array
    {
        return $this->where('fk_id_cargo', $cargoId)
                    ->findAll();
    }

    /**
     * Verifica se já existe um cargo vinculado ao processo.
     */
    public function existeVinculo(int $processoId, int $cargoId, ?int $excetoId = null): bool
    {
        $builder = $this->where('fk_id_processo', $processoId)
                          ->where('fk_id_cargo', $cargoId);

        if ($excetoId !== null) {
            $builder->where('pk_id_processo_cargo !=', $excetoId);
        }

        return (bool) $builder->first();
    }
}
