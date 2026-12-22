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
$r = $db->query("SELECT version, class, group, namespace, time, batch FROM migrations ORDER BY time DESC LIMIT 30");
foreach ($r->getResultArray() as $row) {
    printf("batch=%-3d time=%s class=%s\n", $row['batch'], $row['time'], $row['class']);
}
