<?php

declare(strict_types=1);

namespace App\Services\Admin\Contratos;

use App\DTOs\Admin\ContratoRescisaoDTO;
use App\Enums\Admin\ContratoStatusEnum;
use App\Repositories\Admin\Interfaces\IContratoRepository;
use App\Repositories\Admin\Interfaces\IContratoRescisaoRepository;
use App\Services\Admin\Base\TransactionalTrait;
use App\Services\Admin\LogsService;
use CodeIgniter\Database\BaseConnection;
use InvalidArgumentException;
use RuntimeException;

class ContratoRescisaoService
{
    use TransactionalTrait;

    public function __construct(
        private IContratoRescisaoRepository $rescisaoRepository,
        private IContratoRepository $contratoRepository,
        private LogsService $logsService,
        ?BaseConnection $db = null,
    ) {
        $this->db = $db ?? \Config\Database::connect();
    }

    /**
     * Registra uma rescisão e atualiza o status do contrato.
     *
     * Importante: a data de término original do contrato (dt_data_termino)
     * NÃO é alterada. A data da rescisão é armazenada em tb_contratos_rescisao.
     */
    public function rescindir(ContratoRescisaoDTO $dto): int
    {
        if ($dto->contratoId <= 0) {
            throw new InvalidArgumentException('ID de contrato inválido.');
        }

        $contrato = $this->contratoRepository->buscarPorId($dto->contratoId);
        if ($contrato === null) {
            throw new RuntimeException('Contrato não encontrado.');
        }

        if ((int) ($contrato->ds_situacao ?? 0) === ContratoStatusEnum::RESCINDIDO->value) {
            throw new RuntimeException('O contrato já está rescindido.');
        }

        return $this->transactional(function () use ($dto) {
            $dadosRescisao = [
                'fk_id_contrato' => $dto->contratoId,
                'ds_codigo_oficial' => $dto->codigoOficial,
                'dt_rescisao'    => $dto->dataRescisao->format('Y-m-d'),
                'ds_observacao'  => $dto->observacao,
            ];

            $this->rescisaoRepository->inserir($dadosRescisao);
            $idRescisao = $this->rescisaoRepository->obterUltimoId();

            $this->contratoRepository->atualizar($dto->contratoId, [
                'ds_situacao' => ContratoStatusEnum::RESCINDIDO->value,
            ]);

            $mensagem = "Rescisão ID {$idRescisao} registrada para o contrato {$dto->contratoId} em " . $dto->dataRescisao->format('d/m/Y');
            if (!empty($dto->observacao)) {
                $mensagem .= " - Observação: {$dto->observacao}";
            }

            $this->logsService->inserirLog(
                'Rescisão de Contrato',
                $mensagem,
                'tb_contratos_rescisao'
            );

            return $idRescisao;
        });
    }

    /**
     * Lista as rescisões de um contrato.
     */
    public function listarPorContrato(int $contratoId): array
    {
        return $this->rescisaoRepository->buscarPorContrato($contratoId);
    }

    /**
     * Retorna a rescisão mais recente de um contrato.
     */
    public function buscarMaisRecentePorContrato(int $contratoId): ?object
    {
        return $this->rescisaoRepository->buscarMaisRecentePorContrato($contratoId);
    }
}
