<?php

declare(strict_types=1);

namespace App\Repositories\Admin\Interfaces;

use App\DTOs\Admin\UsuarioServicoDTO;

interface IUsuarioServicoRepository
{
    /**
     * Lista os usuários ativos da secretaria informada.
     *
     * @return array<object>
     */
    public function listarUsuarios(int $secretariaId): array;

    /**
     * Busca um usuário pelo ID, desde que pertença à secretaria informada.
     */
    public function buscarUsuarioPorId(int $id, int $secretariaId): ?object;

    /**
     * Retorna todos os serviços cadastrados ordenados por nome.
     *
     * @return array<object>
     */
    public function listarServicos(): array;

    /**
     * Retorna os nomes das permissões (cases do enum) concedidas ao usuário.
     *
     * @return array<string>
     */
    public function listarPermissoesPorUsuario(int $usuarioId): array;

    /**
     * Cria ou atualiza o usuário e seus serviços vinculados.
     * Se dto->usuarioId for 0, cria um novo usuário vinculado à secretaria informada.
     */
    public function salvar(UsuarioServicoDTO $dto, int $secretariaId): bool;

    /**
     * Verifica se existe um usuário ativo com o ID informado na secretaria informada.
     */
    public function usuarioPertenceASecretaria(int $usuarioId, int $secretariaId): bool;

    /**
     * Verifica se já existe outro usuário ativo com o e-mail informado
     * na mesma secretaria, exceto o próprio usuário em alterações.
     */
    public function emailJaExiste(string $email, int $secretariaId, int $excetoUsuarioId = 0): bool;

    /**
     * Verifica se já existe outro usuário ativo com o nick informado
     * na mesma secretaria, exceto o próprio usuário em alterações.
     */
    public function nickJaExiste(string $nick, int $secretariaId, int $excetoUsuarioId = 0): bool;

    /**
     * Retorna erros de validação do model de usuário.
     *
     * @return array<string, string>
     */
    public function obterErros(): array;
}
