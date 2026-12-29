<?php

declare(strict_types=1);

namespace Tests\Admin\Filters;

use App\Filters\AdminAuthFilter;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Services;

/**
 * @internal
 */
final class AdminAuthFilterTest extends CIUnitTestCase
{
    private AdminAuthFilter $filter;

    protected function setUp(): void
    {
        parent::setUp();

        helper(['auth', 'Admin/admin_permissao']);

        config('App')->baseURL = 'http://example.com/';

        $this->filter = new AdminAuthFilter();
        $this->mockSession();
    }

    protected function tearDown(): void
    {
        Services::reset();
        parent::tearDown();
    }

    private function setarSessao(array $dados): void
    {
        Services::session()->set($dados);
    }

    private function chamarBefore(string $caminho, ?array $argumentos = null): ?ResponseInterface
    {
        $request = Services::request();
        $request->setPath($caminho);

        return $this->filter->before($request, $argumentos);
    }

    public function testRotaLivrePermiteAcessoSemSessao(): void
    {
        $resposta = $this->chamarBefore('adm/login');

        $this->assertNull($resposta);
    }

    public function testUsuarioNaoLogadoERedirecionadoParaLogin(): void
    {
        $resposta = $this->chamarBefore('adm/Cargos', ['administrador']);

        $this->assertNotNull($resposta);
        $this->assertSame(302, $resposta->getStatusCode());
        $this->assertSame('http://example.com/adm/login', $resposta->getHeaderLine('Location'));
    }

    public function testUsuarioSemAdministradorNaoAcessaRotasAdministrativas(): void
    {
        $this->setarSessao([
            'logged_in'      => true,
            'administrador'  => 0,
            'eh_super_admin' => 0,
            'servicos'       => ['convocacao' => true, 'candidatos' => true],
            'permissoes'     => [],
        ]);

        $resposta = $this->chamarBefore('adm/Cargos', ['administrador']);

        $this->assertNotNull($resposta);
        $this->assertSame(302, $resposta->getStatusCode());
        $this->assertSame('http://example.com/adm/Dashboard', $resposta->getHeaderLine('Location'));
    }

    public function testAdministradorAcessaRotasAdministrativas(): void
    {
        $this->setarSessao([
            'logged_in'      => true,
            'administrador'  => 1,
            'eh_super_admin' => 0,
            'servicos'       => [],
            'permissoes'     => [],
        ]);

        $resposta = $this->chamarBefore('adm/Cargos', ['administrador']);

        $this->assertNull($resposta);
    }

    public function testUsuarioSemServicoNaoAcessaAreaDeServico(): void
    {
        $this->setarSessao([
            'logged_in'      => true,
            'administrador'  => 0,
            'eh_super_admin' => 0,
            'servicos'       => ['candidatos' => true],
            'permissoes'     => [],
        ]);

        $resposta = $this->chamarBefore('adm/Convocacao', ['convocacao']);

        $this->assertNotNull($resposta);
        $this->assertSame(302, $resposta->getStatusCode());
    }

    public function testUsuarioComServicoAcessaAreaDeServico(): void
    {
        $this->setarSessao([
            'logged_in'      => true,
            'administrador'  => 0,
            'eh_super_admin' => 0,
            'servicos'       => ['convocacao' => true],
            'permissoes'     => [],
        ]);

        $resposta = $this->chamarBefore('adm/Convocacao', ['convocacao']);

        $this->assertNull($resposta);
    }

    public function testSuperAdminAcessaQualquerServico(): void
    {
        $this->setarSessao([
            'logged_in'      => true,
            'administrador'  => 0,
            'eh_super_admin' => 1,
            'servicos'       => [],
            'permissoes'     => [],
        ]);

        $this->assertNull($this->chamarBefore('adm/Cargos', ['administrador']));
        $this->assertNull($this->chamarBefore('adm/Convocacao', ['convocacao']));
        $this->assertNull($this->chamarBefore('adm/UsuariosServicos', ['superadmin']));
    }

    public function testArgumentoSuperadminSempreBloqueiaNaoSuperAdmins(): void
    {
        $this->setarSessao([
            'logged_in'      => true,
            'administrador'  => 1,
            'eh_super_admin' => 0,
            'servicos'       => [],
            'permissoes'     => [],
        ]);

        $resposta = $this->chamarBefore('adm/UsuariosServicos', ['superadmin']);

        $this->assertNotNull($resposta);
        $this->assertSame(302, $resposta->getStatusCode());
    }
}
