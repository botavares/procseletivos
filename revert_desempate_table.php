<?php

declare(strict_types=1);

/**
 * Script temporario para:
 * 1. Garantir que tb_cargos_desempates_config tenha a mesma estrutura de tb_classificacao_desempates_config.
 * 2. Transferir dados de tb_classificacao_desempates_config para tb_cargos_desempates_config sem duplicar.
 * 3. Atualizar AUTO_INCREMENT.
 * 4. Remover tb_classificacao_desempates_config e a migration de rename.
 */

error_reporting(-1);
ini_set('display_errors', '1');

define('SPARKED', true);
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR);
chdir(FCPATH);

require FCPATH . '../app/Config/Paths.php';
$paths = new Config\Paths();
require rtrim($paths->systemDirectory, '\\/ ') . DIRECTORY_SEPARATOR . 'bootstrap.php';
require_once SYSTEMPATH . 'Config/DotEnv.php';
(new CodeIgniter\Config\DotEnv(ROOTPATH))->load();
define('ENVIRONMENT', 'development');
define('CI_DEBUG', true);

$db = \Config\Database::connect();

echo "=== Verificando estrutura ===\n";

$colunasClass = $db->query("SHOW COLUMNS FROM tb_classificacao_desempates_config")->getResultArray();
$colunasCargos = $db->query("SHOW COLUMNS FROM tb_cargos_desempates_config")->getResultArray();

$mapClass = [];
foreach ($colunasClass as $c) {
    $mapClass[$c['Field']] = $c;
}

$mapCargos = [];
foreach ($colunasCargos as $c) {
    $mapCargos[$c['Field']] = $c;
}

$novasColunas = array_diff_key($mapClass, $mapCargos);
if (! empty($novasColunas)) {
    echo "Adicionando colunas em tb_cargos_desempates_config: " . implode(', ', array_keys($novasColunas)) . "\n";
    foreach ($novasColunas as $nome => $info) {
        $null = strtoupper($info['Null']) === 'NO' ? 'NOT NULL' : 'NULL';
        $default = $info['Default'] !== null ? "DEFAULT '{$info['Default']}'" : '';
        $extra = $info['Extra'] ? strtoupper($info['Extra']) : '';
        $tipo = strtoupper($info['Type']);
        $db->query("ALTER TABLE tb_cargos_desempates_config ADD COLUMN {$nome} {$tipo} {$null} {$default} {$extra}");
    }
} else {
    echo "Estrutura ja compativel.\n";
}

echo "\n=== Transferindo dados ===\n";
$colunas = array_keys($mapClass);
$colunasStr = implode(', ', $colunas);

// Copia registros que nao existem em tb_cargos_desempates_config comparando por todos os campos-chave
$db->query("
    INSERT INTO tb_cargos_desempates_config ({$colunasStr})
    SELECT {$colunasStr} FROM tb_classificacao_desempates_config c
    WHERE NOT EXISTS (
        SELECT 1 FROM tb_cargos_desempates_config x
        WHERE x.fk_id_cargo = c.fk_id_cargo
          AND x.fk_id_processo_seletivo <=> c.fk_id_processo_seletivo
          AND x.ds_ordem = c.ds_ordem
          AND x.ds_tipo_criterio = c.ds_tipo_criterio
          AND x.fk_id_secretaria <=> c.fk_id_secretaria
          AND x.fk_id_referencia <=> c.fk_id_referencia
          AND x.ds_direcao <=> c.ds_direcao
          AND x.ds_descricao <=> c.ds_descricao
          AND x.ds_parametro_extra <=> c.ds_parametro_extra
    )
");

$cargosCount = $db->query("SELECT COUNT(*) as c FROM tb_cargos_desempates_config")->getRow()->c;
$classCount  = $db->query("SELECT COUNT(*) as c FROM tb_classificacao_desempates_config")->getRow()->c;
echo "tb_cargos_desempates_config: {$cargosCount} registros\n";
echo "tb_classificacao_desempates_config: {$classCount} registros\n";

// Atualiza auto_increment
$max = $db->query("SELECT MAX(pk_id_desempate) as m FROM tb_cargos_desempates_config")->getRow()->m;
$max = $max ? (int)$max + 1 : 1;
echo "Ajustando auto_increment para {$max}\n";
$db->query("ALTER TABLE tb_cargos_desempates_config AUTO_INCREMENT = {$max}");

echo "\nConcluido. Verifique os dados antes de dropar tb_classificacao_desempates_config.\n";
