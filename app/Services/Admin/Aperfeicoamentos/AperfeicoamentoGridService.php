<?php

namespace App\Services\Admin\Aperfeicoamentos;

use App\Services\Admin\Base\AbstractGridService;
use App\Models\Admin\AperfeicoamentosModel;

class AperfeicoamentoGridService extends AbstractGridService
{
    public function __construct()
    {
        parent::__construct(new AperfeicoamentosModel());
        $this->setColumns(['Nome do Curso', 'Cargos Elegíveis'])
             ->setOrder('ds_nome_curso', 'asc');
    }

    public function aperfeicoamentos(int $secretariaId): array
    {
        $porCurso = $this->model
            ->select([
                'tb_cursos_aperfeicoamentos.*',
                "GROUP_CONCAT(DISTINCT tb_cargos.ds_nome_cargo ORDER BY tb_cargos.ds_nome_cargo SEPARATOR ', ') AS ds_nome_cargo",
            ])
            ->join('tb_aperfeicoamentos_cargos_elegiveis ele', 'ele.fk_id_curso = tb_cursos_aperfeicoamentos.pk_id_curso', 'left')
            ->join('tb_cargos', 'tb_cargos.pk_id_cargo = ele.fk_id_cargo', 'left')
            ->where('(tb_cargos.pk_id_cargo IS NULL OR tb_cargos.fk_id_secretaria = ' . (int) $secretariaId . ')', null, false)
            ->groupBy('tb_cursos_aperfeicoamentos.pk_id_curso')
            ->orderBy('tb_cursos_aperfeicoamentos.ds_nome_curso', 'asc')
            ->findAll();

        $porCargo = $this->model->db
            ->table('tb_cargos c')
            ->select([
                'c.ds_nome_cargo',
                "GROUP_CONCAT(DISTINCT e.ds_nome_curso ORDER BY e.ds_nome_curso SEPARATOR ', ') AS ds_cursos",
            ])
            ->join('tb_aperfeicoamentos_cargos_elegiveis ele', 'ele.fk_id_cargo = c.pk_id_cargo', 'left')
            ->join('tb_cursos_aperfeicoamentos e', 'e.pk_id_curso = ele.fk_id_curso', 'left')
            ->where('c.fk_id_secretaria', (int) $secretariaId)
            ->groupBy('c.pk_id_cargo')
            ->orderBy('c.ds_nome_cargo', 'asc')
            ->get()
            ->getResult();

        return [
            'data'         => $porCurso,
            'columns'      => $this->columns,
            'columnsCargo' => ['Cargo', 'Cursos de Aperfeiçoamento Elegíveis'],
            'porCargo'     => $porCargo,
        ];
    }
}
