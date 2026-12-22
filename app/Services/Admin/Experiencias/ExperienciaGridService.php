<?php

namespace App\Services\Admin\Experiencias;

use App\Services\Admin\Base\AbstractGridService;
use App\Models\Admin\ExperienciasModel;

class ExperienciaGridService extends AbstractGridService
{
    public function __construct()
    {
        parent::__construct(new ExperienciasModel());
        $this->setColumns(['Nome da Experiência', 'Tipo de Experiência', 'Cargos Elegíveis'])
             ->setOrder('ds_nome_experiencia', 'asc');
    }

    public function experiencias(int $secretariaId): array
    {
        $porExperiencia = $this->model
            ->select([
                'tb_experiencias.*',
                "GROUP_CONCAT(DISTINCT tb_cargos.ds_nome_cargo ORDER BY tb_cargos.ds_nome_cargo SEPARATOR ', ') AS ds_nome_cargo",
            ])
            ->join('tb_experiencias_cargos_elegiveis ele', 'ele.fk_id_experiencia = tb_experiencias.pk_id_experiencia', 'left')
            ->join('tb_cargos', 'tb_cargos.pk_id_cargo = ele.fk_id_cargo', 'left')
            ->where('(tb_cargos.pk_id_cargo IS NULL OR tb_cargos.fk_id_secretaria = ' . (int) $secretariaId . ')', null, false)
            ->groupBy('tb_experiencias.pk_id_experiencia')
            ->orderBy('tb_experiencias.ds_nome_experiencia', 'asc')
            ->findAll();

        $porCargo = $this->model->db
            ->table('tb_cargos c')
            ->select([
                'c.ds_nome_cargo',
                "GROUP_CONCAT(DISTINCT e.ds_nome_experiencia ORDER BY e.ds_nome_experiencia SEPARATOR ', ') AS ds_experiencias",
            ])
            ->join('tb_experiencias_cargos_elegiveis ele', 'ele.fk_id_cargo = c.pk_id_cargo', 'left')
            ->join('tb_experiencias e', 'e.pk_id_experiencia = ele.fk_id_experiencia', 'left')
            ->where('c.fk_id_secretaria', (int) $secretariaId)
            ->groupBy('c.pk_id_cargo')
            ->orderBy('c.ds_nome_cargo', 'asc')
            ->get()
            ->getResult();

        return [
            'data'         => $porExperiencia,
            'columns'      => $this->columns,
            'columnsCargo' => ['Cargo', 'Experiências Elegíveis'],
            'porCargo'     => $porCargo,
        ];
    }
}
