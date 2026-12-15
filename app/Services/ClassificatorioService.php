<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Publica\CargosModel;
use App\Services\Interfaces\IClassificatorioService;
use CodeIgniter\Database\BaseConnection;

class ClassificatorioService implements IClassificatorioService
{
    public function __construct(
        private CargosModel $cargosModel,
        private ExperienciaService $experienciaService,
        private EscolaridadeService $escolaridadeService,
        private AperfeicoamentoService $aperfeicoamentoService,
        private CriterioAdicionalService $criterioAdicionalService,
        private BaseConnection $db,
    ) {}

    public function buscarDadosCargo(int $cargoId): ?object
    {
        return $this->cargosModel->where('pk_id_cargo', $cargoId)->first();
    }



    public function buscarRequisitos(int $cargoId): array
    {
        return [
            'experienciasClassificatorias' => $this->experienciaService->buscarRequisitos($cargoId),
            'escolaridadesClassificatorias' => $this->escolaridadeService->buscarRequisitos($cargoId),
            'aperfeicoamentosClassificatorios' => $this->aperfeicoamentoService->buscarRequisitos($cargoId),
            'criteriosAdicionaisClassificatorios' => $this->criterioAdicionalService->buscarRequisitos($cargoId),
        ];
    }

    public function buscarDadosCadastrados(int $candidatoId, int $cargoId, int $processoId): array
    {
        $experiencias = $this->experienciaService->buscarDadosCadastrados($candidatoId, $cargoId, $processoId);
        $escolaridades = $this->escolaridadeService->buscarDadosCadastrados($candidatoId, $cargoId, $processoId);
        $aperfeicoamentos = $this->aperfeicoamentoService->buscarDadosCadastrados($candidatoId, $cargoId, $processoId);
        $criterios = $this->criterioAdicionalService->buscarDadosCadastrados($candidatoId, $cargoId, $processoId);

        return array_merge(
            $experiencias,
            $escolaridades,
            $aperfeicoamentos,
            $criterios,
            [
                'experienciasSalvas' => $experiencias['experienciasSalvas'] ?? [],
                'idsEscolaridades' => $escolaridades['idsEscolaridades'] ?? [],
                'idsAperfeicoamentos' => $aperfeicoamentos['idsAperfeicoamentos'] ?? [],
                'idsCriteriosAdicionais' => $criterios['idsCriteriosAdicionais'] ?? [],
                'escolaridadesIndexadas' => $escolaridades['escolaridadesIndexadas'] ?? [],
                'criteriosAdicionaisIndexados' => $criterios['criteriosAdicionaisIndexados'] ?? [],
                'aperfeicoamentosIndexados' => $aperfeicoamentos['aperfeicoamentosIndexados'] ?? [],
            ]
        );
    }

    public function processarFormulario(array $post, int $candidatoId, int $cargoId, int $processoId): bool
    {
        $dadosCargo = $this->buscarDadosCargo($cargoId);
        $secretariaId = $dadosCargo?->fk_id_secretaria !== null ? (int) $dadosCargo->fk_id_secretaria : null;

        $this->db->transStart();

        try {
            $this->experienciaService->processarFormulario($post, $candidatoId, $cargoId, $processoId, $secretariaId);
            $this->escolaridadeService->processarFormulario($post, $candidatoId, $cargoId, $processoId, $secretariaId);
            $this->aperfeicoamentoService->processarFormulario($post, $candidatoId, $cargoId, $processoId, $secretariaId);
            $this->criterioAdicionalService->processarFormulario($post, $candidatoId, $cargoId, $processoId, $secretariaId);

            $this->db->transComplete();

            return true;
        } catch (\Exception $e) {
            $this->db->transRollback();
            log_message('error', 'Erro ao processar formulário classificatório: ' . $e->getMessage());
            throw $e;
        }
    }
}
