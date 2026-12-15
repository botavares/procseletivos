<?php

declare(strict_types=1);

namespace Tests\Admin\Repositories;

use App\Models\Common\ContratosRescisaoModel;
use App\Repositories\Admin\ContratoRescisaoRepository;
use CodeIgniter\Test\CIUnitTestCase;
use PHPUnit\Framework\MockObject\MockObject;

/**
 * @internal
 */
final class ContratoRescisaoRepositoryTest extends CIUnitTestCase
{
    private ContratoRescisaoRepository $repository;
    private ContratosRescisaoModel&MockObject $modelMock;

    protected function setUp(): void
    {
        parent::setUp();
        $this->modelMock = $this->createMock(ContratosRescisaoModel::class);
        $this->repository = new ContratoRescisaoRepository($this->modelMock);
    }

    public function testInserirDelegaParaModel(): void
    {
        $dados = [
            'fk_id_contrato'    => 1,
            'ds_codigo_oficial' => 'DO-REPO',
            'dt_rescisao'       => '2026-11-23',
            'ds_observacao'     => 'Observação teste',
        ];

        $this->modelMock
            ->expects($this->once())
            ->method('insert')
            ->with($dados)
            ->willReturn(true);

        $resultado = $this->repository->inserir($dados);

        $this->assertTrue($resultado);
    }

    public function testObterUltimoIdRetornaInsertId(): void
    {
        $this->modelMock
            ->method('getInsertID')
            ->willReturn(42);

        $this->assertSame(42, $this->repository->obterUltimoId());
    }

    public function testBuscarPorContratoDelegaParaModel(): void
    {
        $esperado = [(object) ['pk_id_rescisao' => 1]];

        $this->modelMock
            ->method('buscarPorContrato')
            ->with(10)
            ->willReturn($esperado);

        $resultado = $this->repository->buscarPorContrato(10);

        $this->assertSame($esperado, $resultado);
    }

    public function testBuscarMaisRecentePorContratoDelegaParaModel(): void
    {
        $esperado = (object) ['pk_id_rescisao' => 5];

        $this->modelMock
            ->method('buscarMaisRecentePorContrato')
            ->with(10)
            ->willReturn($esperado);

        $resultado = $this->repository->buscarMaisRecentePorContrato(10);

        $this->assertSame($esperado, $resultado);
    }
}
