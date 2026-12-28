<?php

declare(strict_types=1);

namespace Tests\Admin\Integration;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class PermissaoRotasAdminTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    private const DASHBOARD_URL = 'http://example.com/adm/Dashboard';

    protected function setUp(): void
    {
        parent::setUp();

        helper(['auth', 'admin_permissao']);
    }

    public function testUsuarioSemServicoAdministradorNaoAcessaCadastros(): void
    {
        $resultado = $this
            ->withSession([
                'logged_in'      => true,
                'administrador'  => 0,
                'eh_super_admin' => 0,
                'servicos'       => ['convocacao' => true, 'candidatos' => true],
                'permissoes'     => [],
            ])
            ->get('adm/Cargos');

        $resultado->assertRedirectTo(self::DASHBOARD_URL);
    }

    public function testUsuarioSemPermissaoSuperAdminNaoAcessaUsuariosServicos(): void
    {
        $resultado = $this
            ->withSession([
                'logged_in'      => true,
                'administrador'  => 1,
                'eh_super_admin' => 0,
                'servicos'       => [],
                'permissoes'     => [],
            ])
            ->get('adm/UsuariosServicos');

        $resultado->assertRedirectTo(self::DASHBOARD_URL);
    }

    public function testAdministradorAcessaCadastros(): void
    {
        $resultado = $this
            ->withSession([
                'logged_in'      => true,
                'administrador'  => 1,
                'eh_super_admin' => 0,
                'servicos'       => [],
                'permissoes'     => [],
            ])
            ->get('adm/seguranca/csrf');

        $resultado->assertNotRedirect();
    }

    public function testSuperAdminAcessaCadastrosRestritos(): void
    {
        $resultado = $this
            ->withSession([
                'logged_in'      => true,
                'administrador'  => 0,
                'eh_super_admin' => 1,
                'servicos'       => [],
                'permissoes'     => [],
            ])
            ->get('adm/seguranca/csrf');

        $resultado->assertNotRedirect();
    }
}
