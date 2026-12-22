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

$app = Config\Services::codeigniter();
$app->initialize();

$db = \Config\Database::connect();

$vars = ['datadir', 'log_bin', 'log_bin_basename', 'binlog_format', 'general_log', 'general_log_file', 'slow_query_log_file'];
foreach ($vars as $v) {
    $r = $db->query("SELECT @@{$v} AS {$v}");
    $row = $r->getRowArray();
    echo "{$v}: " . ($row[$v] ?? 'n/a') . "\n";
}
