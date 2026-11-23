<?php

declare(strict_types=1);

namespace App\Repositories\Admin\Interfaces;

/**
 * Contrato para operações de persistência de Rescisões de Contratos.
 */
interface IContratoRescisaoRepository
{
    /**
     * Busca rescisão pelo ID.
     */
    public function buscarPorId(int $id): ?object;

    /**
     * Lista todas as rescisões de um contrato.
     */
    public function buscarPorContrato(int $contratoId): array;

    /**
     * Busca a rescisão mais recente de um contrato.
     */
    public function buscarMaisRecentePorContrato(int $contratoId): ?object;

    /**
     * Insere uma nova rescisão.
     */
    public function inserir(array $dados): bool|int|string;

    /**
     * Atualiza uma rescisão existente.
     */
    public function atualizar(int $id, array $dados): bool|int|string;

    /**
     * Remove uma rescisão.
     */
    public function deletar(int $id): bool;

    /**
     * Retorna o último ID inserido.
     */
    public function obterUltimoId(): int;
}
