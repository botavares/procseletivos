<?php
declare(strict_types=1);

namespace App\Models\Common;

use App\Enums\Admin\ContratoStatusEnum;
use CodeIgniter\Model;

class ContratosModel extends Model
{
    protected $table = 'tb_contratos';
    protected $primaryKey = 'pk_id_contrato';
    protected $useAutoIncrement = true;
    protected $useTimestamps = false;
    protected $useSoftDeletes = true;
    protected $deletedField = 'dt_deletado';
    protected $returnType = 'object';
    protected $allowedFields = [
    'nm_numero_contrato'        ,
    'nm_ano_contrato'           ,
    'fk_id_processo'            ,
    'fk_id_candidato'           ,
    'fk_id_cargo'               ,
    'fk_id_setor'               ,
    'ds_codigo_oficial'         ,
    'dt_data_inicio'            ,
    'dt_data_termino'           ,
    'ds_situacao'               ,
    ];

    protected $validationRules = [
        'nm_numero_contrato'    => 'required',
        'nm_ano_contrato'       => 'required',
        'fk_id_processo'        => 'required',
        'fk_id_candidato'       => 'required',
        'fk_id_cargo'           => 'required',
        'fk_id_setor'           => 'required',
        'ds_codigo_oficial'     => 'required',
        'dt_data_inicio'        => 'required',
        'dt_data_termino'       => 'required',
        'ds_situacao'           => 'required',
    ];

    public function getDadosContrato()
    {
        return $this->consultarGrid()
                    ->orderBy('tb_contratos.dt_data_inicio', 'DESC')
                    ->findAll();
    }

    public function getDadoContrato($id)
    {
        return $this->consultarGrid()
                    ->where('tb_contratos.pk_id_contrato', $id)
                    ->first();
    }

    private function consultarGrid()
    {
        $this->select([
            'tb_contratos.pk_id_contrato',
            'tb_contratos.nm_numero_contrato',
            'tb_contratos.nm_ano_contrato',
            "CONCAT(tb_processos.nm_numero_processo, '/', tb_processos.nm_ano_processo) AS processo",
            'tb_cadastrados.ds_nome AS candidato',
            'tb_cargos.ds_nome_cargo AS cargo',
            'tb_setores.ds_nome_setor AS setor',
            'tb_contratos.dt_data_inicio',
            'tb_contratos.dt_data_termino',
            'tb_contratos.ds_situacao',
            'tb_contratos.ds_codigo_oficial',
        ]);

        $this->join('tb_processos', 'tb_processos.pk_id_processo = tb_contratos.fk_id_processo', 'left');
        $this->join('tb_cadastrados', 'tb_cadastrados.pk_id_cadastrado = tb_contratos.fk_id_candidato', 'left');
        $this->join('tb_cargos', 'tb_cargos.pk_id_cargo = tb_contratos.fk_id_cargo', 'left');
        $this->join('tb_setores', 'tb_setores.pk_id_setor = tb_contratos.fk_id_setor', 'left');

        return $this;
    }

    /**
     * @deprecated
     */
    public function getContratosPorId($id)
    {
        $this->select('tb_dados_pessoais.ds_nome,tb_dados_pessoais.ds_nascimento,tb_dados_pessoais.ds_cpf,tb_dados_pessoais.ds_email,ds_numero_termo,ds_ano_termo,ds_orientador,
        tb_dados_pessoais.ds_celular,tb_dados_pessoais.ds_rua,tb_dados_pessoais.ds_numero,tb_dados_pessoais.ds_complemento,tb_bairros.ds_nome_bairro,
        tb_dados_pessoais.ds_cidade,tb_dados_pessoais.ds_cep,tb_dados_pessoais.ds_uf,tb_dados_academicos.pk_id_candidato,tb_dados_academicos.ds_periodo,tb_dados_academicos.ds_registro_academico,
        tb_dados_contratos.ds_matricula,tb_editais.ds_numero_edital,tb_cursos.pk_id_curso,tb_cursos.ds_nome_curso, tb_setores.pk_id_setor, tb_setores.ds_nome_setor,tb_secretarias.ds_nome_secretaria,
        tb_secretarias.pk_id_secretaria,tb_secretarias.ds_secretario_diretor,tb_dados_pessoais.ds_celular,tb_dados_contratos.ds_turno,tb_dados_contratos.fk_id_auxilio,fk_id_seguro,
        tb_dados_contratos.pk_id_contrato, tb_dados_contratos.ds_data_ingresso, tb_dados_contratos.ds_data_encerramento, tb_dados_contratos.ds_status,ds_notificado,ds_prorrogado,tb_dados_pessoais.ds_email,
        tb_dados_contratos.ds_supervisor,ds_cargo_supervisor,tb_dados_contratos.fk_id_instituicao,tb_verificador_contratos.ds_verificador');
        $this->join('tb_dados_pessoais', 'tb_dados_pessoais.pk_id_candidato = tb_dados_contratos.fk_id_candidato');
        $this->join('tb_dados_academicos', 'tb_dados_academicos.pk_id_candidato = tb_dados_pessoais.pk_id_candidato');
        $this->join('tb_cursos', 'tb_cursos.pk_id_curso = tb_dados_academicos.fk_id_curso');
        $this->join('tb_bairros', 'tb_bairros.pk_id_bairro = tb_dados_pessoais.ds_nome_bairro');
        $this->join('tb_editais', 'tb_editais.pk_id_edital = tb_dados_contratos.fk_id_edital');
        $this->join('tb_verificador_contratos', 'tb_verificador_contratos.pk_id_contrato = tb_dados_contratos.pk_id_contrato');
        $this->join('tb_setores', 'tb_setores.pk_id_setor = tb_dados_contratos.fk_id_setor');
        $this->join('tb_secretarias', 'tb_secretarias.pk_id_secretaria = tb_setores.fk_id_secretaria');
        $this->where('tb_dados_contratos.fk_id_candidato', $id);
        return $this->first();
    }

    /**
     * Retorna contratos ativos/aditivados com término dentro do prazo informado (em dias).
     */
    public function getContratosExpirando($prazoDias)
    {
        $dataLimite = date('Y-m-d', strtotime("+{$prazoDias} days"));
        $statusAtivos = [
            ContratoStatusEnum::ATIVO->value,
            ContratoStatusEnum::ADITIVADO->value,
        ];

        return $this->consultarGrid()
                    ->whereIn('tb_contratos.ds_situacao', $statusAtivos)
                    ->where('tb_contratos.dt_data_termino <=', $dataLimite)
                    ->orderBy('tb_contratos.dt_data_termino', 'ASC')
                    ->findAll();
    }

    /**
     * Retorna contratos ativos ou aditivados, com dados do processo, candidato, cargo e setor.
     */
    public function getContratosAtivos()
    {
        $statusAtivos = [
            ContratoStatusEnum::ATIVO->value,
            ContratoStatusEnum::ADITIVADO->value,
        ];

        return $this->consultarGrid()
                    ->whereIn('tb_contratos.ds_situacao', $statusAtivos)
                    ->orderBy('tb_contratos.dt_data_termino', 'ASC')
                    ->findAll();
    }

    /**
     * @deprecated
     */
    public function getContratosPorEditalCurso($idEdital,$idCurso)
    {
        $builder = $this->db->table('tb_dados_academicos a')
        ->select(['a.*','p.*','e.*'])
        ->join('tb_dados_pessoais p', 'p.pk_id_candidato = a.pk_id_candidato')
        ->join('tb_editais_candidatos e', 'e.fk_id_candidato = a.pk_id_candidato')
        ->join('tb_dados_contratos c','c.fk_id_candidato = a.pk_id_candidato AND c.ds_status = ' . ContratoStatusEnum::ATIVO->value, 'left')
        ->where('a.fk_id_curso', $idCurso)
        ->where('e.fk_id_edital', $idEdital)
        ->where('c.fk_id_candidato IS NULL')
        ->orderBy('a.ds_periodo', 'desc')
        ->orderBy('a.ds_ensino_medio', 'asc')
        ->orderBy('p.ds_nascimento', 'asc');
        return $builder->get()->getResult();
    }

    /**
     * Retorna os contratos de um determinado candidato.
     */
    public function getContratosPorCandidato(int $idCandidato = null): array
    {
        return $this->consultarGrid()
                    ->where('tb_contratos.fk_id_candidato', $idCandidato)
                    ->findAll();
    }

    /**
     * Retorna os contratos vinculados a um processo seletivo, com dados do
     * candidato, cargo, setor e situação.
     */
    public function getContratosPorProcesso(int $processoId): array
    {
        return $this->consultarGrid()
                    ->where('tb_contratos.fk_id_processo', $processoId)
                    ->orderBy('tb_contratos.dt_data_inicio', 'DESC')
                    ->findAll();
    }

    public function getContratosPorCandidatoCurso(int $idCandidato = null, int $idCurso = null): array
    {
        $this->select('tb_dados_academicos.pk_id_candidato,tb_dados_pessoais.ds_nome,tb_dados_pessoais.ds_nascimento,ds_numero_termo,ds_ano_termo,tb_dados_pessoais.ds_nome_bairro,
        tb_dados_academicos.ds_periodo,tb_dados_contratos.ds_matricula,tb_editais.ds_numero_edital,tb_cursos.pk_id_curso,tb_cursos.ds_nome_curso, tb_setores.pk_id_setor,
        tb_setores.ds_nome_setor,tb_secretarias.ds_nome_secretaria,tb_secretarias.pk_id_secretaria,tb_dados_contratos.ds_turno,
        tb_dados_contratos.fk_id_auxilio,fk_id_seguro,tb_dados_contratos.pk_id_contrato, tb_dados_contratos.ds_data_ingresso, tb_dados_contratos.ds_data_encerramento,
        tb_dados_contratos.ds_status,ds_notificado,ds_prorrogado,tb_dados_contratos.fk_id_instituicao');
        $this->join('tb_dados_pessoais', 'tb_dados_pessoais.pk_id_candidato = tb_dados_contratos.fk_id_candidato');
        $this->join('tb_dados_academicos', 'tb_dados_academicos.pk_id_candidato = tb_dados_pessoais.pk_id_candidato');
        $this->join('tb_cursos', 'tb_cursos.pk_id_curso = tb_dados_academicos.fk_id_curso');
        $this->join('tb_editais', 'tb_editais.pk_id_edital = tb_dados_contratos.fk_id_edital');
        $this->join('tb_setores', 'tb_setores.pk_id_setor = tb_dados_contratos.fk_id_setor');
        $this->join('tb_secretarias', 'tb_secretarias.pk_id_secretaria = tb_setores.fk_id_secretaria');
        $this->where('tb_dados_contratos.fk_id_candidato', $idCandidato);
        $this->where('tb_dados_contratos.fk_id_curso', $idCurso);
        return $this->findAll();
    }
}
