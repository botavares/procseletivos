<?php

declare(strict_types=1);

namespace Tests\Admin\Services\Contratos;

use App\DTOs\Admin\ContratoRescisaoDTO;
use App\Enums\Admin\ContratoStatusEnum;
use App\Repositories\Admin\Interfaces\IContratoRepository;
use App\Repositories\Admin\Interfaces\IContratoRescisaoRepository;
use App\Services\Admin\Contratos\ContratoRescisaoService;
use App\Services\Admin\LogsService;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Test\CIUnitTestCase;
use PHPUnit\Framework\MockObject\MockObject;
use RuntimeException;

/**
 * @internal
 */
final class ContratoRescisaoServiceTest extends CIUnitTestCase
{
    private ContratoRescisaoService $service;
    private IContratoRescisaoRepository&MockObject $rescisaoRepositoryMock;
    private IContratoRepository&MockObject $contratoRepositoryMock;
    private LogsService&MockObject $logsServiceMock;
    private BaseConnection&MockObject $dbMock;

    protected function setUp(): void
    {
        parent::setUp();

        $this->rescisaoRepositoryMock = $this->createMock(IContratoRescisaoRepository::class);
        $this->contratoRepositoryMock  = $this->createMock(IContratoRepository::class);
        $this->logsServiceMock        = $this->createMock(LogsService::class);

        $this->dbMock = $this->getMockBuilder(BaseConnection::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['transBegin', 'transStatus', 'transCommit', 'transRollback', 'error'])
            ->getMockForAbstractClass();

        $this->dbMock->method('transBegin')->willReturn(true);
        $this->dbMock->method('transStatus')->willReturn(true);
        $this->dbMock->method('transCommit')->willReturn(true);
        $this->dbMock->method('transRollback')->willReturn(true);

        $this->service = new ContratoRescisaoService(
            $this->rescisaoRepositoryMock,
            $this->contratoRepositoryMock,
            $this->logsServiceMock,
            $this->dbMock
        );
    }

    public function testRescindirContratoInexistenteLancaExcecao(): void
    {
        $this->contratoRepositoryMock
            ->method('buscarPorId')
            ->with(99)
            ->willReturn(null);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Contrato não encontrado.');

        $dto = new ContratoRescisaoDTO([
            'fk_id_contrato'    => 99,
            'dt_rescisao'       => '2026-11-23',
            'ds_codigo_oficial' => 'DO-001',
        ]);

        $this->service->rescindir($dto);
    }

    public function testRescindirContratoJaRescindidoLancaExcecao(): void
    {
        $this->contratoRepositoryMock
            ->method('buscarPorId')
            ->with(1)
            ->willReturn((object) ['ds_situacao' => ContratoStatusEnum::RESCINDIDO->value]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('O contrato já está rescindido.');

        $dto = new ContratoRescisaoDTO([
            'fk_id_contrato'    => 1,
            'dt_rescisao'       => '2026-11-23',
            'ds_codigo_oficial' => 'DO-001',
        ]);

        $this->service->rescindir($dto);
    }

    public function testRescindirContratoAtivoRegistraRescisaoEAtualizaStatus(): void
    {
        $this->contratoRepositoryMock
            ->method('buscarPorId')
            ->with(1)
            ->willReturn((object) ['ds_situacao' => ContratoStatusEnum::ATIVO->value]);

        $this->rescisaoRepositoryMock
            ->expects($this->once())
            ->method('inserir')
            ->with([
                'fk_id_contrato'    => 1,
                'ds_codigo_oficial' => 'DO-123',
                'dt_rescisao'       => '2026-11-23',
                'ds_observacao'     => 'Observação da rescisão',
            ])
            ->willReturn(true);

        $this->rescisaoRepositoryMock
            ->method('obterUltimoId')
            ->willReturn(7);

        $this->contratoRepositoryMock
            ->expects($this->once())
            ->method('atualizar')
            ->with(1, ['ds_situacao' => ContratoStatusEnum::RESCINDIDO->value])
            ->willReturn(true);

        $this->logsServiceMock
            ->expects($this->once())
            ->method('inserirLog')
            ->with(
                'Rescisão de Contrato',
                $this->stringContains('Rescisão ID 7 registrada para o contrato 1 em 23/11/2026'),
                'tb_contratos_rescisao'
            );

        $dto = new ContratoRescisaoDTO([
            'fk_id_contrato'    => 1,
            'dt_rescisao'       => '2026-11-23',
            'ds_codigo_oficial' => 'DO-123',
            'ds_observacao'     => 'Observação da rescisão',
        ]);

        $resultado = $this->service->rescindir($dto);

        $this->assertSame(7, $resultado);
    }

    public function testRescindirContratoAtivoSemObservacaoRegistraRescisao(): void
    {
        $this->contratoRepositoryMock
            ->method('buscarPorId')
            ->with(2)
            ->willReturn((object) ['ds_situacao' => ContratoStatusEnum::ATIVO->value]);

        $this->rescisaoRepositoryMock
            ->expects($this->once())
            ->method('inserir')
            ->with([
                'fk_id_contrato'    => 2,
                'ds_codigo_oficial' => 'DO-456',
                'dt_rescisao'       => '2026-10-01',
                'ds_observacao'     => null,
            ])
            ->willReturn(true);

        $this->rescisaoRepositoryMock
            ->method('obterUltimoId')
            ->willReturn(8);

        $this->contratoRepositoryMock
            ->expects($this->once())
            ->method('atualizar')
            ->with(2, ['ds_situacao' => ContratoStatusEnum::RESCINDIDO->value])
            ->willReturn(true);

        $dto = new ContratoRescisaoDTO([
            'fk_id_contrato'    => 2,
            'dt_rescisao'       => '2026-10-01',
            'ds_codigo_oficial' => 'DO-456',
        ]);

        $resultado = $this->service->rescindir($dto);

        $this->assertSame(8, $resultado);
    }

    public function testListarPorContratoDelegaParaRepository(): void
    {
        $esperado = [(object) ['pk_id_rescisao' => 1]];

        $this->rescisaoRepositoryMock
            ->method('buscarPorContrato')
            ->with(5)
            ->willReturn($esperado);

        $this->assertSame($esperado, $this->service->listarPorContrato(5));
    }

    public function testBuscarMaisRecentePorContratoDelegaParaRepository(): void
    {
        $esperado = (object) ['pk_id_rescisao' => 9];

        $this->rescisaoRepositoryMock
            ->method('buscarMaisRecentePorContrato')
            ->with(5)
            ->willReturn($esperado);

        $this->assertSame($esperado, $this->service->buscarMaisRecentePorContrato(5));
    }
}
