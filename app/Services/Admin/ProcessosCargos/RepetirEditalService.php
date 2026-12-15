<?php

declare(strict_types=1);

namespace App\Services\Admin\ProcessosCargos;

use App\Exceptions\Admin\RepetirEditalException;
use App\Services\Admin\Base\TransactionalTrait;
use CodeIgniter\Database\BaseConnection;

/**
 * Replica dados classificatórios e critérios de desempate de um cargo
 * a partir do processo seletivo mais próximo anterior em que o cargo
 * já esteve vinculado.
 */
class RepetirEditalService
{
    use TransactionalTrait;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? \Config\Database::connect();
    }

    /**
     * Repete os dados classificatórios (aperfeiçoamentos, critérios adicionais,
     * escolaridades e experiências) do edital anterior para o edital atual.
     *
     * @throws RepetirEditalException
     */
    public function repetirClassificatorios(int $idProcesso, int $idCargo, int $idSecretaria): array
    {
        return $this->transactional(function () use ($idProcesso, $idCargo, $idSecretaria) {
            $idProcessoAnterior = $this->buscarEditalAnterior($idProcesso, $idCargo);

            if ($idProcessoAnterior === null) {
                throw new RepetirEditalException('Não foi encontrado edital anterior com este cargo vinculado. O preenchimento dos dados classificatórios deverá ser feito manualmente.');
            }

            $quantidades = [];

            $quantidades['aperfeicoamentos'] = $this->replicarTabela(
                'tb_cargos_aperfeicoamentos',
                $idProcessoAnterior,
                $idProcesso,
                $idCargo,
                $idSecretaria,
                'fk_id_curso'
            );

            $quantidades['criterios'] = $this->replicarTabela(
                'tb_cargos_criterios_adicionais',
                $idProcessoAnterior,
                $idProcesso,
                $idCargo,
                $idSecretaria,
                'fk_id_criterio'
            );

            $quantidades['escolaridades'] = $this->replicarTabela(
                'tb_cargos_escolaridades',
                $idProcessoAnterior,
                $idProcesso,
                $idCargo,
                $idSecretaria,
                'fk_id_escolaridade'
            );

            $quantidades['experiencias'] = $this->replicarTabela(
                'tb_cargos_experiencias',
                $idProcessoAnterior,
                $idProcesso,
                $idCargo,
                $idSecretaria,
                'fk_id_experiencia'
            );

            $total = array_sum($quantidades);

            if ($total === 0) {
                throw new RepetirEditalException('O edital anterior não possui dados classificatórios para este cargo.');
            }

            return [
                'id_processo_anterior' => $idProcessoAnterior,
                'quantidades'          => $quantidades,
                'total'                => $total,
            ];
        });
    }

    /**
     * Repete os critérios de desempate do edital anterior para o edital atual.
     *
     * @throws RepetirEditalException
     */
    public function repetirDesempate(int $idProcesso, int $idCargo, int $idSecretaria): array
    {
        return $this->transactional(function () use ($idProcesso, $idCargo, $idSecretaria) {
            $idProcessoAnterior = $this->buscarEditalAnterior($idProcesso, $idCargo);

            if ($idProcessoAnterior === null) {
                throw new RepetirEditalException('Não foi encontrado edital anterior com este cargo vinculado. O preenchimento dos critérios de desempate deverá ser feito manualmente.');
            }

            $colunas = [
                'fk_id_secretaria',
                'fk_id_processo_seletivo',
                'fk_id_cargo',
                'ds_ordem',
                'ds_tipo_criterio',
                'fk_id_referencia',
                'ds_direcao',
                'ds_descricao',
                'ds_parametro_extra',
            ];

            $registros = $this->db->table('tb_classificacao_desempates_config')
                ->select($colunas)
                ->where('fk_id_cargo', $idCargo)
                ->where('fk_id_processo_seletivo', $idProcessoAnterior)
                ->orderBy('ds_ordem', 'ASC')
                ->get()
                ->getResultArray();

            if (empty($registros)) {
                throw new RepetirEditalException('O edital anterior não possui critérios de desempate para este cargo.');
            }

            $inseridos = 0;
            foreach ($registros as $registro) {
                $registro['fk_id_secretaria']       = $idSecretaria;
                $registro['fk_id_processo_seletivo'] = $idProcesso;

                if ($this->existeDesempateIgual($idProcesso, $idCargo, $registro['ds_ordem'], $registro['ds_tipo_criterio'], $registro['fk_id_referencia'])) {
                    continue;
                }

                $this->db->table('tb_classificacao_desempates_config')->insert($registro);
                $inseridos++;
            }

            return [
                'id_processo_anterior' => $idProcessoAnterior,
                'quantidades'          => ['desempate' => $inseridos],
                'total'                => $inseridos,
            ];
        });
    }

    /**
     * Busca o processo seletivo mais próximo anterior em que o cargo esteve vinculado.
     */
    private function buscarEditalAnterior(int $idProcesso, int $idCargo): ?int
    {
        $resultado = $this->db->table('tb_processos_cargos pc')
            ->select('p.pk_id_processo')
            ->join('tb_processos p', 'p.pk_id_processo = pc.fk_id_processo')
            ->where('pc.fk_id_cargo', $idCargo)
            ->where('pc.fk_id_processo !=', $idProcesso)
            ->where('pc.dt_deletado IS NULL', null, false)
            ->where('p.dt_deletado IS NULL', null, false)
            ->orderBy('p.dt_inicio_inscricao', 'DESC')
            ->orderBy('p.pk_id_processo', 'DESC')
            ->limit(1)
            ->get()
            ->getRow();

        return $resultado ? (int) $resultado->pk_id_processo : null;
    }

    /**
     * Replica os registros de uma tabela de associação de cargo entre processos.
     */
    private function replicarTabela(
        string $tabela,
        int $idProcessoAnterior,
        int $idProcesso,
        int $idCargo,
        int $idSecretaria,
        string $campoItem
    ): int {
        $colunasPadrao = [
            'fk_id_secretaria',
            'fk_id_processo_seletivo',
            'fk_id_cargo',
            $campoItem,
            'ds_pontuacao_minima',
            'ds_pontuacao_maxima',
            'ds_tipo_campo',
        ];

        // Algumas tabelas podem não possuir fk_id_secretaria populado no legado.
        $colunasExistentes = $this->db->getFieldNames($tabela);
        $colunas = array_filter($colunasPadrao, static fn ($coluna) => in_array($coluna, $colunasExistentes, true));

        $registros = $this->db->table($tabela)
            ->select($colunas)
            ->where('fk_id_cargo', $idCargo)
            ->where('fk_id_processo_seletivo', $idProcessoAnterior)
            ->get()
            ->getResultArray();

        if (empty($registros)) {
            return 0;
        }

        $inseridos = 0;
        foreach ($registros as $registro) {
            $registro['fk_id_secretaria']       = $idSecretaria;
            $registro['fk_id_processo_seletivo'] = $idProcesso;

            if ($this->existeRegistroIgual($tabela, $idProcesso, $idCargo, $campoItem, $registro[$campoItem])) {
                continue;
            }

            $this->db->table($tabela)->insert($registro);
            $inseridos++;
        }

        return $inseridos;
    }

    /**
     * Verifica se já existe um registro idêntico para o processo atual.
     */
    private function existeRegistroIgual(string $tabela, int $idProcesso, int $idCargo, string $campoItem, $valorItem): bool
    {
        return (bool) $this->db->table($tabela)
            ->where('fk_id_processo_seletivo', $idProcesso)
            ->where('fk_id_cargo', $idCargo)
            ->where($campoItem, $valorItem)
            ->limit(1)
            ->get()
            ->getRow();
    }

    /**
     * Verifica se já existe um critério de desempate idêntico para o processo atual.
     */
    private function existeDesempateIgual(int $idProcesso, int $idCargo, $ordem, string $tipoCriterio, ?int $referencia): bool
    {
        $builder = $this->db->table('tb_classificacao_desempates_config')
            ->where('fk_id_processo_seletivo', $idProcesso)
            ->where('fk_id_cargo', $idCargo)
            ->where('ds_ordem', $ordem)
            ->where('ds_tipo_criterio', $tipoCriterio);

        if ($referencia === null) {
            $builder->where('fk_id_referencia IS NULL', null, false);
        } else {
            $builder->where('fk_id_referencia', $referencia);
        }

        return (bool) $builder->limit(1)->get()->getRow();
    }
}
