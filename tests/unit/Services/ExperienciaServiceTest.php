<?php

declare(strict_types=1);

namespace Tests\unit\Services;

use App\Models\Publica\ExperienciasModel;
use App\Models\Publica\CadastradosExperienciasModel;
use App\Models\Publica\CargosExperienciasModel;
use App\Services\ExperienciaService;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ExperienciaServiceTest extends CIUnitTestCase
{
    private $dbConnection;

    protected function setUp(): void
    {
        parent::setUp();

        $this->dbConnection = \Config\Database::connect('tests');

        $this->dbConnection->query("DROP TABLE IF EXISTS db_tb_cadastrados_experiencias");
        $this->dbConnection->query("DROP TABLE IF EXISTS db_tb_cargos_experiencias");
        $this->dbConnection->query("DROP TABLE IF EXISTS db_tb_experiencias");
        $this->dbConnection->query("DROP TABLE IF EXISTS db_tb_cargos");

        $this->dbConnection->query("CREATE TABLE IF NOT EXISTS db_tb_cargos (
            pk_id_cargo INTEGER PRIMARY KEY AUTOINCREMENT,
            ds_nome_cargo TEXT NOT NULL
        )");

        $this->dbConnection->query("CREATE TABLE IF NOT EXISTS db_tb_experiencias (
            pk_id_experiencia INTEGER PRIMARY KEY AUTOINCREMENT,
            ds_nome_experiencia TEXT NOT NULL,
            ds_tipo_experiencia TEXT NOT NULL
        )");

        $this->dbConnection->query("CREATE TABLE IF NOT EXISTS db_tb_cargos_experiencias (
            pk_id_cargo_experiencia INTEGER PRIMARY KEY AUTOINCREMENT,
            fk_id_processo_seletivo INTEGER,
            fk_id_cargo INTEGER NOT NULL,
            fk_id_experiencia INTEGER NOT NULL,
            ds_pontuacao_minima REAL NOT NULL DEFAULT 0,
            ds_pontuacao_maxima REAL NOT NULL DEFAULT 0,
            ds_tipo_campo TEXT NOT NULL
        )");

        $this->dbConnection->query("CREATE TABLE IF NOT EXISTS db_tb_cadastrados_experiencias (
            pk_id_experiencias INTEGER PRIMARY KEY AUTOINCREMENT,
            fk_id_cadastrado INTEGER NOT NULL,
            fk_id_processo INTEGER NOT NULL,
            fk_id_cargo INTEGER NOT NULL,
            fk_id_secretaria INTEGER,
            fk_id_experiencia INTEGER NOT NULL,
            ds_quantidade INTEGER,
            ds_multiplicador INTEGER
        )");
    }

    protected function tearDown(): void
    {
        $this->dbConnection->query("DROP TABLE IF EXISTS db_tb_cadastrados_experiencias");
        $this->dbConnection->query("DROP TABLE IF EXISTS db_tb_cargos_experiencias");
        $this->dbConnection->query("DROP TABLE IF EXISTS db_tb_experiencias");
        $this->dbConnection->query("DROP TABLE IF EXISTS db_tb_cargos");
        parent::tearDown();
    }

    private function criarService(): ExperienciaService
    {
        return new ExperienciaService(
            new ExperienciasModel(),
            new CadastradosExperienciasModel(),
            new CargosExperienciasModel()
        );
    }

    public function testProcessarFormularioComSelectSalvaQuantidadeSelecionada(): void
    {
        $this->dbConnection->query("INSERT INTO db_tb_cargos (pk_id_cargo, ds_nome_cargo) VALUES (37, 'Cargo Teste')");
        $this->dbConnection->query("INSERT INTO db_tb_experiencias (pk_id_experiencia, ds_nome_experiencia, ds_tipo_experiencia) VALUES (1, 'Experiência Teste', 'ANOS')");
        $this->dbConnection->query("INSERT INTO db_tb_cargos_experiencias (fk_id_cargo, fk_id_experiencia, ds_tipo_campo, ds_pontuacao_minima, ds_pontuacao_maxima) VALUES (37, 1, 'SELECT', 1, 5)");

        $service = $this->criarService();
        $service->processarFormulario(
            ['quantidadeExperiencia1' => '5'],
            3996,
            37,
            2
        );

        $registros = $this->dbConnection->query("SELECT * FROM db_tb_cadastrados_experiencias WHERE fk_id_cadastrado = 3996 AND fk_id_cargo = 37 AND fk_id_processo = 2")->getResult();

        $this->assertCount(1, $registros);
        $this->assertSame(1, (int) $registros[0]->fk_id_experiencia);
        $this->assertSame(5, (int) $registros[0]->ds_quantidade);
        $this->assertSame(1, (int) $registros[0]->ds_multiplicador);
    }

    public function testProcessarFormularioComCheckMarcadoSalvaQuantidadeUm(): void
    {
        $this->dbConnection->query("INSERT INTO db_tb_cargos (pk_id_cargo, ds_nome_cargo) VALUES (37, 'Cargo Teste')");
        $this->dbConnection->query("INSERT INTO db_tb_experiencias (pk_id_experiencia, ds_nome_experiencia, ds_tipo_experiencia) VALUES (1, 'Experiência Teste', 'ANOS')");
        $this->dbConnection->query("INSERT INTO db_tb_cargos_experiencias (fk_id_cargo, fk_id_experiencia, ds_tipo_campo, ds_pontuacao_minima, ds_pontuacao_maxima) VALUES (37, 1, 'CHECK', 1, 1)");

        $service = $this->criarService();
        $service->processarFormulario(
            ['quantidadeExperiencia1' => '1'],
            3996,
            37,
            2
        );

        $registros = $this->dbConnection->query("SELECT * FROM db_tb_cadastrados_experiencias WHERE fk_id_cadastrado = 3996 AND fk_id_cargo = 37 AND fk_id_processo = 2")->getResult();

        $this->assertCount(1, $registros);
        $this->assertSame(1, (int) $registros[0]->ds_quantidade);
    }
}
