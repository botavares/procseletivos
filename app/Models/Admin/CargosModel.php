<?php
namespace App\Models\Admin;

use CodeIgniter\Model;

class CargosModel extends Model{
    //Atributos
    protected $table = 'tb_cargos';
    protected $primaryKey = 'pk_id_cargo';
    protected $useAutoIncrement = true;
    protected $allowedFields = [
       'fk_id_secretaria','ds_nome_cargo','nm_carga_horaria','nm_tipo_carga_horaria','ds_nivel'
    ];

    protected $validationRules = [
        'ds_nome_cargo'    => 'required',
        'fk_id_secretaria' => 'required|integer',
        'nm_carga_horaria' => 'required',
        'nm_tipo_carga_horaria' => 'required',
        'ds_nivel' => 'required',
    ];

    protected $validationMessages = [
        'ds_nome_cargo' => [
            'required' => 'O nome do cargo é obrigatório.',
        ],
        'fk_id_secretaria' => [
            'required' => 'A secretaria do usuário não está definida na sessão. Faça login novamente.',
            'integer'  => 'O ID da secretaria deve ser um número inteiro.',
        ],
        'nm_carga_horaria' => [
            'required' => 'A carga horária é obrigatória.',
        ],
        'nm_tipo_carga_horaria' => [
            'required' => 'O tipo de carga horária é obrigatório.',
        ],
        'ds_nivel' => [
            'required' => 'O nível de escolaridade é obrigatório.',
        ],
    ];

    protected $returnType = 'object';

    public function getCargos(){
        return $this->findAll();
    }
    public function getCargo($id){
        return $this->where('pk_id_cargo', $id)->first();
    }

    /**
     * Retorna os dados de carga horária do cargo diretamente da tabela tb_cargos.
     */
    public function getCargoComCargaHoraria(int $id): ?object
    {
        return $this->select('pk_id_cargo, ds_nome_cargo, nm_carga_horaria, nm_tipo_carga_horaria, fk_id_secretaria')
                    ->where('pk_id_cargo', $id)
                    ->first();
    }


    public function getCargosByProcesso($idProcesso){
        $builder = $this->db->table('tb_processos_cargos');
        $builder->select('tb_cargos.*');
        $builder->join('tb_cargos', 'tb_cargos.pk_id_cargo = tb_processos_cargos.fk_id_cargo');
        $builder->where('tb_processos_cargos.fk_id_processo', $idProcesso);
        $builder->where('tb_processos_cargos.dt_deletado IS NULL');
        $query = $builder->get();
        return $query->getResult();
    }

    public function CargosPorProcesso($cargo, $processo){
        $builder = $this->db->table('tb_processos_cargos');
        $builder->select('tb_cargos.*');
        $builder->join('tb_cargos', 'tb_cargos.pk_id_cargo = tb_processos_cargos.fk_id_cargo');
        $builder->where('tb_processos_cargos.fk_id_processo', $processo);
        $builder->where('tb_processos_cargos.fk_id_cargo', $cargo);
        $builder->where('tb_processos_cargos.dt_deletado IS NULL');
        $query = $builder->get();
        return $query->getRow();
    }

}