<?php

declare(strict_types=1);

namespace Tests\Unit\Repositories;

use App\Repositories\TransparenciaRepository;
use CodeIgniter\Database\BaseBuilder;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\ResultInterface;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class TransparenciaRepositoryTest extends CIUnitTestCase
{
    private TransparenciaRepository $repository;
    private $dbMock;

    protected function setUp(): void
    {
        parent::setUp();
        $this->dbMock = $this->createMock(BaseConnection::class);
        $this->repository = new TransparenciaRepository($this->dbMock);
    }

    public function testListarClassificacaoAplicaFiltroSecretariaQuandoProcessoECargoInformados(): void
    {
        $builderMock = $this->getMockBuilder(BaseBuilder::class)
            ->setConstructorArgs(['tb_classificacao c', $this->dbMock])
            ->onlyMethods([
                'select',
                'join',
                'where',
                'like',
                'countAllResults',
                'orderBy',
                'limit',
                'get',
            ])
            ->getMock();

        $resultMock = $this->createMock(ResultInterface::class);
        $resultMock->method('getResult')->willReturn([]);

        $wheres = [];

        // Configura encadeamento fluente: todos retornam o proprio builder.
        $builderMock->method('select')->willReturn($builderMock);
        $builderMock->method('join')->willReturn($builderMock);
        $builderMock->method('where')->willReturnCallback(function (...$args) use ($builderMock, &$wheres) {
            $wheres[] = $args;
            return $builderMock;
        });
        $builderMock->method('like')->willReturn($builderMock);
        $builderMock->method('orderBy')->willReturn($builderMock);
        $builderMock->method('limit')->willReturn($builderMock);
        $builderMock->method('get')->willReturn($resultMock);
        $builderMock->method('countAllResults')->with(false)->willReturn(0);

        $this->dbMock
            ->method('table')
            ->with('tb_classificacao c')
            ->willReturn($builderMock);

        $this->repository->listarClassificacao(
            1,
            10,
            7,
            '',
            false,
            [],
            [],
            5,
            false
        );

        $chavesWhere = array_map(static fn (array $args) => $args[0], $wheres);

        $this->assertContains('c.fk_id_secretaria = p.fk_id_secretaria', $chavesWhere);
    }

    public function testListarClassificacaoNaoAplicaFiltroSecretariaSemCargo(): void
    {
        $builderMock = $this->getMockBuilder(BaseBuilder::class)
            ->setConstructorArgs(['tb_classificacao c', $this->dbMock])
            ->onlyMethods([
                'select',
                'join',
                'where',
                'like',
                'countAllResults',
                'orderBy',
                'limit',
                'get',
            ])
            ->getMock();

        $resultMock = $this->createMock(ResultInterface::class);
        $resultMock->method('getResult')->willReturn([]);

        $wheres = [];

        $builderMock->method('select')->willReturn($builderMock);
        $builderMock->method('join')->willReturn($builderMock);
        $builderMock->method('where')->willReturnCallback(function (...$args) use ($builderMock, &$wheres) {
            $wheres[] = $args;
            return $builderMock;
        });
        $builderMock->method('like')->willReturn($builderMock);
        $builderMock->method('orderBy')->willReturn($builderMock);
        $builderMock->method('limit')->willReturn($builderMock);
        $builderMock->method('get')->willReturn($resultMock);
        $builderMock->method('countAllResults')->with(false)->willReturn(0);

        $this->dbMock
            ->method('table')
            ->with('tb_classificacao c')
            ->willReturn($builderMock);

        $this->repository->listarClassificacao(
            1,
            10,
            0,
            '',
            false,
            [],
            [],
            5,
            false
        );

        $chavesWhere = array_map(static fn (array $args) => $args[0], $wheres);

        $this->assertNotContains('c.fk_id_secretaria = p.fk_id_secretaria', $chavesWhere);
    }

    public function testListarClassificacaoNaoRealizaJoinScoresParaColunasComplementaresInfo(): void
    {
        $builderMock = $this->getMockBuilder(BaseBuilder::class)
            ->setConstructorArgs(['tb_classificacao c', $this->dbMock])
            ->onlyMethods([
                'select',
                'join',
                'where',
                'like',
                'countAllResults',
                'orderBy',
                'limit',
                'get',
            ])
            ->getMock();

        $resultMock = $this->createMock(ResultInterface::class);
        $resultMock->method('getResult')->willReturn([]);

        $joins = [];

        $builderMock->method('select')->willReturn($builderMock);
        $builderMock->method('join')->willReturnCallback(function (...$args) use ($builderMock, &$joins) {
            $joins[] = $args;
            return $builderMock;
        });
        $builderMock->method('where')->willReturn($builderMock);
        $builderMock->method('like')->willReturn($builderMock);
        $builderMock->method('orderBy')->willReturn($builderMock);
        $builderMock->method('limit')->willReturn($builderMock);
        $builderMock->method('get')->willReturn($resultMock);
        $builderMock->method('countAllResults')->with(false)->willReturn(0);

        $this->dbMock
            ->method('table')
            ->with('tb_classificacao c')
            ->willReturn($builderMock);

        $colunasDinamicas = [
            [
                'chave' => 'PONTUACAO_EXPERIENCIAS',
                'alias' => 'nr_total_experiencias',
            ],
            [
                'chave' => 'PONTUACAO_CURSOS_APERFEICOAMENTOS_INFO',
                'alias' => 'nr_total_aperfeicoamentos',
            ],
        ];

        $this->repository->listarClassificacao(
            1,
            10,
            7,
            '',
            true,
            $colunasDinamicas,
            [],
            5,
            false
        );

        $tabelasJoin = array_map(static fn (array $args) => $args[0], $joins);

        $this->assertContains('tb_classificacao_scores s_0', $tabelasJoin);
        $this->assertNotContains('tb_classificacao_scores s_1', $tabelasJoin);
    }

    public function testListarClassificacaoRealizaJoinScoresParaColunaDinamicaNaoInfo(): void
    {
        $builderMock = $this->getMockBuilder(BaseBuilder::class)
            ->setConstructorArgs(['tb_classificacao c', $this->dbMock])
            ->onlyMethods([
                'select',
                'join',
                'where',
                'like',
                'countAllResults',
                'orderBy',
                'limit',
                'get',
            ])
            ->getMock();

        $resultMock = $this->createMock(ResultInterface::class);
        $resultMock->method('getResult')->willReturn([]);

        $joins = [];
        $selects = [];

        $builderMock->method('select')->willReturnCallback(function (...$args) use ($builderMock, &$selects) {
            $selects[] = $args[0];
            return $builderMock;
        });
        $builderMock->method('join')->willReturnCallback(function (...$args) use ($builderMock, &$joins) {
            $joins[] = $args;
            return $builderMock;
        });
        $builderMock->method('where')->willReturn($builderMock);
        $builderMock->method('like')->willReturn($builderMock);
        $builderMock->method('orderBy')->willReturn($builderMock);
        $builderMock->method('limit')->willReturn($builderMock);
        $builderMock->method('get')->willReturn($resultMock);
        $builderMock->method('countAllResults')->with(false)->willReturn(0);

        $this->dbMock
            ->method('table')
            ->with('tb_classificacao c')
            ->willReturn($builderMock);

        $this->dbMock
            ->method('escapeString')
            ->willReturnCallback(static fn (string $value): string => addcslashes($value, "\'\""));

        $colunasDinamicas = [
            [
                'chave' => 'PONTUACAO_CURSOS_APERFEICOAMENTOS',
                'alias' => 'nr_total_aperfeicoamentos',
            ],
        ];

        $this->repository->listarClassificacao(
            1,
            10,
            7,
            '',
            true,
            $colunasDinamicas,
            [],
            5,
            false
        );

        $tabelasJoin = array_map(static fn (array $args) => $args[0], $joins);
        $this->assertContains('tb_classificacao_scores s_0', $tabelasJoin);
        $this->assertContains("s_0.nr_valor as nr_total_aperfeicoamentos", $selects);
    }

    public function testListarClassificacaoAplicaFiltroPcdQuandoSomentePcdTrue(): void
    {
        $builderMock = $this->getMockBuilder(BaseBuilder::class)
            ->setConstructorArgs(['tb_classificacao c', $this->dbMock])
            ->onlyMethods([
                'select',
                'join',
                'where',
                'like',
                'countAllResults',
                'orderBy',
                'limit',
                'get',
            ])
            ->getMock();

        $resultMock = $this->createMock(ResultInterface::class);
        $resultMock->method('getResult')->willReturn([]);

        $wheres = [];

        $builderMock->method('select')->willReturn($builderMock);
        $builderMock->method('join')->willReturn($builderMock);
        $builderMock->method('where')->willReturnCallback(function (...$args) use ($builderMock, &$wheres) {
            $wheres[] = $args;
            return $builderMock;
        });
        $builderMock->method('like')->willReturn($builderMock);
        $builderMock->method('orderBy')->willReturn($builderMock);
        $builderMock->method('limit')->willReturn($builderMock);
        $builderMock->method('get')->willReturn($resultMock);
        $builderMock->method('countAllResults')->with(false)->willReturn(0);

        $this->dbMock
            ->method('table')
            ->with('tb_classificacao c')
            ->willReturn($builderMock);

        $this->repository->listarClassificacao(
            1,
            10,
            7,
            '',
            false,
            [],
            [],
            5,
            true
        );

        $chavesWhere = array_map(static fn (array $args) => $args[0], $wheres);

        $this->assertContains('c.ds_possui_pne', $chavesWhere);
    }

}
