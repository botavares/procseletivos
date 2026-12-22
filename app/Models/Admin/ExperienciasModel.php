<?php
namespace App\Models\Admin;

use CodeIgniter\Model;

class ExperienciasModel extends Model{
    protected $table = 'tb_experiencias';
    protected $primaryKey = 'pk_id_experiencia';
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'fk_id_cargo',
        'ds_nome_experiencia',
        'ds_tipo_experiencia'
    ];

    protected $returnType = 'object';

    public function listarExperienciasOrdenadas(){
        return $this->orderBy('ds_nome_experiencia', 'ASC')->findAll();
    }

    /**
     * Experências elegíveis para o cargo, conforme tb_experiencias_cargos_elegiveis.
     * Sem vínculo explícito, a experiência fica disponível para todos os cargos.
     */
    public function listarExperienciasPorCargo(int $idCargo, bool $somenteVinculadas = false){
        return service('experienciasCargosElegiveisModel')->listarExperienciasPorCargo($idCargo, $somenteVinculadas);
    }
}
