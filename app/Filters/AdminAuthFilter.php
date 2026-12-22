<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Services\Admin\PermissaoService;

/**
 * Filter de autenticação e autorização para a área administrativa (/adm).
 *
 * As rotas públicas de login/logout/alteração de senha são liberadas.
 * As demais rotas exigem sessão ativa. Quando o filter for invocado com
 * argumentos (ex.: 'adminauth:processos'), também verifica permissão de
 * acesso ao serviço informado.
 */
class AdminAuthFilter implements FilterInterface
{
    /**
     * Rotas do admin que não devem ser interceptadas pelo filter.
     *
     * @var list<string>
     */
    private array $rotasLivres = [
        'adm/login',
        'adm/Login/formAlterarSenha',
        'adm/Login/alterarSenha',
        'adm/Login/logOut',
    ];

    /**
     * @param array<string>|null $arguments
     */
    public function before(RequestInterface $request, $arguments = null): ?ResponseInterface
    {
        $uri = $request->getUri()->getPath();

        if ($this->uriEstaLiberada($uri)) {
            return null;
        }

        $session = session();

        if (! $session->get('logged_in')) {
            return redirect()->to(base_url('adm/login'))->with('error', 'Faça login para acessar o painel administrativo.');
        }

        $this->revalidarSessao($session);

        if (is_array($arguments) && ! empty($arguments[0])) {
            $servico = (string) $arguments[0];

            if (! $this->podeAcessar($servico)) {
                return redirect()->to(base_url_adm('Dashboard'))->with('error', 'Você não tem permissão para acessar esta área.');
            }
        }

        return null;
    }

    /**
     * @param array<string>|null $arguments
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null): ResponseInterface
    {
        return $response;
    }

    private function uriEstaLiberada(string $uri): bool
    {
        foreach ($this->rotasLivres as $rota) {
            if (str_starts_with($uri, ltrim($rota, '/'))) {
                return true;
            }
        }

        return false;
    }

    private function podeAcessar(string $servico): bool
    {
        $session = session();

        if ($session->get('eh_super_admin')) {
            return true;
        }

        return match ($servico) {
            'administrador' => (bool) $session->get('administrador'),
            'superadmin'    => false,
            default         => ($enum = \App\Enums\Admin\ServicoEnum::tryFrom($servico)) !== null
                && pode_acessar_area($enum),
        };
    }

    /**
     * Recarrega as permissões da sessão quando a versão vigente divergiu
     * (as permissões foram alteradas por outro operador) — sem novo login.
     *
     * Sessões antigas, sem 'sessao_versao', só passam a revalidar após o
     * próximo login.
     */
    private function revalidarSessao(object $session): void
    {
        $usuarioId = (int) ($session->get('id') ?? 0);

        if ($usuarioId <= 0 || $session->get('sessao_versao') === null) {
            return;
        }

        $permissaoService = new PermissaoService();

        if (! $permissaoService->sessaoDesatualizada($usuarioId, $session->get('sessao_versao'))) {
            return;
        }

        $session->set($permissaoService->obterPermissoesSessao(
            $usuarioId,
            $permissaoService->usuarioSuperAdmin($usuarioId) ? 1 : 0
        ));
    }
}
