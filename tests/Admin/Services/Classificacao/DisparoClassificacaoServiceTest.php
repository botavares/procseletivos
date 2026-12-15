<?php

declare(strict_types=1);

namespace Tests\Admin\Services\Classificacao;

use App\Models\Admin\LogsModel;
use App\Models\Admin\UsuarioModel;
use App\Models\Common\ProcessosSeletivosModel;
use App\Services\Admin\Classificacao\ClassificacaoService;
use App\Services\Admin\Classificacao\DisparoClassificacaoService;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class DisparoClassificacaoServiceTest extends CIUnitTestCase
{
    private DisparoClassificacaoService $service;
    private $usuarioModelMock;
    private $logsModelMock;
    private $classificacaoServiceMock;
    private $processosModelMock;

    protected function setUp(): void
    {
        parent::setUp();

        $this->usuarioModelMock         = $this->createMock(UsuarioModel::class);
        $this->logsModelMock            = $this->createMock(LogsModel::class);
        $this->classificacaoServiceMock = $this->createMock(ClassificacaoService::class);
        $this->processosModelMock       = $this->createMock(ProcessosSeletivosModel::class);

        $this->service = new DisparoClassificacaoService(
            $this->usuarioModelMock,
            $this->logsModelMock,
            $this->classificacaoServiceMock,
            $this->processosModelMock,
        );
    }

    /**
     * Cria um objeto stdClass simulando um registro de usuario.
     */
    private function usuarioAdmin(): \stdClass
    {
        $usuario = new \stdClass();
        $usuario->pk_id_user         = 1;
        $usuario->ds_nome_user       = 'Administrador Teste';
        $usuario->ds_administrador  = '1';
        return $usuario;
    }

    /**
     * Configura o processo para fora do periodo de inscricao.
     */
    private function configurarProcessoForaDoPeriodoDeInscricao(): void
    {
        $processo = new \stdClass();
        $processo->pk_id_processo       = 5;
        $processo->dt_inicio_inscricao = '2020-01-01';
        $processo->dt_fim_inscricao    = '2020-01-31';

        $this->processosModelMock
            ->method('find')
            ->with(5)
            ->willReturn($processo);
    }

    public function testDisparoPreliminarReprocessaSemAlterarSituacao(): void
    {
        $this->configurarProcessoForaDoPeriodoDeInscricao();

        $this->usuarioModelMock
            ->method('find')
            ->with(1)
            ->willReturn($this->usuarioAdmin());

        $this->classificacaoServiceMock
            ->expects($this->once())
            ->method('reprocessar')
            ->with(5, 7, null, 'preliminar');

        $this->logsModelMock
            ->expects($this->once())
            ->method('insert')
            ->with($this->callback(function (array $data) {
                return $data['id_usuario'] === 1
                    && $data['ds_usuario'] === 'Administrador Teste'
                    && $data['ds_acao'] === 'DISPARO DE CLASSIFICAÇÃO'
                    && $data['ds_tabela'] === 'tb_situacao_processos'
                    && str_contains((string) $data['ds_mensagem'], 'PRELIMINAR')
                    && str_contains((string) $data['ds_mensagem'], 'processo 5')
                    && str_contains((string) $data['ds_mensagem'], 'cargo 7');
            }));

        $this->service->disparar(5, 7, 'preliminar', 1);

        $this->assertTrue(true);
    }

    public function testDisparoHomologacaoReprocessaSemAlterarSituacao(): void
    {
        $this->configurarProcessoForaDoPeriodoDeInscricao();

        $this->usuarioModelMock
            ->method('find')
            ->with(1)
            ->willReturn($this->usuarioAdmin());

        $this->classificacaoServiceMock
            ->expects($this->once())
            ->method('reprocessar')
            ->with(5, 7, null, 'homologacao');

        $this->logsModelMock
            ->expects($this->once())
            ->method('insert')
            ->with($this->callback(function (array $data) {
                return str_contains((string) $data['ds_mensagem'], 'HOMOLOGACAO');
            }));

        $this->service->disparar(5, 7, 'homologacao', 1);

        $this->assertTrue(true);
    }

    public function testDisparoComTipoInvalidoLancaExcecao(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Tipo de classificação invalido');

        $this->service->disparar(5, 7, 'inexistente', 1);
    }

    public function testDisparoPorNaoAdministradorLancaExcecao(): void
    {
        $usuario = new \stdClass();
        $usuario->ds_administrador = '0';

        $this->usuarioModelMock
            ->method('find')
            ->with(2)
            ->willReturn($usuario);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Apenas administradores podem disparar');

        $this->service->disparar(5, 7, 'preliminar', 2);
    }

    public function testDisparoComUsuarioInexistenteLancaExcecao(): void
    {
        $this->usuarioModelMock
            ->method('find')
            ->with(99)
            ->willReturn(null);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Apenas administradores podem disparar');

        $this->service->disparar(5, 7, 'preliminar', 99);
    }

    public function testDisparoEmPeriodoDeInscricaoLancaExcecao(): void
    {
        $this->configurarProcessoEmPeriodoDeInscricao();

        $this->usuarioModelMock
            ->method('find')
            ->with(1)
            ->willReturn($this->usuarioAdmin());

        $this->classificacaoServiceMock
            ->expects($this->never())
            ->method('reprocessar');

        $this->logsModelMock
            ->expects($this->never())
            ->method('insert');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('período de inscrição');

        $this->service->disparar(5, 7, 'preliminar', 1);
    }

    /**
     * Configura o processo dentro do periodo de inscricao.
     */
    private function configurarProcessoEmPeriodoDeInscricao(): void
    {
        $processo = new \stdClass();
        $processo->pk_id_processo       = 5;
        $processo->dt_inicio_inscricao = date('Y-m-d', strtotime('-5 days'));
        $processo->dt_fim_inscricao    = date('Y-m-d', strtotime('+5 days'));

        $this->processosModelMock
            ->method('find')
            ->with(5)
            ->willReturn($processo);
    }
}
