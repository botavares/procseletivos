<?php

declare(strict_types=1);

namespace App\Services\Admin\Contratos;

use App\DTOs\Admin\ContratoAditivoDTO;
use App\Enums\Admin\ContratoStatusEnum;
use App\Repositories\Admin\Interfaces\IContratoAditivoRepository;
use App\Repositories\Admin\Interfaces\IContratoRepository;
use App\Services\Admin\Base\TransactionalTrait;
use App\Services\Admin\LogsService;
use InvalidArgumentException;
use RuntimeException;

class ContratoAditivoService
{
    use TransactionalTrait;

    public function __construct(
        private IContratoAditivoRepository $aditivoRepository,
        private IContratoRepository $contratoRepository,
        private LogsService $logsService,
    ) {
        $this->db = \Config\Database::connect();
    }

    /**
     * Registra um aditivo e reflete as alterações no contrato principal.
     *
     * Tipo 1: adição de tempo (atualiza dt_data_termino).
     * Tipo 2: alteração de lotação (atualiza fk_id_setor).
     */
    public function aditivar(ContratoAditivoDTO $dto): int
    {
        if ($dto->contratoId <= 0) {
            throw new InvalidArgumentException('ID de contrato inválido.');
        }

        $contrato = $this->contratoRepository->buscarPorId($dto->contratoId);
        if ($contrato === null) {
            throw new RuntimeException('Contrato não encontrado.');
        }

        if ((int) ($contrato->ds_situacao ?? 0) === ContratoStatusEnum::RESCINDIDO->value) {
            throw new RuntimeException('Não é possível aditivar um contrato rescindido.');
        }

        return $this->transactional(function () use ($dto) {
            $dadosAditivo = [
                'fk_id_contrato'      => $dto->contratoId,
                'nm_tipo'             => $dto->tipo,
                'ds_codigo_oficial'   => $dto->codigoOficial,
                'dt_data_inicio'      => $dto->dataInicio?->format('Y-m-d'),
                'ds_data_termino'     => $dto->dataTermino?->format('Y-m-d'),
                'ds_observacao'       => $dto->observacao,
            ];

            $this->aditivoRepository->inserir($dadosAditivo);
            $idAditivo = $this->aditivoRepository->obterUltimoId();

            $dadosContrato = [
                'ds_situacao' => ContratoStatusEnum::ADITIVADO->value,
            ];

            if ($dto->ehAdicaoDeTempo()) {
                $dadosContrato['dt_data_termino'] = $dto->dataTermino->format('Y-m-d');
            }

            if ($dto->ehAlteracaoDeLotacao()) {
                $dadosContrato['fk_id_setor'] = $dto->setorId;
            }

            $this->contratoRepository->atualizar($dto->contratoId, $dadosContrato);

            $this->logsService->inserirLog(
                'Aditivo de Contrato',
                "Aditivo ID {$idAditivo} registrado para o contrato {$dto->contratoId}",
                'tb_contratos_aditivos'
            );

            return $idAditivo;
        });
    }

    /**
     * Lista os aditivos de um contrato.
     */
    public function listarPorContrato(int $contratoId): array
    {
        return $this->aditivoRepository->buscarPorContrato($contratoId);
    }
}
