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

$tables = ['tb_cargos_desempates_config', 'tb_classificacao_desempates_config'];
foreach ($tables as $t) {
    echo "=== {$t} ===\n";
    $r = $db->query("SHOW CREATE TABLE {$t}");
    $row = $r->getRowArray();
    echo ($row['Create Table'] ?? $row[1] ?? 'n/a') . "\n\n";
}

foreach ($tables as $t) {
    echo "=== COUNT {$t} ===\n";
    echo $db->table($t)->countAllResults() . "\n\n";
}
