<?php

declare(strict_types=1);

namespace App\Traits\Admin;

use App\Enums\Admin\ServicoEnum;
use App\Enums\Admin\ServicosUsuariosEnum;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Trait para controllers do admin centralizarem verificações de acesso.
 */
trait AutorizacaoTrait
{
    /**
     * Verifica se o usuário logado pode acessar o serviço informado.
     * Caso contrário, redireciona para a dashboard com mensagem de erro.
     */
    protected function verificarAcessoServico(ServicoEnum $servico): ?RedirectResponse
    {
        if (! pode_acessar_servico($servico)) {
            return redirect()->to(base_url_adm('Dashboard'))->with('error', 'Você não tem permissão para acessar esta área.');
        }

        return null;
    }

    /**
     * Verifica se o usuário logado possui a permissão específica informada.
     * Caso contrário, redireciona para a dashboard com mensagem de erro.
     */
    protected function verificarPermissao(ServicosUsuariosEnum $permissao): ?RedirectResponse
    {
        if (! pode_executar($permissao)) {
            return redirect()->to(base_url_adm('Dashboard'))->with('error', 'Você não tem permissão para executar esta ação.');
        }

        return null;
    }
}
