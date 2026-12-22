<?php

declare(strict_types=1);

namespace App\Repositories\Admin;

use App\DTOs\Admin\UsuarioServicoDTO;
use App\Enums\Admin\ServicosUsuariosEnum;
use App\Models\Admin\ServicoModel;
use App\Models\Admin\ServicoUsuarioModel;
use App\Models\Admin\UsuarioModel;
use App\Repositories\Admin\Interfaces\IUsuarioServicoRepository;

class UsuarioServicoRepository implements IUsuarioServicoRepository
{
    private \CodeIgniter\Database\BaseConnection $db;

    public function __construct(
        private UsuarioModel $usuarioModel,
        private ServicoModel $servicoModel,
        private ServicoUsuarioModel $servicoUsuarioModel,
    ) {
        $this->db = \Config\Database::connect();
    }

    public function listarUsuarios(int $secretariaId): array
    {
        $query = $this->db
            ->table('tb_users')
            ->select([
                'pk_id_user',
                'fk_id_secretaria',
                'ds_nome_user',
                'ds_nick_user',
                'ds_email_user',
                'ds_status_user',
                'ds_administrador',
                'fl_super_admin',
            ])
            ->where('fk_id_secretaria', $secretariaId)
            ->where('ds_status_user', '1')
            ->orderBy('ds_nome_user', 'asc')
            ->get();

        return $query === false ? [] : $query->getResult('object');
    }

    public function buscarUsuarioPorId(int $id, int $secretariaId): ?object
    {
        $query = $this->db
            ->table('tb_users')
            ->select([
                'pk_id_user',
                'fk_id_secretaria',
                'ds_nome_user',
                'ds_nick_user',
                'ds_perfil_user',
                'ds_email_user',
                'ds_status_user',
                'ds_administrador',
                'fl_super_admin',
            ])
            ->where('pk_id_user', $id)
            ->where('fk_id_secretaria', $secretariaId)
            ->get();

        if ($query === false) {
            return null;
        }

        $resultado = $query->getFirstRow('object');

        return $resultado ?: null;
    }

    public function listarServicos(): array
    {
        $query = $this->db
            ->table('tb_servicos')
            ->orderBy('ds_nome_servico', 'asc')
            ->get();

        return $query === false ? [] : $query->getResult('object');
    }

    /**
     * Retorna os valores das permissões (cases do enum) concedidas ao usuário.
     *
     * @return list<int>
     */
    public function listarPermissoesPorUsuario(int $usuarioId): array
    {
        $query = $this->db
            ->table('tb_servicos_usuarios')
            ->select('nr_permissao')
            ->where('fk_id_usuario', $usuarioId)
            ->where('fl_permissao', 1)
            ->get();

        if ($query === false) {
            return [];
        }

        $resultado = $query->getResult('object');

        return array_values(array_filter(
            array_map(static fn ($item) => isset($item->nr_permissao) ? (int) $item->nr_permissao : null, $resultado),
            static fn ($permissao) => $permissao !== null
        ));
    }

    public function salvar(UsuarioServicoDTO $dto, int $secretariaId): bool
    {
        if ($dto->usuarioId > 0) {
            return $this->atualizar($dto, $secretariaId);
        }

        return $this->criar($dto, $secretariaId);
    }

    public function usuarioPertenceASecretaria(int $usuarioId, int $secretariaId): bool
    {
        $query = $this->db
            ->table('tb_users')
            ->select('pk_id_user')
            ->where('pk_id_user', $usuarioId)
            ->where('fk_id_secretaria', $secretariaId)
            ->where('ds_status_user', '1')
            ->get();

        if ($query === false) {
            return false;
        }

        return $query->getNumRows() > 0;
    }

    public function obterErros(): array
    {
        return $this->usuarioModel->errors();
    }

    public function emailJaExiste(string $email, int $secretariaId, int $excetoUsuarioId = 0): bool
    {
        $query = $this->db
            ->table('tb_users')
            ->select('pk_id_user')
            ->where('ds_email_user', $email)
            ->where('fk_id_secretaria', $secretariaId)
            ->where('ds_status_user', '1');

        if ($excetoUsuarioId > 0) {
            $query->where('pk_id_user !=', $excetoUsuarioId);
        }

        $resultado = $query->get();

        return $resultado !== false && $resultado->getNumRows() > 0;
    }

    public function nickJaExiste(string $nick, int $secretariaId, int $excetoUsuarioId = 0): bool
    {
        $query = $this->db
            ->table('tb_users')
            ->select('pk_id_user')
            ->where('ds_nick_user', $nick)
            ->where('fk_id_secretaria', $secretariaId)
            ->where('ds_status_user', '1');

        if ($excetoUsuarioId > 0) {
            $query->where('pk_id_user !=', $excetoUsuarioId);
        }

        $resultado = $query->get();

        return $resultado !== false && $resultado->getNumRows() > 0;
    }

    /**
     * Cria um novo usuário vinculado à secretaria informada.
     */
    private function criar(UsuarioServicoDTO $dto, int $secretariaId): bool
    {
        $dadosUsuario = $dto->toArrayUsuario();
        $dadosUsuario['fk_id_secretaria'] = $secretariaId;
        $dadosUsuario['ds_senha_user']    = $dto->dsSenhaUser;

        $this->usuarioModel->setValidationRules(
            $this->usuarioModel->regrasValidacao('insert')
        );

        $usuarioId = $this->usuarioModel->insert($dadosUsuario);

        if (! is_numeric($usuarioId) || (int) $usuarioId <= 0) {
            return false;
        }

        $this->atualizarVinculos((int) $usuarioId, $dto->permissoesSelecionadas);

        return true;
    }

    /**
     * Atualiza um usuário existente desde que pertença à secretaria informada.
     */
    private function atualizar(UsuarioServicoDTO $dto, int $secretariaId): bool
    {
        $usuarioAtual = $this->buscarUsuarioPorId($dto->usuarioId, $secretariaId);

        if (! $usuarioAtual) {
            return false;
        }

        $dadosUsuario = $dto->toArrayUsuario();

        if ($dto->dsSenhaUser !== '') {
            $dadosUsuario['ds_senha_user'] = $dto->dsSenhaUser;
        }

        $regras = $this->usuarioModel->regrasValidacao('update', $usuarioAtual);

        $this->usuarioModel->setValidationRules($regras);

        $updateResult = $this->usuarioModel->update($dto->usuarioId, $dadosUsuario);

        if (! $updateResult) {
            return false;
        }

        $this->atualizarVinculos($dto->usuarioId, $dto->permissoesSelecionadas);

        $this->incrementarVersaoSessao($dto->usuarioId);

        return true;
    }

    /**
     * Substitui os vínculos de permissões do usuário.
     *
     * @param array<int|string> $permissoes
     */
    private function atualizarVinculos(int $usuarioId, array $permissoes): void
    {
        $this->db
            ->table('tb_servicos_usuarios')
            ->where('fk_id_usuario', $usuarioId)
            ->delete();

        $vinculos = $this->mapearPermissoesParaServicos($permissoes);

        foreach ($vinculos as $vinculo) {
            $this->db
                ->table('tb_servicos_usuarios')
                ->insert([
                    'fk_id_usuario' => $usuarioId,
                    'fk_id_servico' => $vinculo['fk_id_servico'],
                    'nr_permissao'  => $vinculo['nr_permissao'],
                    'fl_permissao'  => 1,
                    'dt_criado'     => date('Y-m-d H:i:s'),
                    'dt_atualizado' => date('Y-m-d H:i:s'),
                ]);
        }
    }

    /**
     * Incrementa a versão de sessão do usuário para que o AdminAuthFilter
     * recarregue as permissões dele no próximo request, sem novo login.
     */
    private function incrementarVersaoSessao(int $usuarioId): void
    {
        $this->db
            ->table('tb_users')
            ->where('pk_id_user', $usuarioId)
            ->set('nr_sessao_versao', 'nr_sessao_versao + 1', false)
            ->update();
    }

    /**
     * Converte uma lista de valores de permissões (nr do enum) em pares
     * servico/permissão, ignorando valores inválidos ou serviços inexistentes.
     *
     * O enum retorna o nome legível do serviço (ds_nome_servico), enquanto
     * ds_codigo_servico é um slug técnico. Por isso o índice é feito pelo
     * nome legível para compatibilizar com ServicosUsuariosEnum::servico().
     *
     * Os valores chegam como strings numéricas via POST e são normalizados.
     *
     * @param array<int|string> $permissoes
     * @return array<array{fk_id_servico:int,nr_permissao:int}>
     */
    private function mapearPermissoesParaServicos(array $permissoes): array
    {
        $servicosAtivos = [];
        $query = $this->db
            ->table('tb_servicos')
            ->select('pk_id_servico, ds_nome_servico')
            ->where('fl_ativo', 1)
            ->get();

        if ($query !== false) {
            foreach ($query->getResult('object') as $row) {
                $servicosAtivos[(string) $row->ds_nome_servico] = (int) $row->pk_id_servico;
            }
        }

        $vinculos = [];
        foreach ($permissoes as $valorPermissao) {
            $case = ServicosUsuariosEnum::tryFrom((int) $valorPermissao);

            if ($case === null) {
                log_message(
                    'warning',
                    'Valor de permissão desconhecido ignorado ao salvar vínculos: ' . (string) $valorPermissao
                );
                continue;
            }

            $nomeServico = $case->servico()->nome();
            if (! isset($servicosAtivos[$nomeServico])) {
                continue;
            }

            $vinculos[] = [
                'fk_id_servico' => $servicosAtivos[$nomeServico],
                'nr_permissao'  => $case->value,
            ];
        }

        return $vinculos;
    }
}
