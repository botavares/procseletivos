<?php

namespace App\Services\Admin\Escolaridades;

use App\Services\Admin\Base\AbstractGridService;
use App\Models\Admin\EscolaridadesModel;

class EscolaridadeGridService extends AbstractGridService
{
    public function __construct()
    {
        parent::__construct(new EscolaridadesModel());
        $this->setColumns(['Nome da Escolaridade', 'Instrução', 'Nível', 'Cargos Elegíveis'])
             ->setOrder('ds_nome_escolaridade', 'asc');
    }

    public function escolaridades(int $secretariaId): array
    {
        $porEscolaridade = $this->model
            ->select([
                'tb_escolaridades.*',
                'n.ds_nome AS ds_nivel',
                "GROUP_CONCAT(DISTINCT tb_cargos.ds_nome_cargo ORDER BY tb_cargos.ds_nome_cargo SEPARATOR ', ') AS ds_nome_cargo",
            ])
            ->join('tb_niveis_escolaridade n', 'n.pk_id_niveis_escolaridade = tb_escolaridades.fk_id_nivel', 'left')
            ->join('tb_escolaridades_cargos_elegiveis ele', 'ele.fk_id_escolaridade = tb_escolaridades.pk_id_escolaridade', 'left')
            ->join('tb_cargos', 'tb_cargos.pk_id_cargo = ele.fk_id_cargo', 'left')
            ->where('(tb_cargos.pk_id_cargo IS NULL OR tb_cargos.fk_id_secretaria = ' . (int) $secretariaId . ')', null, false)
            ->groupBy('tb_escolaridades.pk_id_escolaridade')
            ->orderBy('tb_escolaridades.ds_nome_escolaridade', 'asc')
            ->findAll();

        $porCargo = $this->model->db
            ->table('tb_cargos c')
            ->select([
                'c.ds_nome_cargo',
                "GROUP_CONCAT(DISTINCT e.ds_nome_escolaridade ORDER BY e.ds_nome_escolaridade SEPARATOR ', ') AS ds_escolaridades",
            ])
            ->join('tb_escolaridades_cargos_elegiveis ele', 'ele.fk_id_cargo = c.pk_id_cargo', 'left')
            ->join('tb_escolaridades e', 'e.pk_id_escolaridade = ele.fk_id_escolaridade', 'left')
            ->where('c.fk_id_secretaria', (int) $secretariaId)
            ->groupBy('c.pk_id_cargo')
            ->orderBy('c.ds_nome_cargo', 'asc')
            ->get()
            ->getResult();

        return [
            'data'         => $porEscolaridade,
            'columns'      => $this->columns,
            'columnsCargo' => ['Cargo', 'Escolaridades Elegíveis'],
            'porCargo'     => $porCargo,
        ];
    }
}
