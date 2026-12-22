<?php

declare(strict_types=1);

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

$db = \Config\Database::connect();

$tablesResult = $db->query("SHOW TABLES LIKE '%desempate%'");
echo "=== Tabelas encontradas ===\n";
foreach ($tablesResult->getResultArray() as $row) {
    $val = array_values($row)[0];
    echo $val . "\n";
}

echo "\n=== Counts ===\n";
foreach (['tb_cargos_desempates_config', 'tb_classificacao_desempates_config'] as $t) {
    if ($db->tableExists($t)) {
        echo "{$t}: " . $db->query("SELECT COUNT(*) as c FROM {$t}")->getRow()->c . "\n";
    } else {
        echo "{$t}: nao existe\n";
    }
}

echo "\n=== Migrations relevantes ===\n";
$migs = $db->query("SELECT version, class, time, batch FROM migrations WHERE class LIKE '%Desempate%' OR class LIKE '%CreateTbCargosDesempatesConfig%' ORDER BY version")->getResultArray();
foreach ($migs as $m) {
    echo implode(' | ', (array)$m) . "\n";
}
