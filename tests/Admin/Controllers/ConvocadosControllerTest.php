<?php

declare(strict_types=1);

namespace Tests\Admin\Controllers;

use App\Controllers\Admin\Convocados;
use App\Enums\SituacaoCandidatosEnum;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ConvocadosControllerTest extends CIUnitTestCase
{
    public function testControllerPodeSerInstanciado(): void
    {
        $controller = new Convocados();
        $this->assertInstanceOf(Convocados::class, $controller);
    }

    public function testMapearSituacaoCandidatosMarcaBloqueadosERetemLabel(): void
    {
        $situacaoModelMock = $this->getMockBuilder(\App\Models\Admin\SituacaoModel::class)
            ->addMethods(['where'])
            ->onlyMethods(['findAll'])
            ->getMock();
        $situacaoModelMock
            ->method('where')
            ->willReturnSelf();
        $situacaoModelMock
            ->method('findAll')
            ->willReturn([
                ['fk_id_candidato' => 1, 'nm_id_situacao' => SituacaoCandidatosEnum::AGUARDANDO->value],
                ['fk_id_candidato' => 2, 'nm_id_situacao' => SituacaoCandidatosEnum::CONTRATADO->value],
                ['fk_id_candidato' => 3, 'nm_id_situacao' => SituacaoCandidatosEnum::DESCLASSIFICADO->value],
            ]);

        $controller = new Convocados();
        $reflection = new \ReflectionClass($controller);
        $property = $reflection->getProperty('situacaoModel');
        $property->setAccessible(true);
        $property->setValue($controller, $situacaoModelMock);

        $method = $reflection->getMethod('mapearSituacaoCandidatos');
        $method->setAccessible(true);

        $candidatos = [
            ['fk_id_candidato' => 1, 'ds_nome_candidato' => 'Ana'],
            ['fk_id_candidato' => 2, 'ds_nome_candidato' => 'Bruno'],
            ['fk_id_candidato' => 3, 'ds_nome_candidato' => 'Carlos'],
        ];

        $resultado = $method->invoke($controller, $candidatos, 1, 2);

        $this->assertCount(3, $resultado);
        $this->assertFalse($resultado[0]['bloqueado']);
        $this->assertTrue($resultado[1]['bloqueado']);
        $this->assertTrue($resultado[2]['bloqueado']);
        $this->assertSame(SituacaoCandidatosEnum::CONTRATADO->label(), $resultado[1]['ds_situacao']);
        $this->assertSame(SituacaoCandidatosEnum::DESCLASSIFICADO->label(), $resultado[2]['ds_situacao']);
    }
}
