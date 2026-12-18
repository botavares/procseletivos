<?php

declare(strict_types=1);

namespace Tests\unit\Services;

use App\Models\Publica\CargosModel;
use App\Services\AperfeicoamentoService;
use App\Services\ClassificatorioService;
use App\Services\CriterioAdicionalService;
use App\Services\EscolaridadeService;
use App\Services\ExperienciaService;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Test\CIUnitTestCase;
use PHPUnit\Framework\MockObject\MockObject;

/**
 * @internal
 */
final class ClassificatorioServiceTest extends CIUnitTestCase
{
    private CargosModel|MockObject $cargosModel;
    private ExperienciaService|MockObject $experienciaService;
    private EscolaridadeService|MockObject $escolaridadeService;
    private AperfeicoamentoService|MockObject $aperfeicoamentoService;
    private CriterioAdicionalService|MockObject $criterioAdicionalService;
    private BaseConnection|MockObject $dbConnection;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cargosModel = $this->getMockBuilder(CargosModel::class)
            ->addMethods(['where'])
            ->onlyMethods(['first'])
            ->disableOriginalConstructor()
            ->getMock();
        $this->experienciaService = $this->createMock(ExperienciaService::class);
        $this->escolaridadeService = $this->createMock(EscolaridadeService::class);
        $this->aperfeicoamentoService = $this->createMock(AperfeicoamentoService::class);
        $this->criterioAdicionalService = $this->createMock(CriterioAdicionalService::class);
        $this->dbConnection = $this->createMock(BaseConnection::class);
    }

    public function testProcessarFormularioChamaTodosOsServicesComSecretariaDoCargo(): void
    {
        $cargo = (object) [
            'pk_id_cargo' => 37,
            'fk_id_secretaria' => 5,
        ];

        $this->cargosModel
            ->method('where')
            ->willReturnSelf();
        $this->cargosModel
            ->method('first')
            ->willReturn($cargo);

        $this->dbConnection->expects($this->once())->method('transStart');
        $this->dbConnection->expects($this->once())->method('transComplete');

        $post = [
            'idCandidato' => 3996,
            'idCargo' => 37,
            'idProcesso' => 2,
            'experiencia1' => 12,
            'escolaridade2' => 1,
            'aperfeicoamento3' => 1,
            'criterio4' => 1,
        ];

        $this->experienciaService
            ->expects($this->once())
            ->method('processarFormulario')
            ->with($post, 3996, 37, 2, 5);

        $this->escolaridadeService
            ->expects($this->once())
            ->method('processarFormulario')
            ->with($post, 3996, 37, 2, 5);

        $this->aperfeicoamentoService
            ->expects($this->once())
            ->method('processarFormulario')
            ->with($post, 3996, 37, 2, 5);

        $this->criterioAdicionalService
            ->expects($this->once())
            ->method('processarFormulario')
            ->with($post, 3996, 37, 2, 5);

        $service = new ClassificatorioService(
            $this->cargosModel,
            $this->experienciaService,
            $this->escolaridadeService,
            $this->aperfeicoamentoService,
            $this->criterioAdicionalService,
            $this->dbConnection,
        );

        $resultado = $service->processarFormulario($post, 3996, 37, 2);

        $this->assertTrue($resultado);
    }

    public function testProcessarFormularioPassaSecretariaNullQuandoCargoNaoPossuiSecretaria(): void
    {
        $cargo = (object) [
            'pk_id_cargo' => 37,
            'fk_id_secretaria' => null,
        ];

        $this->cargosModel
            ->method('where')
            ->willReturnSelf();
        $this->cargosModel
            ->method('first')
            ->willReturn($cargo);

        $this->dbConnection->expects($this->once())->method('transStart');
        $this->dbConnection->expects($this->once())->method('transComplete');

        $post = [
            'idCandidato' => 3996,
            'idCargo' => 37,
            'idProcesso' => 2,
        ];

        $this->experienciaService
            ->expects($this->once())
            ->method('processarFormulario')
            ->with($post, 3996, 37, 2, null);

        $this->escolaridadeService
            ->expects($this->once())
            ->method('processarFormulario')
            ->with($post, 3996, 37, 2, null);

        $this->aperfeicoamentoService
            ->expects($this->once())
            ->method('processarFormulario')
            ->with($post, 3996, 37, 2, null);

        $this->criterioAdicionalService
            ->expects($this->once())
            ->method('processarFormulario')
            ->with($post, 3996, 37, 2, null);

        $service = new ClassificatorioService(
            $this->cargosModel,
            $this->experienciaService,
            $this->escolaridadeService,
            $this->aperfeicoamentoService,
            $this->criterioAdicionalService,
            $this->dbConnection,
        );

        $resultado = $service->processarFormulario($post, 3996, 37, 2);

        $this->assertTrue($resultado);
    }

    public function testProcessarFormularioExecutaRollbackEPropagadorExcecao(): void
    {
        $this->cargosModel
            ->method('where')
            ->willReturnSelf();
        $this->cargosModel
            ->method('first')
            ->willReturn((object) ['pk_id_cargo' => 37, 'fk_id_secretaria' => null]);

        $this->dbConnection->expects($this->once())->method('transStart');
        $this->dbConnection->expects($this->once())->method('transRollback');
        $this->dbConnection->expects($this->never())->method('transComplete');

        $this->experienciaService
            ->method('processarFormulario')
            ->willThrowException(new \RuntimeException('Erro de teste'));

        $service = new ClassificatorioService(
            $this->cargosModel,
            $this->experienciaService,
            $this->escolaridadeService,
            $this->aperfeicoamentoService,
            $this->criterioAdicionalService,
            $this->dbConnection,
        );

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Erro de teste');

        $service->processarFormulario([], 3996, 37, 2);
    }
}
