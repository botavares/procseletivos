<?php

declare(strict_types=1);

namespace App\Services\Admin\Contratos;

use App\Enums\Admin\ContratoStatusEnum;
use App\Enums\SituacaoCandidatosEnum;
use App\Models\Common\ContratosModel;
use App\Services\Admin\Base\AbstractGridService;
use DateTimeImmutable;

class ContratoGridService extends AbstractGridService
{
    public function __construct(ContratosModel $model)
    {
        parent::__construct($model);
    }

    public function index(): array
    {
        $this->setColumns([
            'pk_id_contrato',
            'nm_numero_contrato',
            'nm_ano_contrato',
            'processo',
            'candidato',
            'cargo',
            'setor',
            'dt_data_inicio',
            'dt_data_termino',
            'situacao',
        ]);

        $this->setOrder('dt_data_inicio', 'DESC');

        $contratos = $this->model->getDadosContrato() ?? [];

        return [
            'contratos'     => $this->normalizarLista($contratos),
            'titulosTabela' => [
                'Contrato',
                'Processo',
                'Candidato',
                'Cargo',
                'Setor',
                'Início',
                'Término',
                'Situação',
            ],
            'titulo' => 'Contratos',
        ];
    }

    public function ativos(): array
    {
        $this->setColumns([
            'pk_id_contrato',
            'nm_numero_contrato',
            'nm_ano_contrato',
            'processo',
            'candidato',
            'cargo',
            'setor',
            'dt_data_inicio',
            'dt_data_termino',
            'situacao',
        ]);

        $this->setOrder('dt_data_termino', 'ASC');

        $contratos = $this->model->getContratosAtivos() ?? [];

        return [
            'contratos'     => $this->normalizarLista($contratos),
            'titulosTabela' => [
                'Contrato',
                'Processo',
                'Candidato',
                'Cargo',
                'Setor',
                'Início',
                'Término',
                'Situação',
            ],
            'titulo' => 'Contratos Ativos',
        ];
    }

    public function convocados(): array
    {
        $convocados = $this->buscarConvocadosDoUltimoEditalPorCargo();

        return [
            'convocados'    => $this->normalizarConvocados($convocados),
            'titulosTabela' => [
                'Nome',
                'Edital de Convocação',
                'Cargo',
                'Ação',
            ],
            'titulo' => 'Candidatos Convocados',
        ];
    }

    /**
     * Retorna os convocados do último edital de convocação de cada cargo,
     * excluindo candidatos já contratados para o respectivo cargo/processo.
     *
     * Utiliza uma única consulta com subquery para identificar o edital mais
     * recente (ano + número) de cada cargo.
     */
    private function buscarConvocadosDoUltimoEditalPorCargo(): array
    {
        $db = $this->model->db;

        $subquery = $db->table('tb_processos_convocacao pc2')
            ->select('pc2.fk_id_cargo')
            ->select('MAX((pc2.nm_ano_convocacao * 10000) + pc2.nm_numero_convocacao) AS edital_ordenacao', false)
            ->where('pc2.dt_deletado IS NULL', null, false)
            ->groupBy('pc2.fk_id_cargo')
            ->getCompiledSelect();

        return $db->table('tb_convocados cv')
            ->select([
                'cv.pk_id_convocado',
                'cv.fk_id_candidato',
                'cv.fk_id_convocacao',
                'c.ds_nome',
                'pc.nm_numero_convocacao',
                'pc.nm_ano_convocacao',
                'pc.fk_id_processo',
                'pc.fk_id_cargo',
                'cg.ds_nome_cargo',
            ])
            ->join('tb_processos_convocacao pc', 'pc.pk_id_convocacao = cv.fk_id_convocacao AND pc.dt_deletado IS NULL', 'inner')
            ->join("({$subquery}) ultimos", "ultimos.fk_id_cargo = pc.fk_id_cargo AND ((pc.nm_ano_convocacao * 10000) + pc.nm_numero_convocacao) = ultimos.edital_ordenacao", 'inner', false)
            ->join('tb_cadastrados c', 'c.pk_id_cadastrado = cv.fk_id_candidato', 'inner')
            ->join('tb_cargos cg', 'cg.pk_id_cargo = pc.fk_id_cargo', 'inner')
            ->join('tb_situacao_candidato sc', 'sc.fk_id_candidato = cv.fk_id_candidato AND sc.fk_id_processo = pc.fk_id_processo AND sc.fk_id_cargo = pc.fk_id_cargo', 'left')
            ->where('cv.dt_deletado IS NULL', null, false)
            ->where('(sc.nm_id_situacao IS NULL OR sc.nm_id_situacao != ' . SituacaoCandidatosEnum::CONTRATADO->value . ')', null, false)
            ->orderBy('c.ds_nome', 'ASC')
            ->get()
            ->getResultArray();
    }

    private function normalizarConvocados(array $convocados): array
    {
        $resultado = [];

        foreach ($convocados as $c) {
            $c = (object) $c;

            $resultado[] = (object) [
                'pk_id_convocado'      => $c->pk_id_convocado ?? null,
                'fk_id_candidato'      => $c->fk_id_candidato ?? null,
                'fk_id_convocacao'     => $c->fk_id_convocacao ?? null,
                'fk_id_processo'       => $c->fk_id_processo ?? null,
                'fk_id_cargo'          => $c->fk_id_cargo ?? null,
                'ds_nome'              => $c->ds_nome ?? '–',
                'edital_convocacao'    => sprintf(
                    '%d/%d',
                    (int) ($c->nm_numero_convocacao ?? 0),
                    (int) ($c->nm_ano_convocacao ?? 0)
                ),
                'ds_nome_cargo'        => $c->ds_nome_cargo ?? '–',
            ];
        }

        return $resultado;
    }

    public function expirando(int $prazoDias = 30): array
    {
        $this->setColumns([
            'pk_id_contrato',
            'nm_numero_contrato',
            'nm_ano_contrato',
            'processo',
            'candidato',
            'cargo',
            'setor',
            'dt_data_inicio',
            'dt_data_termino',
            'situacao',
        ]);

        $this->setOrder('dt_data_termino', 'ASC');

        $contratos = $this->model->getContratosExpirando($prazoDias) ?? [];

        return [
            'contratos'     => $this->normalizarLista($contratos),
            'titulosTabela' => [
                'Contrato',
                'Processo',
                'Candidato',
                'Cargo',
                'Setor',
                'Início',
                'Término',
                'Situação',
            ],
            'titulo' => "Contratos a vencer em {$prazoDias} dias",
        ];
    }

    private function normalizarLista(array $contratos): array
    {
        $resultado = [];

        foreach ($contratos as $c) {
            $c = (object) $c;

            $status = ContratoStatusEnum::tryFrom((int) ($c->ds_situacao ?? 1));

            $resultado[] = (object) [
                'pk_id_contrato'     => $c->pk_id_contrato ?? null,
                'nm_numero_contrato' => $c->nm_numero_contrato ?? null,
                'nm_ano_contrato'    => $c->nm_ano_contrato ?? null,
                'contrato'           => $this->montarNumeroContrato(
                    (int) ($c->nm_numero_contrato ?? 0),
                    (int) ($c->nm_ano_contrato ?? 0)
                ),
                'processo'           => $c->processo ?? '–',
                'candidato'          => $c->candidato ?? '–',
                'cargo'              => $c->cargo ?? '–',
                'setor'              => $c->setor ?? '–',
                'dt_data_inicio'     => $this->formatarData($c->dt_data_inicio ?? null),
                'dt_data_termino'    => $this->formatarData($c->dt_data_termino ?? null),
                'ds_situacao'        => $status?->label() ?? 'Ativo',
            ];
        }

        return $resultado;
    }

    private function montarNumeroContrato(int $numero, int $ano): string
    {
        if ($numero <= 0 || $ano <= 0) {
            return '–';
        }

        return sprintf('%04d/%d', $numero, $ano);
    }

    private function formatarData(?string $data): string
    {
        if (empty($data) || $data === '0000-00-00') {
            return '–';
        }

        try {
            return (new DateTimeImmutable($data))->format('d/m/Y');
        } catch (\Throwable) {
            return '–';
        }
    }
}
