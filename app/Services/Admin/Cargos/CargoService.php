<?php

declare(strict_types=1);

namespace App\Services\Admin\Cargos;

use App\DTOs\Admin\CargosDTO;
use App\Repositories\Admin\Interfaces\ICargosRepository;
use App\Services\Admin\Base\TransactionalTrait;

class CargoService
{
    use TransactionalTrait;

    public function __construct(
        private ICargosRepository $repository,
        ?\Config\Database $db = null
    ) {
        $this->db = $db ?? \Config\Database::connect();
    }

    /**
     * Salva um novo cargo.
     *
     * @throws \RuntimeException
     */
    public function salvar(CargosDTO $dto): int
    {
        $id = $this->transactional(function () use ($dto) {
            if (! $this->repository->salvar($dto)) {
                $erros = $this->repository->obterErros();
                $mensagens = [];
                foreach ($erros as $campo => $msg) {
                    $mensagens[] = $campo . ': ' . $msg;
                }
                $textoErro = empty($mensagens)
                    ? 'Erro desconhecido ao salvar cargo.'
                    : implode('; ', $mensagens);
                throw new \RuntimeException('Erro ao salvar Cargo: ' . $textoErro);
            }

            $id = $this->repository->obterUltimoId();
            if (empty($id)) {
                throw new \RuntimeException('ID do Cargo não foi gerado');
            }

            return $id;
        });

        return (int) $id;
    }

    /**
     * Atualiza um cargo existente.
     *
     * @throws \RuntimeException
     */
    public function atualizar(int $id, CargosDTO $dto): void
    {
        $this->transactional(function () use ($id, $dto) {
            if (! $this->repository->atualizar($id, $dto)) {
                throw new \RuntimeException('Erro ao atualizar cargo');
            }

            return true;
        });
    }

    /**
     * Remove um cargo.
     *
     * @throws \RuntimeException
     */
    public function deletar(int $id): void
    {
        $this->transactional(function () use ($id) {
            if (! $this->repository->deletar($id)) {
                throw new \RuntimeException('Erro ao excluir o Cargo');
            }
        });
    }

    /**
     * Busca cargo por ID.
     */
    public function buscarPorId(int $id): ?object
    {
        return $this->repository->buscarPorId($id);
    }

    /**
     * Lista todos os cargos.
     *
     * @return array<object>
     */
    public function listarTodos(): array
    {
        return $this->repository->listarTodos();
    }

    /**
     * Lista cargos por secretaria.
     *
     * @return array<object>
     */
    public function listarPorSecretaria(int $secretariaId): array
    {
        return $this->repository->buscarPorSecretaria($secretariaId);
    }

    /**
     * @deprecated Use buscarPorId()
     */
    public function listarCargoPorId(int $id): ?object
    {
        return $this->buscarPorId($id);
    }

    /**
     * @deprecated Use buscarPorId()
     */
    public function listarCargosId($idCargo = null)
    {
        if ($idCargo !== null) {
            return $this->buscarPorId((int) $idCargo);
        }

        return null;
    }
}
