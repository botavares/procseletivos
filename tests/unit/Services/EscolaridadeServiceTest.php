<?php

declare(strict_types=1);

namespace Tests\unit\Services;

use App\Models\Publica\EscolaridadesModel;
use App\Models\Publica\CadastradosEscolaridadesModel;
use App\Models\Publica\CargosEscolaridadesModel;
use App\Services\EscolaridadeService;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class EscolaridadeServiceTest extends CIUnitTestCase
{
    private $dbConnection;

    protected function setUp(): void
    {
        parent::setUp();

        $this->dbConnection = \Config\Database::connect('tests');

        $this->dbConnection->query("DROP TABLE IF EXISTS db_tb_cadastrados_escolaridades");
        $this->dbConnection->query("DROP TABLE IF EXISTS db_tb_cargos_escolaridades");
        $this->dbConnection->query("DROP TABLE IF EXISTS db_tb_escolaridades");
        $this->dbConnection->query("DROP TABLE IF EXISTS db_tb_cargos");

        $this->dbConnection->query("CREATE TABLE IF NOT EXISTS db_tb_cargos (
            pk_id_cargo INTEGER PRIMARY KEY AUTOINCREMENT,
            ds_nome_cargo TEXT NOT NULL
        )");

        $this->dbConnection->query("CREATE TABLE IF NOT EXISTS db_tb_escolaridades (
            pk_id_escolaridade INTEGER PRIMARY KEY AUTOINCREMENT,
            ds_nome_escolaridade TEXT NOT NULL,
            ds_instrucao TEXT NOT NULL,
            fk_id_nivel INTEGER NOT NULL
        )");

        $this->dbConnection->query("CREATE TABLE IF NOT EXISTS db_tb_cargos_escolaridades (
            pk_id_cargo_escolaridade INTEGER PRIMARY KEY AUTOINCREMENT,
            fk_id_processo_seletivo INTEGER,
            fk_id_cargo INTEGER NOT NULL,
            fk_id_escolaridade INTEGER NOT NULL,
            ds_pontuacao_minima REAL NOT NULL DEFAULT 0,
            ds_pontuacao_maxima REAL NOT NULL DEFAULT 0,
            ds_tipo_campo TEXT NOT NULL
        )");

        $this->dbConnection->query("CREATE TABLE IF NOT EXISTS db_tb_cadastrados_escolaridades (
            pk_id_escolaridade INTEGER PRIMARY KEY AUTOINCREMENT,
            fk_id_cadastrado INTEGER NOT NULL,
            fk_id_processo INTEGER NOT NULL,
            fk_id_cargo INTEGER NOT NULL,
            fk_id_secretaria INTEGER,
            fk_id_escolaridade INTEGER NOT NULL,
            ds_quantidade INTEGER,
            ds_multiplicador INTEGER
        )");
    }

    protected function tearDown(): void
    {
        $this->dbConnection->query("DROP TABLE IF EXISTS db_tb_cadastrados_escolaridades");
        $this->dbConnection->query("DROP TABLE IF EXISTS db_tb_cargos_escolaridades");
        $this->dbConnection->query("DROP TABLE IF EXISTS db_tb_escolaridades");
        $this->dbConnection->query("DROP TABLE IF EXISTS db_tb_cargos");
        parent::tearDown();
    }

    private function criarService(): EscolaridadeService
    {
        return new EscolaridadeService(
            new EscolaridadesModel(),
            new CadastradosEscolaridadesModel(),
            new CargosEscolaridadesModel()
        );
    }

    public function testProcessarFormularioComSelectSalvaQuantidadeSelecionada(): void
    {
        $this->dbConnection->query("INSERT INTO db_tb_cargos (pk_id_cargo, ds_nome_cargo) VALUES (37, 'Cargo Teste')");
        $this->dbConnection->query("INSERT INTO db_tb_escolaridades (pk_id_escolaridade, ds_nome_escolaridade, ds_instrucao, fk_id_nivel) VALUES (2, 'Superior Completo', 'SUPERIOR', 5)");
        $this->dbConnection->query("INSERT INTO db_tb_cargos_escolaridades (fk_id_cargo, fk_id_escolaridade, ds_tipo_campo, ds_pontuacao_minima, ds_pontuacao_maxima) VALUES (37, 2, 'SELECT', 1, 1)");

        $service = $this->criarService();
        $service->processarFormulario(
            ['escolaridade2' => '1'],
            3996,
            37,
            2
        );

        $registros = $this->dbConnection->query("SELECT * FROM db_tb_cadastrados_escolaridades WHERE fk_id_cadastrado = 3996 AND fk_id_cargo = 37 AND fk_id_processo = 2")->getResult();

        $this->assertCount(1, $registros);
        $this->assertSame(2, (int) $registros[0]->fk_id_escolaridade);
        $this->assertSame(1, (int) $registros[0]->ds_quantidade);
        $this->assertSame(1, (int) $registros[0]->ds_multiplicador);
    }

    public function testProcessarFormularioComCheckDesmarcadoNaoSalvaRegistro(): void
    {
        $this->dbConnection->query("INSERT INTO db_tb_cargos (pk_id_cargo, ds_nome_cargo) VALUES (37, 'Cargo Teste')");
        $this->dbConnection->query("INSERT INTO db_tb_escolaridades (pk_id_escolaridade, ds_nome_escolaridade, ds_instrucao, fk_id_nivel) VALUES (2, 'Superior Completo', 'SUPERIOR', 5)");
        $this->dbConnection->query("INSERT INTO db_tb_cargos_escolaridades (fk_id_cargo, fk_id_escolaridade, ds_tipo_campo, ds_pontuacao_minima, ds_pontuacao_maxima) VALUES (37, 2, 'CHECK', 1, 1)");

        $service = $this->criarService();
        $service->processarFormulario(
            [],
            3996,
            37,
            2
        );

        $registros = $this->dbConnection->query("SELECT * FROM db_tb_cadastrados_escolaridades WHERE fk_id_cadastrado = 3996 AND fk_id_cargo = 37 AND fk_id_processo = 2")->getResult();

        $this->assertCount(0, $registros);
    }
}
