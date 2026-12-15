<?php

declare(strict_types=1);

namespace Tests\Admin\Services\Contratos;

use App\Enums\SituacaoCandidatosEnum;
use App\Models\Common\ContratosModel;
use App\Services\Admin\Contratos\ContratoGridService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class ContratoGridServiceTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $seed;
    protected $migrate = false;

    private ContratoGridService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->criarTabelas();
        $this->service = new ContratoGridService(new ContratosModel($this->db));
        $this->seedDados();
    }

    protected function tearDown(): void
    {
        $prefix = $this->db->getPrefix();
        $tabelas = [
            'tb_convocados',
            'tb_processos_convocacao',
            'tb_situacao_candidato',
            'tb_cadastrados',
            'tb_cargos',
        ];

        foreach ($tabelas as $tabela) {
            $this->db->query("DROP TABLE IF EXISTS {$prefix}{$tabela}");
        }

        parent::tearDown();
    }

    private function criarTabelas(): void
    {
        $prefix = $this->db->getPrefix();

        $this->db->query("CREATE TABLE {$prefix}tb_cargos (
            pk_id_cargo INTEGER PRIMARY KEY AUTOINCREMENT,
            fk_id_secretaria INTEGER NOT NULL,
            ds_nome_cargo TEXT NOT NULL
        )");

        $this->db->query("CREATE TABLE {$prefix}tb_cadastrados (
            pk_id_cadastrado INTEGER PRIMARY KEY AUTOINCREMENT,
            ds_nome TEXT NOT NULL
        )");

        $this->db->query("CREATE TABLE {$prefix}tb_processos_convocacao (
            pk_id_convocacao INTEGER PRIMARY KEY AUTOINCREMENT,
            fk_id_processo INTEGER NOT NULL,
            fk_id_documento INTEGER NOT NULL,
            nm_numero_convocacao INTEGER NOT NULL,
            nm_ano_convocacao INTEGER NOT NULL,
            fk_id_cargo INTEGER NOT NULL,
            dt_deletado TEXT DEFAULT NULL
        )");

        $this->db->query("CREATE TABLE {$prefix}tb_convocados (
            pk_id_convocado INTEGER PRIMARY KEY AUTOINCREMENT,
            fk_id_convocacao INTEGER NOT NULL,
            fk_id_candidato INTEGER NOT NULL,
            nm_tipo INTEGER NOT NULL,
            dt_deletado TEXT DEFAULT NULL
        )");

        $this->db->query("CREATE TABLE {$prefix}tb_situacao_candidato (
            pk_id_situacao INTEGER PRIMARY KEY AUTOINCREMENT,
            fk_id_candidato INTEGER NOT NULL,
            fk_id_processo INTEGER NOT NULL,
            fk_id_cargo INTEGER NOT NULL,
            nm_id_situacao INTEGER NOT NULL,
            dt_deletado TEXT DEFAULT NULL
        )");
    }

    private function seedDados(): void
    {
        $this->db->table('tb_cargos')->insert([
            'pk_id_cargo'      => 1,
            'fk_id_secretaria' => 1,
            'ds_nome_cargo'    => 'Cargo Teste',
        ]);

        $this->db->table('tb_cadastrados')->insertBatch([
            ['pk_id_cadastrado' => 10, 'ds_nome' => 'Candidato Convocado'],
            ['pk_id_cadastrado' => 11, 'ds_nome' => 'Candidato Contratado'],
        ]);

        $this->db->table('tb_processos_convocacao')->insert([
            'pk_id_convocacao'     => 1,
            'fk_id_processo'       => 1,
            'fk_id_documento'      => 1,
            'nm_numero_convocacao' => 1,
            'nm_ano_convocacao'    => 2025,
            'fk_id_cargo'          => 1,
        ]);

        $this->db->table('tb_processos_convocacao')->insert([
            'pk_id_convocacao'     => 2,
            'fk_id_processo'       => 1,
            'fk_id_documento'      => 1,
            'nm_numero_convocacao' => 2,
            'nm_ano_convocacao'    => 2026,
            'fk_id_cargo'          => 1,
        ]);

        $this->db->table('tb_convocados')->insertBatch([
            ['pk_id_convocado' => 1, 'fk_id_convocacao' => 1, 'fk_id_candidato' => 10, 'nm_tipo' => 1],
            ['pk_id_convocado' => 2, 'fk_id_convocacao' => 2, 'fk_id_candidato' => 10, 'nm_tipo' => 1],
            ['pk_id_convocado' => 3, 'fk_id_convocacao' => 2, 'fk_id_candidato' => 11, 'nm_tipo' => 1],
        ]);

        $this->db->table('tb_situacao_candidato')->insertBatch([
            [
                'fk_id_candidato' => 10,
                'fk_id_processo'  => 1,
                'fk_id_cargo'     => 1,
                'nm_id_situacao'  => SituacaoCandidatosEnum::CONVOCADO->value,
            ],
            [
                'fk_id_candidato' => 11,
                'fk_id_processo'  => 1,
                'fk_id_cargo'     => 1,
                'nm_id_situacao'  => SituacaoCandidatosEnum::CONTRATADO->value,
            ],
        ]);
    }

    public function testConvocadosRetornaApenasUltimoEditalEExcluiContratados(): void
    {
        $grid = $this->service->convocados();

        $nomes = array_map(fn ($c) => $c->ds_nome, $grid['convocados']);

        $this->assertCount(1, $grid['convocados']);
        $this->assertContains('Candidato Convocado', $nomes);
        $this->assertNotContains('Candidato Contratado', $nomes);
    }
}
