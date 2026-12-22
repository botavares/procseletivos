<?php

declare(strict_types=1);

namespace App\Services\Admin\Usuarios;

use App\DTOs\Admin\UsuarioServicoDTO;
use App\Enums\Admin\ServicosUsuariosEnum;
use App\Repositories\Admin\Interfaces\IUsuarioServicoRepository;

class UsuarioServicoService
{
    /** @var array<string, string> */
    private array $erros = [];

    public function __construct(
        private IUsuarioServicoRepository $repository,
    ) {}

    /**
     * Retorna os dados necessários para o grid de usuários da secretaria informada.
     */
    public function listarUsuarios(int $secretariaId): array
    {
        return $this->repository->listarUsuarios($secretariaId);
    }

    /**
     * Retorna os dados para montar o formulário de edição.
     */
    public function buscarParaEdicao(int $id, int $secretariaId): ?array
    {
        $usuario = $this->repository->buscarUsuarioPorId($id, $secretariaId);

        if (! $usuario) {
            return null;
        }

        return [
            'usuario'           => $usuario,
            'servicos'          => $this->repository->listarServicos(),
            'permissoesPorServico' => ServicosUsuariosEnum::porServico(),
            'permissoesUsuario' => $this->repository->listarPermissoesPorUsuario($id),
        ];
    }

    /**
     * Retorna os dados para montar o formulário de criação.
     */
    public function buscarParaCriacao(): array
    {
        return [
            'usuario'           => (object) [
                'pk_id_user'       => 0,
                'fk_id_secretaria' => 0,
                'ds_nome_user'     => '',
                'ds_nick_user'     => '',
                'ds_perfil_user'   => '0',
                'ds_email_user'    => '',
                'ds_status_user'   => '1',
                'ds_administrador' => '0',
                'fl_super_admin'   => '0',
            ],
            'servicos'          => $this->repository->listarServicos(),
            'permissoesPorServico' => ServicosUsuariosEnum::porServico(),
            'permissoesUsuario' => [],
        ];
    }

    /**
     * Cria ou atualiza o usuário e seus serviços vinculados.
     * Novos usuários são sempre vinculados à secretaria informada.
     */
    public function salvar(UsuarioServicoDTO $dto, int $secretariaId): bool
    {
        $this->erros = [];

        if (! $this->senhaValida($dto)) {
            return false;
        }

        if (! $this->unicidadeValida($dto, $secretariaId)) {
            return false;
        }

        if (! $this->repository->salvar($dto, $secretariaId)) {
            $this->erros = $this->repository->obterErros();
            return false;
        }

        return true;
    }

    /**
     * Valida confirmação de senha para criação ou alteração.
     */
    private function senhaValida(UsuarioServicoDTO $dto): bool
    {
        $senha    = $dto->dsSenhaUser;
        $confirma = $dto->dsConfirmaSenha;

        if ($dto->usuarioId === 0) {
            if ($senha === '' || $confirma === '') {
                $this->erros['ds_senha_user'] = 'A senha e a confirmação são obrigatórias.';
                return false;
            }
        } elseif ($senha === '' && $confirma === '') {
            return true;
        }

        if ($senha !== $confirma) {
            $this->erros['ds_senha_user'] = 'A senha e a confirmação não conferem.';
            return false;
        }

        return true;
    }

    /**
     * Verifica se e-mail e nick já estão em uso por outro usuário ativo.
     * Na alteração, ignora o próprio usuário.
     */
    private function unicidadeValida(UsuarioServicoDTO $dto, int $secretariaId): bool
    {
        $valido = true;
        $exceto = $dto->usuarioId > 0 ? $dto->usuarioId : 0;

        if ($this->repository->emailJaExiste($dto->dsEmailUser, $secretariaId, $exceto)) {
            $this->erros['ds_email_user'] = 'O campo ds_email_user deve conter um valor único.';
            $valido = false;
        }

        if ($this->repository->nickJaExiste($dto->dsNickUser, $secretariaId, $exceto)) {
            $this->erros['ds_nick_user'] = 'O campo ds_nick_user deve conter um valor único.';
            $valido = false;
        }

        return $valido;
    }

    /**
     * Verifica se o usuário informado pertence à secretaria informada.
     */
    public function usuarioPertenceASecretaria(int $usuarioId, int $secretariaId): bool
    {
        return $this->repository->usuarioPertenceASecretaria($usuarioId, $secretariaId);
    }

    /**
     * Retorna os erros acumulados do service ou do repository.
     *
     * @return array<string, string>
     */
    public function erros(): array
    {
        return $this->erros;
    }
}
