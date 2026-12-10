<?php

declare(strict_types=1);

namespace Tests\Admin\Models;

use App\Models\Admin\CadastrosCriteriosAdicionaisModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class CadastrosCriteriosAdicionaisModelTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $seed;
    protected string $modelClass = CadastrosCriteriosAdicionaisModel::class;
    protected $migrate = false;

    protected function setUp(): void
    {
        parent::setUp();
        $this->criarTabelas();
        $this->model = new CadastrosCriteriosAdicionaisModel($this->db);
    }

    protected function tearDown(): void
    {
        $prefix = $this->db->getPrefix();
        $this->db->query("DROP TABLE IF EXISTS {$prefix}tb_cadastrados_criterios");
        $this->db->query("DROP TABLE IF EXISTS {$prefix}tb_cargos_criterios_adicionais");
        $this->db->query("DROP TABLE IF EXISTS {$prefix}tb_criterios_adicionais");
        parent::tearDown();
    }

    private function criarTabelas(): void
    {
        $prefix = $this->db->getPrefix();

        $this->db->query("CREATE TABLE {$prefix}tb_criterios_adicionais (
            pk_id_criterio INTEGER PRIMARY KEY AUTOINCREMENT,
            fk_id_cargo INTEGER,
            ds_nome_criterio TEXT NOT NULL
        )");

        $this->db->query("CREATE TABLE {$prefix}tb_cargos_criterios_adicionais (
            pk_id_cargo_criterio INTEGER PRIMARY KEY AUTOINCREMENT,
            fk_id_processo_seletivo INTEGER NOT NULL,
            fk_id_cargo INTEGER NOT NULL,
            fk_id_criterio INTEGER NOT NULL,
            ds_pontuacao_minima REAL NOT NULL DEFAULT 0,
            ds_pontuacao_maxima REAL NOT NULL DEFAULT 0,
            ds_tipo_campo TEXT NOT NULL DEFAULT 'INPUT'
        )");

        $this->db->query("CREATE TABLE {$prefix}tb_cadastrados_criterios (
            pk_id_criterios INTEGER PRIMARY KEY AUTOINCREMENT,
            fk_id_cadastrado INTEGER NOT NULL,
            fk_id_processo INTEGER NOT NULL,
            fk_id_cargo INTEGER NOT NULL,
            fk_id_criterio INTEGER NOT NULL,
            ds_quantidade INTEGER,
            ds_multiplicador REAL
        )");
    }

    public function testBuscarCriteriosParaClassificacaoFiltraPorProcessoECargo(): void
    {
        $prefix = $this->db->getPrefix();

        // Critério esperado
        $this->db->query("INSERT INTO {$prefix}tb_criterios_adicionais (pk_id_criterio, fk_id_cargo, ds_nome_criterio)
                          VALUES (1, 5, 'Experiência em Liderança')");
        $this->db->query("INSERT INTO {$prefix}tb_cargos_criterios_adicionais (fk_id_processo_seletivo, fk_id_cargo, fk_id_criterio, ds_pontuacao_maxima)
                          VALUES (10, 5, 1, 12.5)");
        $this->db->query("INSERT INTO {$prefix}tb_cadastrados_criterios (fk_id_cadastrado, fk_id_processo, fk_id_cargo, fk_id_criterio, ds_quantidade, ds_multiplicador)
                          VALUES (1, 10, 5, 1, 3, 2.0)");

        // Outro processo: não deve aparecer
        $this->db->query("INSERT INTO {$prefix}tb_criterios_adicionais (pk_id_criterio, fk_id_cargo, ds_nome_criterio)
                          VALUES (2, 5, 'Outro Critério')");
        $this->db->query("INSERT INTO {$prefix}tb_cargos_criterios_adicionais (fk_id_processo_seletivo, fk_id_cargo, fk_id_criterio, ds_pontuacao_maxima)
                          VALUES (99, 5, 2, 100)");
        $this->db->query("INSERT INTO {$prefix}tb_cadastrados_criterios (fk_id_cadastrado, fk_id_processo, fk_id_cargo, fk_id_criterio, ds_quantidade, ds_multiplicador)
                          VALUES (1, 99, 5, 2, 1, 1)");

        $resultado = $this->model->buscarCriteriosParaClassificacao(1, 10, 5);

        $this->assertCount(1, $resultado);
        $this->assertSame('Experiência em Liderança', $resultado[0]->ds_nome_criterio);
        $this->assertSame(12.5, (float) $resultado[0]->ds_pontuacao_maxima);
        $this->assertSame(3, (int) $resultado[0]->ds_quantidade);
        $this->assertSame(2.0, (float) $resultado[0]->ds_multiplicador);
    }

    public function testBuscarCriteriosParaClassificacaoRespeitaProcesso(): void
    {
        $prefix = $this->db->getPrefix();

        $this->db->query("INSERT INTO {$prefix}tb_criterios_adicionais (pk_id_criterio, fk_id_cargo, ds_nome_criterio)
                          VALUES (3, 7, 'Critério Válido')");
        $this->db->query("INSERT INTO {$prefix}tb_cargos_criterios_adicionais (fk_id_processo_seletivo, fk_id_cargo, fk_id_criterio, ds_pontuacao_maxima)
                          VALUES (20, 7, 3, 8)");
        $this->db->query("INSERT INTO {$prefix}tb_cadastrados_criterios (fk_id_cadastrado, fk_id_processo, fk_id_cargo, fk_id_criterio, ds_quantidade, ds_multiplicador)
                          VALUES (2, 20, 7, 3, 2, 4)");

        // Mesmo candidato/cargo, mas processo diferente
        $resultadoOutro = $this->model->buscarCriteriosParaClassificacao(2, 21, 7);
        $this->assertCount(0, $resultadoOutro);

        // Processo correto
        $resultado = $this->model->buscarCriteriosParaClassificacao(2, 20, 7);
        $this->assertCount(1, $resultado);
        $this->assertSame('Critério Válido', $resultado[0]->ds_nome_criterio);
    }
}
