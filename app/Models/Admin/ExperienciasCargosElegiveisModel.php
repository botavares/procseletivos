<?php
namespace App\Models\Admin;

use CodeIgniter\Model;

class ExperienciasCargosElegiveisModel extends Model{
    protected $table = 'tb_experiencias_cargos_elegiveis';
    protected $primaryKey = 'pk_id_experiencia_cargo_elegivel';
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'fk_id_experiencia',
        'fk_id_cargo',
    ];

    protected $validationRules = [
        'fk_id_experiencia' => 'required|integer',
        'fk_id_cargo' => 'required|integer',
    ];

    protected $returnType = 'object';
    protected $useTimestamps = false;
    protected $useSoftDeletes = false;

    public function listarCargosPorExperiencia(int $idExperiencia){
        return $this->db->table('tb_cargos c')
            ->select('c.*')
            ->join('tb_experiencias_cargos_elegiveis ele', 'ele.fk_id_cargo = c.pk_id_cargo')
            ->where('ele.fk_id_experiencia', $idExperiencia)
            ->orderBy('c.ds_nome_cargo', 'ASC')
            ->get()
            ->getResult();
    }

    public function sincronizarCargos(int $idExperiencia, array $idsCargos): void
    {
        // Se nenhum cargo selecionado, limpa vínculos = disponível para todos
        $this->where('fk_id_experiencia', $idExperiencia)->delete();

        foreach ($idsCargos as $idCargo) {
            if (empty($idCargo)) {
                continue;
            }
            $this->insert([
                'fk_id_experiencia' => $idExperiencia,
                'fk_id_cargo'       => (int) $idCargo,
            ]);
        }
    }

    /**
     * Retorna experiências elegíveis para um cargo.
     *
     * Quando $somenteVinculadas for false (padrão), mantém a compatibilidade
     * anterior: experiências explicitamente vinculadas ao cargo OU sem
     * nenhum vínculo (disponíveis para todos).
     *
     * Quando $somenteVinculadas for true, retorna APENAS as experiências
     * que possuem vínculo explícito com o cargo na tb_experiencias_cargos_elegiveis.
     */
    public function listarExperienciasPorCargo(int $idCargo, bool $somenteVinculadas = false)
    {
        $builder = $this->db->table('tb_experiencias e')
            ->select('e.ds_nome_experiencia, e.ds_tipo_experiencia, e.pk_id_experiencia')
            ->orderBy('e.ds_nome_experiencia', 'ASC');

        if ($somenteVinculadas) {
            $builder
                ->join('tb_experiencias_cargos_elegiveis ele', 'ele.fk_id_experiencia = e.pk_id_experiencia', 'inner')
                ->where('ele.fk_id_cargo', $idCargo);

            return $builder->get()->getResult();
        }

        $subQuery = $this->db->table('tb_experiencias_cargos_elegiveis')
            ->select('fk_id_experiencia')
            ->where('fk_id_cargo', $idCargo)
            ->getCompiledSelect();

        $builder->where("(
            e.pk_id_experiencia IN ({$subQuery})
            OR NOT EXISTS (
                SELECT 1 FROM tb_experiencias_cargos_elegiveis ele2
                WHERE ele2.fk_id_experiencia = e.pk_id_experiencia
            )
        )", null, false);

        return $builder->get()->getResult();
    }
}
