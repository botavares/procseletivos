<?php

declare(strict_types=1);

namespace App\Services\Admin;

use App\Enums\Admin\ServicosUsuariosEnum;
use CodeIgniter\Database\BaseConnection;
use Config\Database;

/**
 * Service responsável por montar os arrays de permissões do usuário
 * que serão armazenados na sessão após o login.
 */
class PermissaoService
{
    private BaseConnection $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    /**
     * Retorna os dados de permissões para armazenar na sessão.
     *
     * @return array{
     *     eh_super_admin: bool,
     *     servicos: array<string, true>,
     *     permissoes: array<int, true>,
     *     sessao_versao: int|null
     * }
     */
    public function obterPermissoesSessao(int $usuarioId, int $flSuperAdmin): array
    {
        if ((bool) $flSuperAdmin) {
            return [
                'eh_super_admin' => true,
                'servicos'       => $this->servicosAtivos(),
                'permissoes'     => $this->todasPermissoes(),
                'sessao_versao'  => $this->versaoSessao($usuarioId),
            ];
        }

        $permissoesUsuario = $this->buscarPermissoesUsuario($usuarioId);

        return [
            'eh_super_admin' => false,
            'servicos'       => $this->mapearServicos($permissoesUsuario),
            'permissoes'     => $this->mapearPermissoes($permissoesUsuario),
            'sessao_versao'  => $this->versaoSessao($usuarioId),
        ];
    }

    /**
     * Indica se a sessão do usuário está desatualizada em relação às
     * permissões vigentes (nr_sessao_versao divergiu de sessao_versao).
     *
     * Sem coluna de versão/registro no banco, não considera desatualizada.
     */
    public function sessaoDesatualizada(int $usuarioId, int|string|null $versaoNaSessao): bool
    {
        $versaoBanco = $this->versaoSessao($usuarioId);

        if ($versaoBanco === null) {
            return false;
        }

        return (string) $versaoBanco !== (string) $versaoNaSessao;
    }

    /**
     * Retorna o estado atual de super administrador do usuário.
     */
    public function usuarioSuperAdmin(int $usuarioId): bool
    {
        if ($usuarioId <= 0) {
            return false;
        }

        $query = $this->db
            ->table('tb_users')
            ->select('fl_super_admin')
            ->where('pk_id_user', $usuarioId)
            ->get();

        if ($query === false) {
            return false;
        }

        $row = $query->getFirstRow();

        return $row !== null && (int) $row->fl_super_admin === 1;
    }

    /**
     * Versão vigente das permissões do usuário (nr_sessao_versao).
     */
    private function versaoSessao(int $usuarioId): ?int
    {
        if ($usuarioId <= 0) {
            return null;
        }

        $query = $this->db
            ->table('tb_users')
            ->select('nr_sessao_versao')
            ->where('pk_id_user', $usuarioId)
            ->get();

        if ($query === false) {
            return null;
        }

        $row = $query->getFirstRow();

        return $row !== null ? (int) $row->nr_sessao_versao : null;
    }

    /**
     * Busca as permissões reais do usuário junto com o código do serviço.
     *
     * @return array<object{ds_codigo_servico:string,nr_permissao:int|null}>
     */
    private function buscarPermissoesUsuario(int $usuarioId): array
    {
        $query = $this->db
            ->table('tb_servicos_usuarios su')
            ->select('s.ds_codigo_servico, su.nr_permissao')
            ->join('tb_servicos s', 's.pk_id_servico = su.fk_id_servico')
            ->where('su.fk_id_usuario', $usuarioId)
            ->where('su.fl_permissao', 1)
            ->where('s.fl_ativo', 1)
            ->get();

        if ($query === false) {
            return [];
        }

        return $query->getResult();
    }

    /**
     * @param array<object{ds_codigo_servico:string,nr_permissao:int|null}> $permissoesUsuario
     *
     * @return array<string, true>
     */
    private function mapearServicos(array $permissoesUsuario): array
    {
        $resultado = [];
        foreach ($permissoesUsuario as $row) {
            $resultado[(string) $row->ds_codigo_servico] = true;
        }

        return $resultado;
    }

    /**
     * Mapeia as permissões reais persistidas no banco.
     *
     * @param array<object{ds_codigo_servico:string,nr_permissao:int|null}> $permissoesUsuario
     *
     * @return array<int, true>
     */
    private function mapearPermissoes(array $permissoesUsuario): array
    {
        $resultado = [];
        foreach ($permissoesUsuario as $row) {
            $permissao = isset($row->nr_permissao) ? (int) $row->nr_permissao : null;
            if ($permissao === null || $permissao === 0) {
                continue;
            }
            $resultado[$permissao] = true;
        }

        return $resultado;
    }

    /**
     * @return array<string, true>
     */
    private function servicosAtivos(): array
    {
        $query = $this->db
            ->table('tb_servicos')
            ->select('ds_codigo_servico')
            ->where('fl_ativo', 1)
            ->get();

        if ($query === false) {
            return [];
        }

        $resultado = [];
        foreach ($query->getResult() as $row) {
            $resultado[(string) $row->ds_codigo_servico] = true;
        }

        return $resultado;
    }

    /**
     * @return array<int, true>
     */
    private function todasPermissoes(): array
    {
        $resultado = [];
        foreach (ServicosUsuariosEnum::cases() as $permissao) {
            $resultado[$permissao->value] = true;
        }

        return $resultado;
    }
}
