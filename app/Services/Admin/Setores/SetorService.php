<?php

declare(strict_types=1);

namespace App\Services\Admin\Setores;

use App\DTOs\Admin\SetoresDTO;
use App\Models\Common\SetoresModel;

class SetorService
{
    public function __construct(
        private SetoresModel $setoresModel,
    ) {}

    /**
     * Lista todos os setores com o nome da secretaria vinculada.
     *
     * @return array<object>
     */
    public function listarComSecretarias(): array
    {
        return $this->setoresModel->setoresSecretarias();
    }

    /**
     * Busca um setor pelo ID.
     *
     * @return object|null
     */
    public function buscarPorId(int $id): ?object
    {
        $setor = $this->setoresModel->setorSecretaria($id);

        return $setor ?: null;
    }

    /**
     * Cria um novo setor a partir do DTO.
     *
     * @return bool|int|string
     */
    public function criar(SetoresDTO $dto): bool|int|string
    {
        return $this->setoresModel->insert($dto->toArray());
    }

    /**
     * Atualiza um setor existente a partir do DTO.
     */
    public function atualizar(SetoresDTO $dto): bool
    {
        if ($dto->pkIdSetor === null) {
            return false;
        }

        return $this->setoresModel->update($dto->pkIdSetor, $dto->toArray());
    }

    /**
     * Exclui um setor pelo ID.
     */
    public function deletar(int $id): bool
    {
        return $this->setoresModel->delete($id);
    }

    /**
     * Retorna os erros de validação do model.
     *
     * @return array<string, string>
     */
    public function erros(): array
    {
        return $this->setoresModel->errors();
    }
}
