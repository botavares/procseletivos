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
$patterns = ['%bak%', '%old%', '%backup%', '%_2026%'];
foreach ($patterns as $p) {
    $r = $db->query("SHOW TABLES LIKE ?", [$p]);
    $rows = $r->getResultArray();
    if ($rows) {
        echo "=== {$p} ===\n";
        print_r($rows);
    }
}

$r = $db->query("SHOW TABLES");
$tables = array_map('array_values', $r->getResultArray());
echo "\nTotal tables: " . count($tables) . "\n";
