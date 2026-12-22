<?php

declare(strict_types=1);

use App\Enums\Admin\ServicoEnum;
use App\Enums\Admin\ServicosUsuariosEnum;

/**
 * Verifica se o usuário logado possui acesso a uma área de serviço (domínio).
 *
 * A área é dada por um ServicoEnum; considera agregados (ex.: 'processos'
 * abrange também documentos e vinculação de cargos). Super administradores
 * e administradores sempre têm acesso.
 */
if (! function_exists('pode_acessar_area')) {
    function pode_acessar_area(ServicoEnum $area): bool
    {
        $session = session();

        if ($session->get('eh_super_admin')) {
            return true;
        }

        // Perfil Administrador possui acesso a todas as permissões automaticamente.
        if ((string) ($session->get('administrador') ?? '0') === '1') {
            return true;
        }

        // Classificacao e consulta de classificacao sao abertas a qualquer operador logado.
        if ($area === ServicoEnum::Classificacao) {
            return true;
        }

        $servicosUser = $session->get('servicos') ?? [];

        foreach ($area->agregados() as $servico) {
            if (! empty($servicosUser[$servico->value])) {
                return true;
            }
        }

        return false;
    }
}

if (! function_exists('pode_acessar_servico')) {
    function pode_acessar_servico(ServicoEnum $servico): bool
    {
        $session = session();

        if ($session->get('eh_super_admin')) {
            return true;
        }

        // Perfil Administrador possui acesso a todas as permissões automaticamente.
        if ((string) ($session->get('administrador') ?? '0') === '1') {
            return true;
        }

        // Consulta de classificação é aberta a qualquer operador logado.
        if ($servico === ServicoEnum::Classificacao) {
            return true;
        }

        $servicos = $session->get('servicos') ?? [];

        return ! empty($servicos[$servico->value]);
    }
}

/**
 * Verifica se o usuário logado possui uma permissão específica.
 *
 * A sessão indexa as permissões pelo valor inteiro do enum (nr_permissao).
 * Super administradores e administradores sempre têm permissão.
 */
if (! function_exists('pode_executar')) {
    function pode_executar(ServicosUsuariosEnum $permissao): bool
    {
        $session = session();

        if ($session->get('eh_super_admin')) {
            return true;
        }

        // Perfil Administrador possui acesso a todas as permissões automaticamente.
        if ((string) ($session->get('administrador') ?? '0') === '1') {
            return true;
        }

        $permissoes = $session->get('permissoes') ?? [];

        return ! empty($permissoes[$permissao->value]);
    }
}
