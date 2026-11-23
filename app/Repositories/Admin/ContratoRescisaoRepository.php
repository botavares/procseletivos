<?php

declare(strict_types=1);

namespace App\Repositories\Admin;

use App\Models\Common\ContratosRescisaoModel;
use App\Repositories\Admin\Interfaces\IContratoRescisaoRepository;

/**
 * Implementação de Repository para o domínio Rescisão de Contrato.
 */
class ContratoRescisaoRepository implements IContratoRescisaoRepository
{
    public function __construct(
        private ContratosRescisaoModel $model
    ) {}

    public function buscarPorId(int $id): ?object
    {
        return $this->model->find($id);
    }

    public function buscarPorContrato(int $contratoId): array
    {
        return $this->model->buscarPorContrato($contratoId);
    }

    public function buscarMaisRecentePorContrato(int $contratoId): ?object
    {
        return $this->model->buscarMaisRecentePorContrato($contratoId);
    }

    public function inserir(array $dados): bool|int|string
    {
        return $this->model->insert($dados);
    }

    public function atualizar(int $id, array $dados): bool|int|string
    {
        return $this->model->update($id, $dados);
    }

    public function deletar(int $id): bool
    {
        return $this->model->delete($id);
    }

    public function obterUltimoId(): int
    {
        return (int) $this->model->getInsertID();
    }
}
