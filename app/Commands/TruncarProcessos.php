<?php

declare(strict_types=1);

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\BaseConnection;
use Config\Database;
use Exception;

/**
 * Comando CLI para esvaziar a tabela tb_processos e todas as suas tabelas filhas
 * respeitando a ordem das chaves estrangeiras.
 *
 * Uso:
 *   php spark processos:truncar --confirm
 *   php spark processos:truncar confirm
 *
 * A flag --confirm e obrigatoria para evitar truncamento acidental.
 */
class TruncarProcessos extends BaseCommand
{
    protected $group       = 'Processos Seletivos';
    protected $name        = 'processos:truncar';
    protected $description = 'Esvazia tb_processos e todas as suas tabelas dependentes (filhas primeiro).';
    protected $usage       = 'processos:truncar --confirm';
    protected $arguments   = [];
    protected $options     = [
        '--confirm' => 'Confirma o truncamento destrutivo das tabelas.',
    ];

    /**
     * Ordem de truncamento: filhas primeiro, mae por ultimo.
     * Atualizado conforme information_schema.KEY_COLUMN_USAGE.
     */
    private const TABELAS = [
        // Filhas diretas de tb_processos (sem FK entre si, ordem indiferente)
        'tb_cadastrados_aperfeicoamentos',
        'tb_cadastrados_criterios',
        'tb_cadastrados_escolaridades',
        'tb_cadastrados_experiencias',
        'tb_cadastrados_recursos',
        'tb_cargos_aperfeicoamentos',
        'tb_cargos_criterios_adicionais',
        'tb_cargos_escolaridades',
        'tb_cargos_experiencias',
        'tb_classificacao_desempates_config',
        'tb_contratos',
        'tb_processos_cargos',
        'tb_processos_convocacao',
        'tb_processos_documentos',
        'tb_situacao_processos',
        'xtb_cadastrados_processos',

        // Tabela mae por ultimo
        'tb_processos',
    ];

    public function run(array $params): void
    {
        if (! $this->confirmou($params)) {
            CLI::error('Operacao cancelada. Confirmacao necessaria.');
            CLI::write($this->getCommandDescription(), 'yellow');
            CLI::write('Tente uma das formas abaixo:', 'yellow');
            CLI::write('  php spark processos:truncar --confirm');
            CLI::write('  php spark processos:truncar confirm');
            return;
        }

        /** @var BaseConnection $db */
        $db = Database::connect();

        CLI::write('Iniciando truncamento das tabelas de processos seletivos...', 'yellow');

        try {
            $db->transBegin();

            foreach (self::TABELAS as $tabela) {
                $db->query("TRUNCATE TABLE {$tabela}");
                CLI::write("  OK  - {$tabela}", 'green');
            }

            $db->transCommit();

            CLI::write('Truncamento concluido com sucesso.', 'green');
        } catch (Exception $e) {
            $db->transRollback();

            CLI::error('Falha ao truncar tabelas: ' . $e->getMessage());
            CLI::write('Nenhuma tabela foi alterada (rollback efetuado).', 'yellow');
        }
    }

    private function confirmou(array $params): bool
    {
        $flags = [
            'confirm'   => true,
            '--confirm' => true,
        ];

        foreach ($params as $chave => $valor) {
            $chaveStr = is_string($chave) ? strtolower($chave) : '';

            if (isset($flags[$chaveStr])) {
                return true;
            }

            if (is_string($chave) && str_starts_with($chaveStr, 'confirm')) {
                return true;
            }

            $valorStr = is_string($valor) ? strtolower($valor) : '';

            if (isset($flags[$valorStr])) {
                return true;
            }
        }

        return false;
    }

    private function getCommandDescription(): string
    {
        return "Uso: php spark {$this->name} --confirm";
    }
}
