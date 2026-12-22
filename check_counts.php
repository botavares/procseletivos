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

$tables = [
    'tb_cadastrados',
    'tb_cadastrados_experiencias',
    'tb_cadastrados_escolaridades',
    'tb_cadastrados_criterios',
    'tb_cadastrados_aperfeicoamentos',
    'tb_cadastrados_recursos',
    'tb_cadastrados_protocolo',
    'tb_cadastrados_processos',
    'tb_cargos_experiencias',
    'tb_cargos_escolaridades',
    'tb_cargos_criterios_adicionais',
    'tb_cargos_aperfeicoamentos',
    'tb_processos',
    'tb_processos_documentos',
];

foreach ($tables as $t) {
    $count = $db->table($t)->countAllResults();
    echo str_pad($t, 40) . ': ' . $count . "\n";
}
