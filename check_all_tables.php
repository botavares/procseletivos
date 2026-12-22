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
$r = $db->query("SHOW TABLES");
$tables = array_map(fn($row) => array_values($row)[0], $r->getResultArray());
foreach ($tables as $t) {
    $count = $db->table($t)->countAllResults();
    echo str_pad($t, 45) . ': ' . str_pad((string)$count, 8, ' ', STR_PAD_LEFT) . "\n";
}
