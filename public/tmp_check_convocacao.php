<?php

require 'vendor/autoload.php';

$db = \Config\Database::connect();

$tables = $db->query("SHOW TABLES LIKE 'tb_processos_convocacao'")->getResultArray();

if (empty($tables)) {
    echo "Tabela tb_processos_convocacao nao encontrada.\n";
    exit(1);
}

echo "Tabela encontrada.\n";

$count = $db->query("SELECT COUNT(*) AS total FROM tb_processos_convocacao")->getRow()->total;
echo "Registros atuais: {$count}\n";

$create = $db->query("SHOW CREATE TABLE tb_processos_convocacao")->getRowArray();
print_r($create);
