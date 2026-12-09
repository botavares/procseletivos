<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\ProtocoloDTO;
use App\Models\Admin\ProtocolosModel;
use App\Models\Admin\CandidatosModel;
use App\Models\Admin\CargosModel;
use App\Repositories\Interfaces\IProtocoloRepository;
use App\Services\Interfaces\IProtocoloService;

class ProtocoloService implements IProtocoloService{
    public function __construct(
        private ProtocolosModel $protocoloModel,
        private CandidatosModel $candidatoModel,
        private CargosModel $cargosModel,
        private IProtocoloRepository $protocoloRepository,
    ) {}

    public function buscarOuGerar(int $candidatoId, int $cargoId, int $processoId, ?string $ip = null): ProtocoloDTO
    {
        $dadosCargo = $this->cargosModel
            ->where('pk_id_cargo', $cargoId)
            ->select('fk_id_secretaria')
            ->first();

        $secretariaId = isset($dadosCargo->fk_id_secretaria)
            ? (int) $dadosCargo->fk_id_secretaria
            : null;

        $protocoloExistente = $this->protocoloModel
            ->where('fk_id_cadastrado', $candidatoId)
            ->where('fk_id_cargo', $cargoId)
            ->where('fk_id_processo', $processoId)
            ->where('fk_id_secretaria', $secretariaId)
            ->first();

        $candidato = $this->candidatoModel
            ->where('pk_id_cadastrado', $candidatoId)
            ->first();

        $cpfCandidato = $candidato ? $candidato->ds_cpf : null;

        if ($protocoloExistente) {
            return ProtocoloDTO::fromDados(
                $candidatoId,
                $secretariaId,
                $processoId,
                $cargoId,
                $cpfCandidato,
                $protocoloExistente->ds_protocolo,
                $ip
            );
        }

        return ProtocoloDTO::fromDados(
            $candidatoId,
            $secretariaId,
            $processoId,
            $cargoId,
            $cpfCandidato,
            null,
            $ip
        );
    }

    public function salvar(ProtocoloDTO $dto): bool
    {
        $dados = $dto->toArray();

        $existe = $this->protocoloModel
            ->where('fk_id_cadastrado', $dto->idCadastrado)
            ->where('fk_id_cargo', $dto->idCargo)
            ->where('fk_id_processo', $dto->idProcesso)
            ->where('fk_id_secretaria', $dto->idSecretaria)
            ->first();

        if ($existe) {
            return $this->protocoloModel
                ->where('fk_id_cadastrado', $dto->idCadastrado)
                ->where('fk_id_cargo', $dto->idCargo)
                ->where('fk_id_processo', $dto->idProcesso)
                ->where('fk_id_secretaria', $dto->idSecretaria)
                ->set($dados)
                ->update() !== false;
        }

        return (bool) $this->protocoloModel->insert($dados);
    }

    public function buscarPorCandidato(int $candidatoId): array
    {
        return $this->protocoloRepository->buscarProtocolosDoCandidato($candidatoId);
    }
}
