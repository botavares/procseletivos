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

$cargos = $db->query("SELECT * FROM tb_cargos_desempates_config ORDER BY pk_id_desempate")->getResultArray();
$class  = $db->query("SELECT * FROM tb_classificacao_desempates_config ORDER BY pk_id_desempate")->getResultArray();

echo "Cargos count: " . count($cargos) . "\n";
echo "Class count: " . count($class) . "\n";

$diff = false;
$min = min(count($cargos), count($class));
for ($i = 0; $i < $min; $i++) {
    if ($cargos[$i] != $class[$i]) {
        echo "Diferenca na linha {$i}:\n";
        print_r($cargos[$i]);
        print_r($class[$i]);
        $diff = true;
        break;
    }
}
if (! $diff) {
    echo "As primeiras {$min} linhas sao identicas.\n";
}
if (count($cargos) !== count($class)) {
    echo "Tamanhos diferentes.\n";
}
