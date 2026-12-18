<?php

declare(strict_types=1);

namespace App\Services\Transparencia;

use App\Presenters\TransparenciaPresenter;
use App\Repositories\Interfaces\ITransparenciaRepository;
use App\Services\Classificacao\DesempateConfigService;
use App\Services\Interfaces\ITransparenciaService;

class TransparenciaService implements ITransparenciaService
{
    public function __construct(
        private ITransparenciaRepository $transparenciaRepository,
        private TransparenciaPresenter $presenter,
        private DesempateConfigService $desempateConfigService,
    ) {}

    public function listarClassificacao(array $params): array
    {
        $pagina    = max(1, (int) ($params['page'] ?? 1));
        $porPagina = max(1, (int) ($params['per_page'] ?? 10));
        $cargo     = (int) ($params['cargo'] ?? 0);
        $processo  = (int) ($params['processo'] ?? 0);
        $busca     = trim((string) ($params['search'] ?? ''));
        $somentePcd = (bool) ($params['pcd'] ?? false);

        $usaDesempateDinamico = false;
        $colunasDinamicas = [];
        if ($cargo > 0) {
            $usaDesempateDinamico = $this->desempateConfigService->cargoPossuiConfiguracao($cargo, $processo > 0 ? $processo : null, null);
            if ($usaDesempateDinamico) {
                $colunasDinamicas = $this->montarColunasDinamicas($cargo, $busca, $processo > 0 ? $processo : null);
            }
        }

        $colunasOcultas = [];
        $criteriosAdicionais = [];
        if (!$usaDesempateDinamico) {
            $colunasOcultas = $this->transparenciaRepository->obterColunasOcultas($cargo, $busca, $processo > 0 ? $processo : null);
            $criteriosAdicionais = $this->transparenciaRepository->obterCriteriosAdicionaisAtivos($cargo, $busca, $processo > 0 ? $processo : null);
        }

        $resultado = $this->transparenciaRepository->listarClassificacao(
            $pagina,
            $porPagina,
            $cargo,
            $busca,
            $usaDesempateDinamico,
            $colunasDinamicas,
            $criteriosAdicionais,
            $processo > 0 ? $processo : null,
            $somentePcd
        );

        $dados = $this->presenter->processarSituacaoCandidatos($resultado['dados']);

        return [
            'dados' => $dados,
            'paginacao' => $this->presenter->calcularPaginacao($pagina, $porPagina, $resultado['total']),
            'filtros' => $params,
            'total' => $resultado['total'],
            'colunas_ocultas' => $colunasOcultas,
            'criterios_adicionais' => $criteriosAdicionais,
            'usa_desempate_dinamico' => $usaDesempateDinamico,
            'colunas_dinamicas' => $colunasDinamicas,
        ];
    }

    private function montarColunasDinamicas(int $cargo, string $busca, ?int $idProcesso = null): array
    {
        $rows = $this->transparenciaRepository->buscarColunasDinamicas($cargo, $busca, $idProcesso);
        $meta = $this->presenter->resolverLabelsColunasDinamicas($rows, $cargo, $idProcesso);
        $labelsConfig = $meta['labels'];
        $tiposCriterio = $meta['tipos'];
        $nomesReferencia = $this->transparenciaRepository->carregarNomesReferencias($cargo);

        $colunas = [];
        foreach ($rows as $row) {
            $chave = $row->ds_chave_score;
            $tipo = $tiposCriterio[$chave] ?? null;

            if ($tipo === 'IDADE' || $tipo === 'PNE' || $chave === 'PONTUACAO_TOTAL') {
                continue;
            }

            $label = $row->ds_label ?? null;

            if (!$label || $label === $chave || str_starts_with($label, 'EXPERIENCIA_') || str_starts_with($label, 'ESCOLARIDADE_') || str_starts_with($label, 'CRITERIO_') || str_starts_with($label, 'APERFEICOAMENTO_') || str_starts_with($label, 'PONTUACAO_')) {
                if (isset($labelsConfig[$chave])) {
                    $label = $labelsConfig[$chave];
                } else {
                    $label = $this->presenter->resolverLabelPorChave($chave, $nomesReferencia);
                }
            }

            $colunas[] = [
                'chave' => $chave,
                'alias' => 'score_' . md5($chave),
                'label' => $label ?: $chave,
            ];
        }

        $totais = $this->transparenciaRepository->obterTotaisAgregados($cargo, $busca, $idProcesso);

        return $this->complementarColunasDinamicas($colunas, $totais);
    }

    private function complementarColunasDinamicas(array $colunas, object $totais): array
    {
        $chavesExistentes = array_column($colunas, 'chave');

        $complementos = [
            [
                'chave'  => 'PONTUACAO_EXPERIENCIAS_INFO',
                'campo'  => 'nr_total_experiencias',
                'limite' => (float) ($totais->max_experiencias ?? 0),
            ],
            [
                'chave'  => 'PONTUACAO_GRADUACAO_INFO',
                'campo'  => 'nr_total_graduacao',
                'limite' => (float) ($totais->max_graduacao ?? 0),
            ],
            [
                'chave'  => 'PONTUACAO_POS_GRADUACAO_INFO',
                'campo'  => 'nr_total_posgraduacao',
                'limite' => (float) ($totais->max_posgraduacao ?? 0),
            ],
            [
                'chave'  => 'PONTUACAO_MESTRADO_INFO',
                'campo'  => 'nr_total_mestrado',
                'limite' => (float) ($totais->max_mestrado ?? 0),
            ],
            [
                'chave'  => 'PONTUACAO_DOUTORADO_INFO',
                'campo'  => 'nr_total_doutorado',
                'limite' => (float) ($totais->max_doutorado ?? 0),
            ],
            [
                'chave'  => 'PONTUACAO_CURSOS_APERFEICOAMENTOS_INFO',
                'campo'  => 'nr_total_aperfeicoamentos',
                'limite' => (float) ($totais->max_aperfeicoamentos ?? 0),
            ],
        ];

        foreach ($complementos as $item) {
            if ($item['limite'] <= 0) {
                continue;
            }

            if ($this->campoJaExposto($item['campo'], $chavesExistentes)) {
                continue;
            }

            $colunas[] = [
                'chave' => $item['chave'],
                'alias' => $item['campo'],
                'label' => $this->presenter->resolverLabelPorChave($item['chave'], []),
            ];
        }

        return $colunas;
    }

    private function campoJaExposto(string $campo, array $chavesExistentes): bool
    {
        $mapeamento = [
            'nr_total_experiencias' => [
                'PONTUACAO_EXPERIENCIAS',
            ],
            'nr_total_graduacao' => [
                'PONTUACAO_GRADUACAO',
                'PONTUACAO_ESCOLARIDADES',
                'ESCOLARIDADE_ESPECIFICA',
            ],
            'nr_total_posgraduacao' => [
                'PONTUACAO_POS_GRADUACAO',
                'PONTUACAO_ESCOLARIDADES',
                'ESCOLARIDADE_ESPECIFICA',
            ],
            'nr_total_mestrado' => [
                'PONTUACAO_MESTRADO',
                'PONTUACAO_ESCOLARIDADES',
                'ESCOLARIDADE_ESPECIFICA',
            ],
            'nr_total_doutorado' => [
                'PONTUACAO_DOUTORADO',
                'PONTUACAO_ESCOLARIDADES',
                'ESCOLARIDADE_ESPECIFICA',
            ],
            'nr_total_aperfeicoamentos' => [
                'PONTUACAO_CURSOS_APERFEICOAMENTOS',
                'PONTUACAO_APERFEICOAMENTOS',
                'APERFEICOAMENTO_ESPECIFICO',
            ],
        ];

        $prefixos = $mapeamento[$campo] ?? [];

        foreach ($chavesExistentes as $chave) {
            foreach ($prefixos as $prefixo) {
                if ($chave === $prefixo || str_starts_with($chave, $prefixo . '_')) {
                    return true;
                }
            }
        }

        return false;
    }
}
