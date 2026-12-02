<?php

declare(strict_types=1);

namespace App\Repositories\Admin;

use App\DTOs\Admin\CargosDTO;
use App\Models\Admin\CargosModel;
use App\Repositories\Admin\Interfaces\ICargosRepository;

class CargosRepository implements ICargosRepository
{
    public function __construct(
        private CargosModel $model
    ) {}

    public function listarTodos(): array
    {
        return $this->model->findAll();
    }

    public function buscarPorId(int $id): ?object
    {
        return $this->model->find($id);
    }

    public function buscarPorSecretaria(int $secretariaId): array
    {
        return $this->model
            ->where('fk_id_secretaria', $secretariaId)
            ->orderBy('ds_nome_cargo', 'asc')
            ->findAll();
    }

    public function salvar(CargosDTO $dto): bool
    {
        return $this->model->save($dto->toArray());
    }

    public function obterUltimoId(): int
    {
        return (int) $this->model->getInsertID();
    }

    public function atualizar(int $id, CargosDTO $dto): bool
    {
        return $this->model->update($id, $dto->toArray());
    }

    public function deletar(int $id): bool
    {
        return $this->model->delete($id);
    }

    public function obterErros(): array
    {
        return $this->model->errors();
    }
}
