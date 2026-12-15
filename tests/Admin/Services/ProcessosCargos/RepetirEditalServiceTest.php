<?php

declare(strict_types=1);

namespace Tests\Admin\Services\ProcessosCargos;

use App\Exceptions\Admin\RepetirEditalException;
use App\Services\Admin\ProcessosCargos\RepetirEditalService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class RepetirEditalServiceTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $seed;
    protected $migrate = false;

    private RepetirEditalService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->criarTabelas();
        $this->service = new RepetirEditalService($this->db);
    }

    protected function tearDown(): void
    {
        $prefix = $this->db->getPrefix();
        $tabelas = [
            'tb_classificacao_desempates_config',
            'tb_cargos_aperfeicoamentos',
            'tb_cargos_criterios_adicionais',
            'tb_cargos_escolaridades',
            'tb_cargos_experiencias',
            'tb_processos_cargos',
            'tb_processos',
            'tb_cargos',
            'tb_secretarias',
            'tb_cursos_aperfeicoamentos',
            'tb_criterios_adicionais',
            'tb_escolaridades',
            'tb_experiencias',
        ];

        foreach ($tabelas as $tabela) {
            $this->db->query("DROP TABLE IF EXISTS {$prefix}{$tabela}");
        }

        parent::tearDown();
    }

    private function criarTabelas(): void
    {
        $prefix = $this->db->getPrefix();

        $this->db->query("CREATE TABLE {$prefix}tb_secretarias (
            pk_id_secretaria INTEGER PRIMARY KEY AUTOINCREMENT
        )");

        $this->db->query("CREATE TABLE {$prefix}tb_processos (
            pk_id_processo INTEGER PRIMARY KEY AUTOINCREMENT,
            fk_id_secretaria INTEGER NOT NULL,
            dt_inicio_inscricao TEXT,
            dt_deletado TEXT
        )");

        $this->db->query("CREATE TABLE {$prefix}tb_cargos (
            pk_id_cargo INTEGER PRIMARY KEY AUTOINCREMENT,
            fk_id_secretaria INTEGER NOT NULL,
            ds_nome_cargo TEXT NOT NULL
        )");

        $this->db->query("CREATE TABLE {$prefix}tb_processos_cargos (
            pk_id_processo_cargo INTEGER PRIMARY KEY AUTOINCREMENT,
            fk_id_processo INTEGER NOT NULL,
            fk_id_cargo INTEGER NOT NULL,
            dt_deletado TEXT
        )");

        $this->db->query("CREATE TABLE {$prefix}tb_experiencias (
            pk_id_experiencia INTEGER PRIMARY KEY AUTOINCREMENT,
            ds_nome_experiencia TEXT
        )");

        $this->db->query("CREATE TABLE {$prefix}tb_escolaridades (
            pk_id_escolaridade INTEGER PRIMARY KEY AUTOINCREMENT,
            ds_nome_escolaridade TEXT
        )");

        $this->db->query("CREATE TABLE {$prefix}tb_criterios_adicionais (
            pk_id_criterio INTEGER PRIMARY KEY AUTOINCREMENT,
            ds_nome_criterio TEXT
        )");

        $this->db->query("CREATE TABLE {$prefix}tb_cursos_aperfeicoamentos (
            pk_id_curso INTEGER PRIMARY KEY AUTOINCREMENT,
            ds_nome_curso TEXT
        )");

        $this->db->query("CREATE TABLE {$prefix}tb_cargos_experiencias (
            pk_id_cargos_experiencia INTEGER PRIMARY KEY AUTOINCREMENT,
            fk_id_secretaria INTEGER,
            fk_id_processo_seletivo INTEGER,
            fk_id_cargo INTEGER NOT NULL,
            fk_id_experiencia INTEGER NOT NULL,
            ds_pontuacao_minima REAL NOT NULL DEFAULT 0,
            ds_pontuacao_maxima REAL NOT NULL DEFAULT 0,
            ds_tipo_campo TEXT NOT NULL
        )");

        $this->db->query("CREATE TABLE {$prefix}tb_cargos_escolaridades (
            pk_id_cargos_escolaridade INTEGER PRIMARY KEY AUTOINCREMENT,
            fk_id_secretaria INTEGER,
            fk_id_processo_seletivo INTEGER,
            fk_id_cargo INTEGER NOT NULL,
            fk_id_escolaridade INTEGER NOT NULL,
            ds_pontuacao_minima REAL NOT NULL DEFAULT 0,
            ds_pontuacao_maxima REAL NOT NULL DEFAULT 0,
            ds_tipo_campo TEXT NOT NULL
        )");

        $this->db->query("CREATE TABLE {$prefix}tb_cargos_criterios_adicionais (
            pk_id_cargo_criterio INTEGER PRIMARY KEY AUTOINCREMENT,
            fk_id_secretaria INTEGER,
            fk_id_processo_seletivo INTEGER NOT NULL,
            fk_id_cargo INTEGER NOT NULL,
            fk_id_criterio INTEGER NOT NULL,
            ds_pontuacao_minima REAL NOT NULL DEFAULT 0,
            ds_pontuacao_maxima REAL NOT NULL DEFAULT 0,
            ds_tipo_campo TEXT NOT NULL
        )");

        $this->db->query("CREATE TABLE {$prefix}tb_cargos_aperfeicoamentos (
            pk_id_cargo_aperfeicoamento INTEGER PRIMARY KEY AUTOINCREMENT,
            fk_id_secretaria INTEGER,
            fk_id_processo_seletivo INTEGER,
            fk_id_cargo INTEGER NOT NULL,
            fk_id_curso INTEGER NOT NULL,
            ds_pontuacao_minima REAL NOT NULL DEFAULT 0,
            ds_pontuacao_maxima REAL NOT NULL DEFAULT 0,
            ds_tipo_campo TEXT NOT NULL
        )");

        $this->db->query("CREATE TABLE {$prefix}tb_classificacao_desempates_config (
            pk_id_desempate INTEGER PRIMARY KEY AUTOINCREMENT,
            fk_id_secretaria INTEGER,
            fk_id_processo_seletivo INTEGER NOT NULL,
            fk_id_cargo INTEGER NOT NULL,
            ds_ordem INTEGER NOT NULL,
            ds_tipo_criterio TEXT NOT NULL,
            fk_id_referencia INTEGER,
            ds_direcao TEXT,
            ds_descricao TEXT,
            ds_parametro_extra TEXT
        )");
    }

    public function testRepetirClassificatoriosReplicaDadosDoEditalAnterior(): void
    {
        $prefix = $this->db->getPrefix();

        $this->db->query("INSERT INTO {$prefix}tb_secretarias (pk_id_secretaria) VALUES (1)");
        $this->db->query("INSERT INTO {$prefix}tb_processos (pk_id_processo, fk_id_secretaria, dt_inicio_inscricao) VALUES (1, 1, '2025-01-01'), (2, 1, '2026-01-01')");
        $this->db->query("INSERT INTO {$prefix}tb_cargos (pk_id_cargo, fk_id_secretaria, ds_nome_cargo) VALUES (10, 1, 'Cargo Teste')");
        $this->db->query("INSERT INTO {$prefix}tb_processos_cargos (fk_id_processo, fk_id_cargo) VALUES (1, 10), (2, 10)");

        $this->db->query("INSERT INTO {$prefix}tb_experiencias (pk_id_experiencia, ds_nome_experiencia) VALUES (1, 'Experiência A')");
        $this->db->query("INSERT INTO {$prefix}tb_escolaridades (pk_id_escolaridade, ds_nome_escolaridade) VALUES (1, 'Escolaridade A')");
        $this->db->query("INSERT INTO {$prefix}tb_criterios_adicionais (pk_id_criterio, ds_nome_criterio) VALUES (1, 'Critério A')");
        $this->db->query("INSERT INTO {$prefix}tb_cursos_aperfeicoamentos (pk_id_curso, ds_nome_curso) VALUES (1, 'Curso A')");

        $this->db->query("INSERT INTO {$prefix}tb_cargos_experiencias
            (fk_id_processo_seletivo, fk_id_cargo, fk_id_experiencia, ds_pontuacao_minima, ds_pontuacao_maxima, ds_tipo_campo)
            VALUES (1, 10, 1, 0, 10, 'INPUT')");
        $this->db->query("INSERT INTO {$prefix}tb_cargos_escolaridades
            (fk_id_processo_seletivo, fk_id_cargo, fk_id_escolaridade, ds_pontuacao_minima, ds_pontuacao_maxima, ds_tipo_campo)
            VALUES (1, 10, 1, 0, 15, 'SELECT')");
        $this->db->query("INSERT INTO {$prefix}tb_cargos_criterios_adicionais
            (fk_id_processo_seletivo, fk_id_cargo, fk_id_criterio, ds_pontuacao_minima, ds_pontuacao_maxima, ds_tipo_campo)
            VALUES (1, 10, 1, 0, 5, 'CHECK')");
        $this->db->query("INSERT INTO {$prefix}tb_cargos_aperfeicoamentos
            (fk_id_processo_seletivo, fk_id_cargo, fk_id_curso, ds_pontuacao_minima, ds_pontuacao_maxima, ds_tipo_campo)
            VALUES (1, 10, 1, 0, 20, 'INPUT')");

        $resultado = $this->service->repetirClassificatorios(2, 10, 1);

        $this->assertSame(1, $resultado['id_processo_anterior']);
        $this->assertSame(4, $resultado['total']);
        $this->assertSame(1, $resultado['quantidades']['experiencias']);
        $this->assertSame(1, $resultado['quantidades']['escolaridades']);
        $this->assertSame(1, $resultado['quantidades']['criterios']);
        $this->assertSame(1, $resultado['quantidades']['aperfeicoamentos']);

        $experienciasAtual = $this->db->table('tb_cargos_experiencias')
            ->where('fk_id_processo_seletivo', 2)
            ->where('fk_id_cargo', 10)
            ->get()
            ->getResultArray();
        $this->assertCount(1, $experienciasAtual);
        $this->assertSame(10.0, (float) $experienciasAtual[0]['ds_pontuacao_maxima']);
    }

    public function testRepetirClassificatoriosLancaExcecaoQuandoNaoHaEditalAnterior(): void
    {
        $prefix = $this->db->getPrefix();

        $this->db->query("INSERT INTO {$prefix}tb_secretarias (pk_id_secretaria) VALUES (1)");
        $this->db->query("INSERT INTO {$prefix}tb_processos (pk_id_processo, fk_id_secretaria, dt_inicio_inscricao) VALUES (2, 1, '2026-01-01')");
        $this->db->query("INSERT INTO {$prefix}tb_cargos (pk_id_cargo, fk_id_secretaria, ds_nome_cargo) VALUES (10, 1, 'Cargo Teste')");
        $this->db->query("INSERT INTO {$prefix}tb_processos_cargos (fk_id_processo, fk_id_cargo) VALUES (2, 10)");

        $this->expectException(RepetirEditalException::class);
        $this->expectExceptionMessage('Não foi encontrado edital anterior com este cargo vinculado. O preenchimento dos dados classificatórios deverá ser feito manualmente.');

        $this->service->repetirClassificatorios(2, 10, 1);
    }

    public function testRepetirDesempateReplicaCriteriosIncluindoPontuacaoTotal(): void
    {
        $prefix = $this->db->getPrefix();

        $this->db->query("INSERT INTO {$prefix}tb_secretarias (pk_id_secretaria) VALUES (1)");
        $this->db->query("INSERT INTO {$prefix}tb_processos (pk_id_processo, fk_id_secretaria, dt_inicio_inscricao) VALUES (1, 1, '2025-01-01'), (2, 1, '2026-01-01')");
        $this->db->query("INSERT INTO {$prefix}tb_cargos (pk_id_cargo, fk_id_secretaria, ds_nome_cargo) VALUES (10, 1, 'Cargo Teste')");
        $this->db->query("INSERT INTO {$prefix}tb_processos_cargos (fk_id_processo, fk_id_cargo) VALUES (1, 10), (2, 10)");

        $this->db->query("INSERT INTO {$prefix}tb_classificacao_desempates_config
            (fk_id_processo_seletivo, fk_id_cargo, ds_ordem, ds_tipo_criterio, fk_id_referencia, ds_direcao)
            VALUES (1, 10, 1, 'PONTUACAO_TOTAL', NULL, 'DESC')");
        $this->db->query("INSERT INTO {$prefix}tb_classificacao_desempates_config
            (fk_id_processo_seletivo, fk_id_cargo, ds_ordem, ds_tipo_criterio, fk_id_referencia, ds_direcao)
            VALUES (1, 10, 2, 'EXPERIENCIA_ESPECIFICA', 1, 'DESC')");

        $resultado = $this->service->repetirDesempate(2, 10, 1);

        $this->assertSame(2, $resultado['total']);

        $criteriosAtual = $this->db->table('tb_classificacao_desempates_config')
            ->where('fk_id_processo_seletivo', 2)
            ->where('fk_id_cargo', 10)
            ->orderBy('ds_ordem', 'ASC')
            ->get()
            ->getResultArray();

        $this->assertCount(2, $criteriosAtual);
        $this->assertSame('PONTUACAO_TOTAL', $criteriosAtual[0]['ds_tipo_criterio']);
        $this->assertSame('EXPERIENCIA_ESPECIFICA', $criteriosAtual[1]['ds_tipo_criterio']);
    }

    public function testRepetirDesempateNaoDuplicaRegistrosExistentes(): void
    {
        $prefix = $this->db->getPrefix();

        $this->db->query("INSERT INTO {$prefix}tb_secretarias (pk_id_secretaria) VALUES (1)");
        $this->db->query("INSERT INTO {$prefix}tb_processos (pk_id_processo, fk_id_secretaria, dt_inicio_inscricao) VALUES (1, 1, '2025-01-01'), (2, 1, '2026-01-01')");
        $this->db->query("INSERT INTO {$prefix}tb_cargos (pk_id_cargo, fk_id_secretaria, ds_nome_cargo) VALUES (10, 1, 'Cargo Teste')");
        $this->db->query("INSERT INTO {$prefix}tb_processos_cargos (fk_id_processo, fk_id_cargo) VALUES (1, 10), (2, 10)");

        $this->db->query("INSERT INTO {$prefix}tb_classificacao_desempates_config
            (fk_id_processo_seletivo, fk_id_cargo, ds_ordem, ds_tipo_criterio, fk_id_referencia)
            VALUES (1, 10, 1, 'PONTUACAO_TOTAL', NULL)");
        $this->db->query("INSERT INTO {$prefix}tb_classificacao_desempates_config
            (fk_id_processo_seletivo, fk_id_cargo, ds_ordem, ds_tipo_criterio, fk_id_referencia)
            VALUES (2, 10, 1, 'PONTUACAO_TOTAL', NULL)");
        $this->db->query("INSERT INTO {$prefix}tb_classificacao_desempates_config
            (fk_id_processo_seletivo, fk_id_cargo, ds_ordem, ds_tipo_criterio, fk_id_referencia)
            VALUES (1, 10, 2, 'EXPERIENCIA_ESPECIFICA', 1)");
        $this->db->query("INSERT INTO {$prefix}tb_classificacao_desempates_config
            (fk_id_processo_seletivo, fk_id_cargo, ds_ordem, ds_tipo_criterio, fk_id_referencia)
            VALUES (2, 10, 2, 'EXPERIENCIA_ESPECIFICA', 1)");

        $resultado = $this->service->repetirDesempate(2, 10, 1);

        $this->assertSame(0, $resultado['total']);

        $criteriosAtual = $this->db->table('tb_classificacao_desempates_config')
            ->where('fk_id_processo_seletivo', 2)
            ->where('fk_id_cargo', 10)
            ->get()
            ->getResultArray();

        $this->assertCount(2, $criteriosAtual);
    }
}
