<?php

declare(strict_types=1);

namespace App\DTOs\Admin;

/**
 * DTO para transporte de dados de usuários e seus serviços vinculados.
 */
class UsuarioServicoDTO
{
    /**
     * @param array<int|string> $permissoesSelecionadas
     */
    public function __construct(
        public int $usuarioId = 0,
        public string $dsNomeUser = '',
        public string $dsNickUser = '',
        public string $dsPerfilUser = '0',
        public string $dsEmailUser = '',
        public string $dsStatusUser = '1',
        public string $dsAdministrador = '0',
        public string $flSuperAdmin = '0',
        public string $dsSenhaUser = '',
        public string $dsConfirmaSenha = '',
        public array $permissoesSelecionadas = [],
    ) {}

    /**
     * Cria um DTO a partir de um array vindo do formulário.
     *
     * @param array<string, mixed> $dados
     */
    public static function fromArray(array $dados): self
    {
        $permissoes = $dados['permissoes'] ?? [];

        if (! is_array($permissoes)) {
            $permissoes = [];
        }

        $permissoes = array_values(array_filter($permissoes, 'is_string'));

        return new self(
            usuarioId: isset($dados['pk_id_user']) ? (int) $dados['pk_id_user'] : 0,
            dsNomeUser: (string) ($dados['ds_nome_user'] ?? ''),
            dsNickUser: (string) ($dados['ds_nick_user'] ?? ''),
            dsPerfilUser: (string) ($dados['ds_perfil_user'] ?? '0'),
            dsEmailUser: (string) ($dados['ds_email_user'] ?? ''),
            dsStatusUser: (string) ($dados['ds_status_user'] ?? '1'),
            dsAdministrador: (string) ($dados['ds_administrador'] ?? '0'),
            flSuperAdmin: (string) ($dados['fl_super_admin'] ?? '0'),
            dsSenhaUser: (string) ($dados['ds_senha_user'] ?? ''),
            dsConfirmaSenha: (string) ($dados['ds_confirma_senha'] ?? ''),
            permissoesSelecionadas: $permissoes,
        );
    }

    /**
     * Retorna os dados do usuário prontos para atualização no Model.
     *
     * @return array<string, mixed>
     */
    public function toArrayUsuario(): array
    {
        return [
            'ds_nome_user'            => $this->dsNomeUser,
            'ds_nick_user'            => $this->dsNickUser,
            'ds_perfil_user'          => $this->dsPerfilUser,
            'ds_email_user'           => $this->dsEmailUser,
            'ds_status_user'          => $this->dsStatusUser,
            'ds_administrador'        => $this->dsAdministrador,
            'fl_super_admin'          => $this->flSuperAdmin,
        ];
    }
}
