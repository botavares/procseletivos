<?php

declare(strict_types=1);

namespace App\Services\Admin\Contratos;

use App\DTOs\Admin\ContratosDTO;
use App\Enums\Admin\ContratoStatusEnum;
use App\Repositories\Admin\Interfaces\IContratoRepository;
use App\Repositories\Admin\Interfaces\IContratoRescisaoRepository;
use App\Services\Admin\Base\TransactionalTrait;
use App\Services\Admin\Convocados\ConvocadosService;
use App\Services\Admin\LogsService;
use InvalidArgumentException;
use RuntimeException;

class ContratoService
{
    use TransactionalTrait;

    public function __construct(
        private IContratoRepository $repository,
        private IContratoRescisaoRepository $rescisaoRepository,
        private LogsService $logsService,
        private ConvocadosService $convocadosService,
    ) {
        $this->db = \Config\Database::connect();
    }

    public function resgatarPorId(int $id): ?object
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('ID de contrato inválido.');
        }

        return $this->repository->buscarPorId($id);
    }

    /**
     * Indica se o candidato possui ao menos um contrato ativo ou aditivado.
     */
    public function possuiContratoAtivo(int $candidatoId): bool
    {
        $contratos = $this->repository->buscarPorCandidato($candidatoId);

        foreach ($contratos as $contrato) {
            if (in_array((int) ($contrato->ds_situacao ?? 0), [
                ContratoStatusEnum::ATIVO->value,
                ContratoStatusEnum::ADITIVADO->value,
            ], true)) {
                return true;
            }
        }

        return false;
    }

    public function contratar(ContratosDTO $dto): int
    {
        if ($dto->candidatoId <= 0 || $dto->processoId <= 0 || $dto->cargoId <= 0) {
            throw new InvalidArgumentException('Processo, candidato e cargo devem ser informados.');
        }

        $ativos = $this->repository->buscarPorCandidato($dto->candidatoId);
        $ativos = array_filter(
            $ativos,
            static fn ($c) => in_array((int) ($c->ds_situacao ?? 0), [
                ContratoStatusEnum::ATIVO->value,
                ContratoStatusEnum::ADITIVADO->value,
            ], true)
        );

        if (!empty($ativos)) {
            throw new RuntimeException('O candidato já possui um contrato ativo.');
        }

        return $this->transactional(function () use ($dto) {
            $dados = [
                'nm_numero_contrato' => $dto->numeroContrato,
                'nm_ano_contrato'    => $dto->anoContrato,
                'fk_id_processo'     => $dto->processoId,
                'fk_id_candidato'    => $dto->candidatoId,
                'fk_id_cargo'        => $dto->cargoId,
                'fk_id_setor'        => $dto->setorId,
                'ds_codigo_oficial'  => $dto->codigoOficial,
                'dt_data_inicio'     => $dto->dataInicio->format('Y-m-d'),
                'dt_data_termino'    => $dto->dataTermino->format('Y-m-d'),
                'ds_situacao'        => $dto->situacao ?? ContratoStatusEnum::ATIVO->value,
            ];

            $this->repository->inserir($dados);

            $id = $this->repository->obterUltimoId();

            $this->convocadosService->contratarCandidato(
                $dto->processoId,
                $dto->cargoId,
                $dto->candidatoId
            );

            $this->logsService->inserirLog(
                'Cadastro de Contrato',
                "Contrato ID {$id} cadastrado para o candidato {$dto->candidatoId}",
                'tb_contratos'
            );

            return $id;
        });
    }

    public function alterar(int $id, ContratosDTO $dto): void
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('ID de contrato inválido.');
        }

        $existente = $this->repository->buscarPorId($id);
        if ($existente === null) {
            throw new RuntimeException('Contrato não encontrado.');
        }

        $this->transactional(function () use ($id, $dto) {
            $dados = [
                'nm_numero_contrato' => $dto->numeroContrato,
                'nm_ano_contrato'    => $dto->anoContrato,
                'fk_id_processo'     => $dto->processoId,
                'fk_id_candidato'    => $dto->candidatoId,
                'fk_id_cargo'        => $dto->cargoId,
                'fk_id_setor'        => $dto->setorId,
                'dt_data_inicio'     => $dto->dataInicio->format('Y-m-d'),
                'dt_data_termino'    => $dto->dataTermino->format('Y-m-d'),
                'ds_situacao'        => $dto->situacao,
                'ds_codigo_oficial'  => $dto->codigoOficial,
            ];

            $this->repository->atualizar($id, $dados);

            $this->logsService->inserirLog(
                'Alteração de Contrato',
                "Contrato ID {$id} alterado",
                'tb_contratos'
            );
        });
    }

    public function deletar(int $id): void
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('ID de contrato inválido.');
        }

        $existente = $this->repository->buscarPorId($id);
        if ($existente === null) {
            throw new RuntimeException('Contrato não encontrado.');
        }

        $this->transactional(function () use ($id) {
            $this->repository->deletar($id);

            $this->logsService->inserirLog(
                'Exclusão de Contrato',
                "Contrato ID {$id} excluído",
                'tb_contratos'
            );
        });
    }

    /**
     * Rescinde um contrato ativo antes do término.
     *
     * A data de término original do contrato (dt_data_termino) é preservada.
     * A data da rescisão é armazenada na tabela tb_contratos_rescisao.
     */
    public function rescindir(int $id, \DateTimeImmutable $dataRescisao, ?string $observacao = null): void
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('ID de contrato inválido.');
        }

        $existente = $this->repository->buscarPorId($id);
        if ($existente === null) {
            throw new RuntimeException('Contrato não encontrado.');
        }

        if ((int) ($existente->ds_situacao ?? 0) === ContratoStatusEnum::RESCINDIDO->value) {
            throw new RuntimeException('O contrato já está rescindido.');
        }

        $this->transactional(function () use ($id, $dataRescisao, $observacao) {
            $this->rescisaoRepository->inserir([
                'fk_id_contrato' => $id,
                'dt_rescisao'    => $dataRescisao->format('Y-m-d'),
                'ds_observacao'  => $observacao,
            ]);

            $idRescisao = $this->rescisaoRepository->obterUltimoId();

            $this->repository->atualizar($id, [
                'ds_situacao' => ContratoStatusEnum::RESCINDIDO->value,
            ]);

            $mensagem = "Contrato ID {$id} rescindido em " . $dataRescisao->format('d/m/Y');
            if (!empty($observacao)) {
                $mensagem .= " - Observação: {$observacao}";
            }

            $this->logsService->inserirLog(
                'Rescisão de Contrato',
                "Rescisão ID {$idRescisao} registrada. {$mensagem}",
                'tb_contratos_rescisao'
            );
        });
    }

    /**
     * Marca contratos com data de término ultrapassada e ainda ativos/aditivados como
     * rescindidos.
     */
    public function verificarContratosVencidos(): int
    {
        $ativos = $this->repository->buscarAtivos();
        $hoje = new \DateTimeImmutable();
        $atualizados = 0;

        foreach ($ativos as $contrato) {
            $termino = !empty($contrato->dt_data_termino)
                ? new \DateTimeImmutable($contrato->dt_data_termino)
                : null;

            if ($termino !== null && $termino < $hoje) {
                $this->repository->atualizar((int) $contrato->pk_id_contrato, [
                    'ds_situacao' => ContratoStatusEnum::RESCINDIDO->value,
                ]);
                $atualizados++;
            }
        }

        return $atualizados;
    }
}
