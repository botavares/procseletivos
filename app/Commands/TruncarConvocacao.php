<?php

declare(strict_types=1);

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\BaseConnection;
use Config\Database;
use Exception;

/**
 * Comando CLI para esvaziar apenas a tb_processos_convocacao e suas tabelas filhas.
 *
 * Uso:
 *   php spark convocacao:truncar --confirm
 *
 * A flag --confirm e obrigatoria para evitar truncamento acidental.
 */
class TruncarConvocacao extends BaseCommand
{
    protected $group       = 'Processos Seletivos';
    protected $name        = 'convocacao:truncar';
    protected $description = 'Esvazia tb_processos_convocacao e tabelas filhas.';
    protected $usage       = 'convocacao:truncar --confirm';
    protected $arguments   = [];
    protected $options     = [
        '--confirm' => 'Confirma o truncamento destrutivo.',
    ];

    /**
     * Tabelas que possuem FK para tb_processos_convocacao.
     */
    private const TABELAS = [
        'tb_convocados',
        'tb_processos_convocacao',
    ];

    public function run(array $params): void
    {
        if (! $this->confirmou($params)) {
            CLI::error('Operacao cancelada. Confirmacao necessaria.');
            CLI::write('  php spark convocacao:truncar --confirm', 'yellow');
            return;
        }

        /** @var BaseConnection $db */
        $db = Database::connect();

        CLI::write('Iniciando truncamento de convocacoes...', 'yellow');

        try {
            $db->query('SET FOREIGN_KEY_CHECKS = 0');

            foreach (self::TABELAS as $tabela) {
                $db->query("TRUNCATE TABLE {$tabela}");
                CLI::write("  OK  - {$tabela}", 'green');
            }

            $db->query('SET FOREIGN_KEY_CHECKS = 1');

            CLI::write('Truncamento de convocacoes concluido com sucesso.', 'green');
        } catch (Exception $e) {
            $db->query('SET FOREIGN_KEY_CHECKS = 1');

            CLI::error('Falha ao truncar: ' . $e->getMessage());
        }
    }

    private function confirmou(array $params): bool
    {
        foreach ($params as $chave => $valor) {
            $chaveStr = is_string($chave) ? strtolower($chave) : '';
            $valorStr = is_string($valor) ? strtolower($valor) : '';

            if ($chaveStr === 'confirm' || $chaveStr === '--confirm') {
                return true;
            }

            if ($valorStr === 'confirm' || $valorStr === '--confirm') {
                return true;
            }
        }

        return false;
    }
}
