<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Publica\CriteriosAdicionaisModel;
use App\Models\Publica\CadastradosCriteriosAdicionaisModel;
use App\Models\Publica\CargosCriteriosAdicionaisModel;

class CriterioAdicionalService
{
    public function __construct(
        private CriteriosAdicionaisModel $criteriosAdicionaisModel,
        private CadastradosCriteriosAdicionaisModel $criteriosAdicionaisCadastrados,
        private CargosCriteriosAdicionaisModel $criteriosAdicionaisCargo,
    ) {}

    public function buscarRequisitos(int $cargoId): array
    {
        return $this->criteriosAdicionaisModel->listarRequisitosCriteriosAdicionais($cargoId);
    }

    public function buscarDadosCadastrados(int $candidatoId, int $cargoId, int $processoId): array
    {
        $criteriosAdicionais = $this->criteriosAdicionaisCadastrados
            ->where('fk_id_cadastrado', $candidatoId)
            ->where('fk_id_cargo', $cargoId)
            ->where('fk_id_processo', $processoId)
            ->findAll();

        $criteriosAdicionaisIndexados = [];
        $idsCriteriosAdicionais = [];

        if (!empty($criteriosAdicionais)) {
            foreach ($criteriosAdicionais as $ca) {
                $criteriosAdicionaisIndexados[$ca->fk_id_criterio] = $ca->ds_quantidade ?? 0;
                $idsCriteriosAdicionais[] = $ca->fk_id_criterio;
            }
        }

        return [
            'criteriosAdicionais' => $criteriosAdicionais,
            'criteriosAdicionaisIndexados' => $criteriosAdicionaisIndexados,
            'idsCriteriosAdicionais' => $idsCriteriosAdicionais,
        ];
    }

    public function processarFormulario(array $post, int $candidatoId, int $cargoId, int $processoId, ?int $secretariaId = null): void
    {
        $criteriosAdicionais = $this->extrairDoPost($post, $cargoId, $processoId);
        $this->salvar($candidatoId, $criteriosAdicionais, $cargoId, $processoId, $secretariaId);
    }

    private function extrairDoPost(array $post, int $cargoId, int $processoId): array
    {
        $criteriosAdicionais = [];
        $lista = $this->criteriosAdicionaisCargo->where('fk_id_cargo', $cargoId)->findAll();

        foreach ($lista as $item) {
            $campo = "criterio{$item->fk_id_criterio}";
            $valor = $post[$campo] ?? null;

            if ($item->ds_tipo_campo === "CHECK") {
                $quantidade = $valor;
            } else {
                $quantidade = is_numeric($valor) ? (int) $valor : 0;
            }

            $criteriosAdicionais[] = [
                'id_processo' => $processoId,
                'id_cargo' => $cargoId,
                'id_criterio_adicional' => $item->fk_id_criterio,
                'ds_quantidade' => $quantidade,
                'ds_multiplicador' => $item->ds_pontuacao_minima,
            ];
        }

        return $criteriosAdicionais;
    }

    private function salvar(int $candidatoId, array $criteriosAdicionais, int $cargoId, int $processoId, ?int $secretariaId = null): void
    {
        $this->criteriosAdicionaisCadastrados
            ->where('fk_id_cadastrado', $candidatoId)
            ->where('fk_id_cargo', $cargoId)
            ->where('fk_id_processo', $processoId)
            ->delete();

        foreach ($criteriosAdicionais as $ca) {
            $this->criteriosAdicionaisCadastrados->insert([
                'fk_id_cadastrado' => $candidatoId,
                'fk_id_processo' => $ca['id_processo'],
                'fk_id_cargo' => $ca['id_cargo'],
                'fk_id_secretaria' => $secretariaId,
                'fk_id_criterio' => $ca['id_criterio_adicional'],
                'ds_quantidade' => $ca['ds_quantidade'],
                'ds_multiplicador' => $ca['ds_multiplicador'],
            ]);
        }
    }
}
