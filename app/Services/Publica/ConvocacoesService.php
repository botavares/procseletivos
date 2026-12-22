<?php

declare(strict_types=1);

namespace App\Services\Publica;

use App\Enums\SituacaoCandidatosEnum;
use App\Repositories\Publica\Interfaces\IConvocacoesRepository;
use App\Services\Publica\Interfaces\IConvocacoesService;

class ConvocacoesService implements IConvocacoesService
{
    public function __construct(
        private readonly IConvocacoesRepository $repository,
    ) {
    }

    /**
     * {@inheritDoc}
     */
    public function listarPorProcesso(int $processoId): array
    {
        helper('edital');

        $convocacoes = $this->repository->listarPorProcesso($processoId);
        $resultado = [];

        foreach ($convocacoes as $convocacao) {
            $convocados = $this->repository->listarConvocadosPorConvocacao(
                (int) $convocacao['pk_id_convocacao']
            );

            $lista = [];
            foreach ($convocados as $convocado) {
                $candidatoId = (int) $convocado['fk_id_candidato'];
                $cargoId     = (int) $convocacao['fk_id_cargo'];

                $situacaoAtual = $this->repository->buscarSituacao($processoId, $cargoId, $candidatoId);
                if (!empty($situacaoAtual['nm_id_situacao'])
                    && (int) $situacaoAtual['nm_id_situacao'] === SituacaoCandidatosEnum::DESCLASSIFICADO->value
                ) {
                    continue;
                }

                $classificacao = $this->repository->buscarClassificacao($processoId, $cargoId, $candidatoId);
                $condicao      = (int) $convocado['nm_tipo'] === 1 ? 'TITULAR' : 'SUPLENTE';

                $posicao = isset($classificacao['ds_posicao']) && is_numeric($classificacao['ds_posicao'])
                    ? (int) $classificacao['ds_posicao']
                    : PHP_INT_MAX;

                $lista[] = [
                    'c'   => $classificacao['ds_posicao'] ?? '—',
                    'pos' => $posicao,
                    'nm'  => $convocado['ds_nome'] ?? 'Não informado',
                    'cg'  => $convocacao['ds_nome_cargo'] ?? 'Não informado',
                    'cd'  => $condicao,
                ];
            }

            usort($lista, static function (array $a, array $b): int {
                // Titulares (TITULAR) antes de suplentes (SUPLENTE)
                $aEhTitular = ($a['cd'] ?? '') === 'TITULAR' ? 0 : 1;
                $bEhTitular = ($b['cd'] ?? '') === 'TITULAR' ? 0 : 1;

                if ($aEhTitular !== $bEhTitular) {
                    return $aEhTitular <=> $bEhTitular;
                }

                return $a['pos'] <=> $b['pos'];
            });

            // Chamamento sem convocados elegíveis (desmarcados ou desclassificados)
            // não aparece no portal: a aba se comporta como se não houvesse convocação.
            if ($lista === []) {
                continue;
            }

            $dataPublicacao = !empty($convocacao['dt_data_publicacao'])
                ? date('d/m/Y', strtotime((string) $convocacao['dt_data_publicacao']))
                : null;

            $resultado[] = [
                'n'       => formatarNumeroEdital(
                    ((string) ($convocacao['nm_numero_convocacao'] ?? ''))
                    . ((string) ($convocacao['nm_ano_convocacao'] ?? ''))
                ) ?? '—',
                'dt'      => $dataPublicacao,
                'ed'      => $convocacao['ds_codigo_oficial'] ?? null,
                'link'    => $convocacao['ds_link'] ?? null,
                'arquivo' => $convocacao['ds_arquivo'] ?? null,
                'q'       => count($lista),
                'lista'   => $lista,
            ];
        }

        return $resultado;
    }
}
