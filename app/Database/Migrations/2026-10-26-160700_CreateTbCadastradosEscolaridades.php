<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTbCadastradosEscolaridades extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'pk_id_escolaridades' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'fk_id_cadastrado' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => false,
                'default'    => 0,
            ],
            'fk_id_processo' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => false,
            ],
            'fk_id_cargo' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => false,
            ],
            'fk_id_escolaridade' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => false,
                'default'    => 0,
            ],
            'ds_quantidade' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'ds_multiplicador' => [
                'type'    => 'FLOAT',
                'null'    => true,
            ],
        ]);

        $this->forge->addPrimaryKey('pk_id_escolaridades');
        $this->forge->addUniqueKey(['fk_id_cadastrado', 'fk_id_processo', 'fk_id_cargo', 'fk_id_escolaridade']);
        $this->forge->addKey('fk_id_processo', false, false, 'fk_id_processo');
        $this->forge->addKey('fk_id_cargo', false, false, 'fk_id_cargo');
        $this->forge->addKey('fk_id_escolaridade', false, false, 'fk_id_escolaridade');

        $this->forge->addForeignKey('fk_id_cadastrado', 'tb_cadastrados', 'pk_id_cadastrado', '', 'CASCADE');
        $this->forge->addForeignKey('fk_id_processo', 'tb_processos', 'pk_id_processo', '', 'CASCADE');
        $this->forge->addForeignKey('fk_id_cargo', 'tb_cargos', 'pk_id_cargo', '', 'CASCADE');
        $this->forge->addForeignKey('fk_id_escolaridade', 'tb_escolaridades', 'pk_id_escolaridade', '', 'CASCADE');

        $this->forge->createTable('tb_cadastrados_escolaridades');
    }

    public function down(): void
    {
        $this->forge->dropTable('tb_cadastrados_escolaridades');
    }
}
