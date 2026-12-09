<?php

namespace App\Services\Admin\Classificacao;

use CodeIgniter\Database\BaseConnection;

/**
 * Responsável exclusivamente por calcular
 * a pontuação individual de um candidato.
 *
 * Aplica tetos (ds_pontuacao_maxima) por item de configuração do cargo.
 *
 * NÃO faz insert.
 * NÃO gera ranking.
 */
class PontuacaoCalculatorService
{
    public function __construct(
        private BaseConnection $db
    ) {}

    /**
     * Calcula todas as pontuações de um candidato.
     *
     * As tabelas classificatórias do candidato foram migradas para fk_id_processo.
     * Os tetos aplicados são os limites individuais por item de configuração do cargo.
     */
    public function calcular(int $candidato, int $processo, int $cargo, ?int $secretaria = null): array
    {
        return [
            'experiencias'      => $this->calcularExperiencias($candidato, $processo, $cargo, $secretaria),
            'graduacao'         => $this->calcularGraduacao($candidato, $processo, $cargo, $secretaria),
            'posgraduacao'      => $this->calcularPosGraduacao($candidato, $processo, $cargo, $secretaria),
            'mestrado'          => $this->calcularMestrado($candidato, $processo, $cargo, $secretaria),
            'doutorado'         => $this->calcularDoutorado($candidato, $processo, $cargo, $secretaria),
            'aperfeicoamentos'  => $this->calcularAperfeicoamentos($candidato, $processo, $cargo, $secretaria),
            'criterios_adicionais' => $this->calcularCriteriosAdicionais($candidato, $processo, $cargo, $secretaria),
        ];
    }

    /**
     * Aplica o limite individual de um item (teto).
     */
    private function aplicarTeto(float $pontuacao, ?float $teto): float
    {
        if ($teto !== null && $teto > 0 && $pontuacao > $teto) {
            return $teto;
        }
        return $pontuacao;
    }

    // ===================================================================
    // Experiências
    // ===================================================================
    private function calcularExperiencias(int $candidato, int $processo, int $cargo, ?int $secretaria = null): float
    {
        // Busca todas as experiências do candidato
        $builder = $this->db->table('tb_cadastrados_experiencias')
            ->select('fk_id_experiencia, ds_quantidade, ds_multiplicador')
            ->where([
                'fk_id_cadastrado' => $candidato,
                'fk_id_processo'   => $processo,
                'fk_id_cargo'      => $cargo
            ]);

        if ($secretaria !== null && $secretaria > 0) {
            $builder->groupStart()
                ->where('fk_id_secretaria', $secretaria)
                ->orWhere('fk_id_secretaria IS NULL', null, false)
                ->groupEnd();
        }

        $rows = $builder->get()->getResultArray();

        // Carrega tetos do cargo
        $tetos = [];
        $tetosBuilder = $this->db->table('tb_cargos_experiencias')
            ->select('fk_id_experiencia, ds_pontuacao_maxima')
            ->where('fk_id_cargo', $cargo)
            ->where('ds_pontuacao_maxima >', 0);

        if ($secretaria !== null && $secretaria > 0) {
            $tetosBuilder->where('fk_id_secretaria', $secretaria);
        }

        $tetosRows = $tetosBuilder->get()->getResultArray();
        foreach ($tetosRows as $row) {
            $tetos[(int) $row['fk_id_experiencia']] = (float) $row['ds_pontuacao_maxima'];
        }

        // Soma item por item aplicando tetos
        $total = 0;
        foreach ($rows as $row) {
            $idExp = (int) $row['fk_id_experiencia'];
            $pontuacao = (float) $row['ds_quantidade'] * (float) $row['ds_multiplicador'];
            $total += $this->aplicarTeto($pontuacao, $tetos[$idExp] ?? null);
        }

        return $total;
    }

    // ===================================================================
    // Escolaridades (por nível)
    // ===================================================================
    private function calcularEscolaridadesPorNivel(int $candidato, int $processo, int $cargo, int $nivel, ?int $secretaria = null): float
    {
        $builder = $this->db->table('tb_cadastrados_escolaridades escol')
            ->select('escol.fk_id_escolaridade, escol.ds_quantidade, escol.ds_multiplicador')
            ->join('tb_escolaridades e', 'e.pk_id_escolaridade = escol.fk_id_escolaridade')
            ->where([
                'escol.fk_id_cadastrado' => $candidato,
                'escol.fk_id_processo'   => $processo,
                'escol.fk_id_cargo'      => $cargo,
                'e.fk_id_nivel'          => $nivel
            ]);

        if ($secretaria !== null && $secretaria > 0) {
            $builder->groupStart()
                ->where('escol.fk_id_secretaria', $secretaria)
                ->orWhere('escol.fk_id_secretaria IS NULL', null, false)
                ->groupEnd();
        }

        $rows = $builder->get()->getResultArray();

        // Carrega tetos do cargo
        $tetos = [];
        $tetosBuilder = $this->db->table('tb_cargos_escolaridades')
            ->select('fk_id_escolaridade, ds_pontuacao_maxima')
            ->where('fk_id_cargo', $cargo)
            ->where('ds_pontuacao_maxima >', 0);

        if ($secretaria !== null && $secretaria > 0) {
            $tetosBuilder->where('fk_id_secretaria', $secretaria);
        }

        $tetosRows = $tetosBuilder->get()->getResultArray();
        foreach ($tetosRows as $row) {
            $tetos[(int) $row['fk_id_escolaridade']] = (float) $row['ds_pontuacao_maxima'];
        }

        $total = 0;
        foreach ($rows as $row) {
            $idEsc = (int) $row['fk_id_escolaridade'];
            $pontuacao = (float) $row['ds_quantidade'] * (float) $row['ds_multiplicador'];
            $total += $this->aplicarTeto($pontuacao, $tetos[$idEsc] ?? null);
        }

        return $total;
    }

    private function calcularGraduacao(int $candidato, int $processo, int $cargo, ?int $secretaria = null): float
    {
        return $this->calcularEscolaridadesPorNivel($candidato, $processo, $cargo, 3, $secretaria);
    }

    private function calcularPosGraduacao(int $candidato, int $processo, int $cargo, ?int $secretaria = null): float
    {
        return $this->calcularEscolaridadesPorNivel($candidato, $processo, $cargo, 4, $secretaria);
    }

    private function calcularMestrado(int $candidato, int $processo, int $cargo, ?int $secretaria = null): float
    {
        return $this->calcularEscolaridadesPorNivel($candidato, $processo, $cargo, 5, $secretaria);
    }

    private function calcularDoutorado(int $candidato, int $processo, int $cargo, ?int $secretaria = null): float
    {
        return $this->calcularEscolaridadesPorNivel($candidato, $processo, $cargo, 6, $secretaria);
    }

    // ===================================================================
    // Aperfeiçoamentos
    // ===================================================================
    private function calcularAperfeicoamentos(int $candidato, int $processo, int $cargo, ?int $secretaria = null): float
    {
        $builder = $this->db->table('tb_cadastrados_aperfeicoamentos')
            ->select('fk_id_curso, ds_quantidade, ds_multiplicador')
            ->where([
                'fk_id_cadastrado' => $candidato,
                'fk_id_processo'   => $processo,
                'fk_id_cargo'      => $cargo
            ]);

        if ($secretaria !== null && $secretaria > 0) {
            $builder->groupStart()
                ->where('fk_id_secretaria', $secretaria)
                ->orWhere('fk_id_secretaria IS NULL', null, false)
                ->groupEnd();
        }

        $rows = $builder->get()->getResultArray();

        // Carrega tetos do cargo
        $tetos = [];
        $tetosBuilder = $this->db->table('tb_cargos_aperfeicoamentos')
            ->select('fk_id_curso, ds_pontuacao_maxima')
            ->where('fk_id_cargo', $cargo)
            ->where('ds_pontuacao_maxima >', 0);

        if ($secretaria !== null && $secretaria > 0) {
            $tetosBuilder->where('fk_id_secretaria', $secretaria);
        }

        $tetosRows = $tetosBuilder->get()->getResultArray();
        foreach ($tetosRows as $row) {
            $tetos[(int) $row['fk_id_curso']] = (float) $row['ds_pontuacao_maxima'];
        }

        $total = 0;
        foreach ($rows as $row) {
            $idCurso = (int) $row['fk_id_curso'];
            $pontuacao = (float) $row['ds_quantidade'] * (float) $row['ds_multiplicador'];
            $total += $this->aplicarTeto($pontuacao, $tetos[$idCurso] ?? null);
        }

        return $total;
    }

    // ===================================================================
    // Critérios Adicionais
    // ===================================================================
    private function calcularCriteriosAdicionais(int $candidato, int $processo, int $cargo, ?int $secretaria = null): float
    {
        $builder = $this->db->table('tb_cadastrados_criterios')
            ->select('fk_id_criterio, ds_quantidade, ds_multiplicador')
            ->where([
                'fk_id_cadastrado' => $candidato,
                'fk_id_processo'   => $processo,
                'fk_id_cargo'      => $cargo
            ]);

        if ($secretaria !== null && $secretaria > 0) {
            $builder->groupStart()
                ->where('fk_id_secretaria', $secretaria)
                ->orWhere('fk_id_secretaria IS NULL', null, false)
                ->groupEnd();
        }

        $rows = $builder->get()->getResultArray();

        // Carrega tetos do cargo
        $tetos = [];
        $tetosBuilder = $this->db->table('tb_cargos_criterios_adicionais')
            ->select('fk_id_criterio, ds_pontuacao_maxima')
            ->where('fk_id_cargo', $cargo)
            ->where('ds_pontuacao_maxima >', 0);

        if ($secretaria !== null && $secretaria > 0) {
            $tetosBuilder->where('fk_id_secretaria', $secretaria);
        }

        $tetosRows = $tetosBuilder->get()->getResultArray();
        foreach ($tetosRows as $row) {
            $tetos[(int) $row['fk_id_criterio']] = (float) $row['ds_pontuacao_maxima'];
        }

        $total = 0;
        foreach ($rows as $row) {
            $idCriterio = (int) $row['fk_id_criterio'];
            $pontuacao = (float) $row['ds_quantidade'] * (float) $row['ds_multiplicador'];
            $total += $this->aplicarTeto($pontuacao, $tetos[$idCriterio] ?? null);
        }

        return $total;
    }

}
