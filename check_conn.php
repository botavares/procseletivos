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

define('ENVIRONMENT', $_SERVER['CI_ENVIRONMENT'] ?? 'development');

$db = \Config\Database::connect();
echo get_class($db) . "\n";
echo 'Hostname: ' . $db->hostname . "\n";
echo 'Database: ' . $db->database . "\n";
echo 'Driver:   ' . $db->DBDriver . "\n";
echo 'Port:     ' . $db->port . "\n";
