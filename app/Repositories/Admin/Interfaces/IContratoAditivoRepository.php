<?php

declare(strict_types=1);

namespace App\Repositories\Admin\Interfaces;

/**
 * Contrato para operações de persistência de Aditivos de Contratos.
 */
interface IContratoAditivoRepository
{
    /**
     * Busca aditivo pelo ID.
     */
    public function buscarPorId(int $id): ?object;

    /**
     * Lista todos os aditivos de um contrato.
     */
    public function buscarPorContrato(int $contratoId): array;

    /**
     * Insere um novo aditivo.
     */
    public function inserir(array $dados): bool|int|string;

    /**
     * Atualiza um aditivo existente.
     */
    public function atualizar(int $id, array $dados): bool|int|string;

    /**
     * Remove um aditivo.
     */
    public function deletar(int $id): bool;

    /**
     * Retorna o último ID inserido.
     */
    public function obterUltimoId(): int;
}
