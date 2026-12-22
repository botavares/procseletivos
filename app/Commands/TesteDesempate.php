<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class TesteDesempate extends BaseCommand
{
    /**
     * The Command's Group
     *
     * @var string
     */
    protected $group = 'CodeIgniter';

    /**
     * The Command's Name
     *
     * @var string
     */
    protected $name = 'teste:desempate';

    /**
     * The Command's Description
     *
     * @var string
     */
    protected $description = 'Testa busca de configuracao de desempate';

    /**
     * The Command's Usage
     *
     * @var string
     */
    protected $usage = 'teste:desempate [cargo] [processo] [secretaria]';

    /**
     * The Command's Arguments
     *
     * @var array
     */
    protected $arguments = [];

    /**
     * The Command's Options
     *
     * @var array
     */
    protected $options = [];

    /**
     * Actually execute a command.
     *
     * @param array $params
     */
    public function run(array $params)
    {
        $cargoId = (int) ($params[0] ?? 12);
        $processoId = $params[1] ?? 5;
        $secretariaId = (int) ($params[2] ?? 3);

        $processoId = $processoId === 'null' ? null : (int) $processoId;

        $service = service('adminDesempateConfigService');
        $result = $service->buscarConfiguracao($cargoId, $processoId, $secretariaId);

        CLI::write("Cargo: {$cargoId}, Processo: " . ($processoId ?? 'NULL') . ", Secretaria: {$secretariaId}");
        CLI::write("Registros encontrados: " . count($result));

        foreach ($result as $dto) {
            CLI::write("#{$dto->idDesempate} ordem={$dto->ordem} tipo={$dto->tipoCriterio} ref={$dto->idReferencia} desc={$dto->descricao}");
        }
    }
}
