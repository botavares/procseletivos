<?php

declare(strict_types=1);

namespace App\Repositories\Admin\Interfaces;

use App\DTOs\Admin\CargosDTO;

interface ICargosRepository
{
    /**
     * Lista todos os cargos.
     *
     * @return array<object>
     */
    public function listarTodos(): array;

    /**
     * Busca um cargo pelo ID.
     */
    public function buscarPorId(int $id): ?object;

    /**
     * Busca cargos por secretaria.
     *
     * @return array<object>
     */
    public function buscarPorSecretaria(int $secretariaId): array;

    /**
     * Salva um novo cargo.
     */
    public function salvar(CargosDTO $dto): bool;

    /**
     * Obtém o último ID inserido.
     */
    public function obterUltimoId(): int;

    /**
     * Atualiza um cargo existente.
     */
    public function atualizar(int $id, CargosDTO $dto): bool;

    /**
     * Remove um cargo.
     */
    public function deletar(int $id): bool;

    /**
     * Retorna erros do Model após uma operação.
     */
    public function obterErros(): array;
}
