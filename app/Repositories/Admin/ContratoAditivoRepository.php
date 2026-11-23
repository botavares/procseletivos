<?php

declare(strict_types=1);

namespace App\Repositories\Admin;

use App\Models\Common\ContratosAditivosModel;
use App\Repositories\Admin\Interfaces\IContratoAditivoRepository;

/**
 * Implementação de Repository para o domínio Aditivo de Contrato.
 */
class ContratoAditivoRepository implements IContratoAditivoRepository
{
    public function __construct(
        private ContratosAditivosModel $model
    ) {}

    public function buscarPorId(int $id): ?object
    {
        return $this->model->find($id);
    }

    public function buscarPorContrato(int $contratoId): array
    {
        return $this->model->buscarPorContrato($contratoId);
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
