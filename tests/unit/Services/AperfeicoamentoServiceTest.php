<?php

declare(strict_types=1);

namespace Tests\unit\Services;

use App\Models\Publica\AperfeicoamentosModel;
use App\Models\Publica\CadastradosAperfeicoamentosModel;
use App\Models\Publica\CargosAperfeicoamentosModel;
use App\Services\AperfeicoamentoService;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class AperfeicoamentoServiceTest extends CIUnitTestCase
{
    private $dbConnection;

    protected function setUp(): void
    {
        parent::setUp();

        $this->dbConnection = \Config\Database::connect('tests');

        $this->dbConnection->query("DROP TABLE IF EXISTS db_tb_cadastrados_aperfeicoamentos");
        $this->dbConnection->query("DROP TABLE IF EXISTS db_tb_cargos_aperfeicoamentos");
        $this->dbConnection->query("DROP TABLE IF EXISTS db_tb_cursos_aperfeicoamentos");

        $this->dbConnection->query("CREATE TABLE IF NOT EXISTS db_tb_cursos_aperfeicoamentos (
            pk_id_curso INTEGER PRIMARY KEY AUTOINCREMENT,
            ds_nome_curso TEXT NOT NULL
        )");

        $this->dbConnection->query("CREATE TABLE IF NOT EXISTS db_tb_cargos_aperfeicoamentos (
            pk_id_cargo_aperfeicoamento INTEGER PRIMARY KEY AUTOINCREMENT,
            fk_id_processo_seletivo INTEGER,
            fk_id_cargo INTEGER NOT NULL,
            fk_id_curso INTEGER NOT NULL,
            ds_pontuacao_minima REAL NOT NULL DEFAULT 0,
            ds_pontuacao_maxima REAL NOT NULL DEFAULT 0,
            ds_tipo_campo TEXT NOT NULL
        )");

        $this->dbConnection->query("CREATE TABLE IF NOT EXISTS db_tb_cadastrados_aperfeicoamentos (
            pk_id_aperfeicoamento INTEGER PRIMARY KEY AUTOINCREMENT,
            fk_id_cadastrado INTEGER NOT NULL,
            fk_id_processo INTEGER NOT NULL,
            fk_id_cargo INTEGER NOT NULL,
            fk_id_secretaria INTEGER,
            fk_id_curso INTEGER NOT NULL,
            ds_quantidade INTEGER,
            ds_multiplicador INTEGER
        )");
    }

    protected function tearDown(): void
    {
        $this->dbConnection->query("DROP TABLE IF EXISTS db_tb_cadastrados_aperfeicoamentos");
        $this->dbConnection->query("DROP TABLE IF EXISTS db_tb_cargos_aperfeicoamentos");
        $this->dbConnection->query("DROP TABLE IF EXISTS db_tb_cursos_aperfeicoamentos");
        parent::tearDown();
    }

    private function criarService(): AperfeicoamentoService
    {
        return new AperfeicoamentoService(
            new AperfeicoamentosModel(),
            new CadastradosAperfeicoamentosModel(),
            new CargosAperfeicoamentosModel()
        );
    }

    public function testProcessarFormularioComCheckMarcadoSalvaQuantidadeUm(): void
    {
        $this->dbConnection->query("INSERT INTO db_tb_cursos_aperfeicoamentos (pk_id_curso, ds_nome_curso) VALUES (1, 'Curso Teste')");
        $this->dbConnection->query("INSERT INTO db_tb_cargos_aperfeicoamentos (fk_id_cargo, fk_id_curso, ds_tipo_campo, ds_pontuacao_minima, ds_pontuacao_maxima) VALUES (37, 1, 'CHECK', 1, 1)");

        $service = $this->criarService();
        $service->processarFormulario(
            ['aperfeicoamento1' => '1'],
            3996,
            37,
            2
        );

        $registros = $this->dbConnection->query("SELECT * FROM db_tb_cadastrados_aperfeicoamentos WHERE fk_id_cadastrado = 3996 AND fk_id_cargo = 37 AND fk_id_processo = 2")->getResult();

        $this->assertCount(1, $registros);
        $this->assertSame(1, (int) $registros[0]->fk_id_curso);
        $this->assertSame(1, (int) $registros[0]->ds_quantidade);
        $this->assertSame(1, (int) $registros[0]->ds_multiplicador);
    }

    public function testProcessarFormularioComCheckDesmarcadoNaoSalvaRegistro(): void
    {
        $this->dbConnection->query("INSERT INTO db_tb_cursos_aperfeicoamentos (pk_id_curso, ds_nome_curso) VALUES (1, 'Curso Teste')");
        $this->dbConnection->query("INSERT INTO db_tb_cargos_aperfeicoamentos (fk_id_cargo, fk_id_curso, ds_tipo_campo, ds_pontuacao_minima, ds_pontuacao_maxima) VALUES (37, 1, 'CHECK', 1, 1)");

        $service = $this->criarService();
        $service->processarFormulario(
            [],
            3996,
            37,
            2
        );

        $registros = $this->dbConnection->query("SELECT * FROM db_tb_cadastrados_aperfeicoamentos WHERE fk_id_cadastrado = 3996 AND fk_id_cargo = 37 AND fk_id_processo = 2")->getResult();

        $this->assertCount(0, $registros);
    }

    public function testProcessarFormularioComSelectSalvaQuantidadeSelecionada(): void
    {
        $this->dbConnection->query("INSERT INTO db_tb_cursos_aperfeicoamentos (pk_id_curso, ds_nome_curso) VALUES (1, 'Curso Teste')");
        $this->dbConnection->query("INSERT INTO db_tb_cargos_aperfeicoamentos (fk_id_cargo, fk_id_curso, ds_tipo_campo, ds_pontuacao_minima, ds_pontuacao_maxima) VALUES (37, 1, 'SELECT', 1, 3)");

        $service = $this->criarService();
        $service->processarFormulario(
            ['aperfeicoamento1' => '2'],
            3996,
            37,
            2
        );

        $registros = $this->dbConnection->query("SELECT * FROM db_tb_cadastrados_aperfeicoamentos WHERE fk_id_cadastrado = 3996 AND fk_id_cargo = 37 AND fk_id_processo = 2")->getResult();

        $this->assertCount(1, $registros);
        $this->assertSame(2, (int) $registros[0]->ds_quantidade);
    }
}
