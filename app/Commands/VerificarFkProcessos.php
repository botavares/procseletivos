<?php

declare(strict_types=1);

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Database;

class VerificarFkProcessos extends BaseCommand
{
    protected $group       = 'Processos Seletivos';
    protected $name        = 'processos:verificar-fk';
    protected $description = 'Lista tabelas com FK referenciando tb_processos.';
    protected $usage       = 'processos:verificar-fk';

    public function run(array $params): void
    {
        $db  = Database::connect();
        $sql = "
            SELECT
                TABLE_NAME,
                COLUMN_NAME,
                CONSTRAINT_NAME,
                REFERENCED_TABLE_NAME,
                REFERENCED_COLUMN_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
              AND REFERENCED_TABLE_NAME = 'tb_processos'
            ORDER BY TABLE_NAME, COLUMN_NAME
        ";

        $result = $db->query($sql)->getResultArray();

        if (empty($result)) {
            CLI::write('Nenhuma FK encontrada referenciando tb_processos.', 'green');
            return;
        }

        CLI::write('Tabelas que referenciam tb_processos:', 'yellow');
        foreach ($result as $row) {
            CLI::write(sprintf(
                '  %s.%s -> %s.%s (%s)',
                $row['TABLE_NAME'],
                $row['COLUMN_NAME'],
                $row['REFERENCED_TABLE_NAME'],
                $row['REFERENCED_COLUMN_NAME'],
                $row['CONSTRAINT_NAME']
            ));
        }
    }
}
