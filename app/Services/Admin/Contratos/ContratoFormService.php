<?php

declare(strict_types=1);

namespace App\Services\Admin\Contratos;

use App\Models\Admin\CandidatosModel;
use App\Models\Common\ContratosModel;
use App\Models\Common\ProcessosSeletivosModel;
use App\Models\Admin\ProcessosCargosModel;
use App\Models\Common\SetoresModel;
use CodeIgniter\HTTP\IncomingRequest;

class ContratoFormService
{
    private IncomingRequest $request;

    public function __construct(IncomingRequest $request)
    {
        $this->request = $request;
    }

    /**
     * Prepara os dados para o formulário de criação de contrato.
     * Quando um candidato vem pré-selecionado (ex: botão "contratar" na lista
     * de classificados), carrega processo e cargo relacionados.
     */
    public function prepararFormularioNovo(int $idCandidato = 0): array
    {
        $processosModel   = new ProcessosSeletivosModel();
        $cargosModel      = new ProcessosCargosModel();
        $candidatosModel  = new CandidatosModel();
        $setoresModel     = new SetoresModel();
        $contratosModel   = new ContratosModel();

        $candidato  = $idCandidato > 0 ? $candidatosModel->find($idCandidato) : null;
        $contrato   = (object) [
            'pk_id_contrato'     => null,
            'nm_numero_contrato' => null,
            'nm_ano_contrato'    => null,
            'fk_id_processo'     => $this->request->getGet('processo'),
            'fk_id_candidato'    => $idCandidato > 0 ? $idCandidato : null,
            'fk_id_cargo'        => $this->request->getGet('cargo'),
            'fk_id_setor'        => null,
            'ds_codigo_oficial'  => null,
            'dt_data_inicio'     => null,
            'dt_data_termino'    => null,
            'ds_situacao'        => null,
        ];

        return [
            'acao'          => 'create',
            'contrato'      => $contrato,
            'candidato'     => $candidato,
            'processos'     => $processosModel->findAll(),
            'cargos'        => $cargosModel->findAll(),
            'setores'       => $setoresModel->findAll(),
            'numeroContrato'=> $this->gerarNumeroContrato($contratosModel),
            'anoContrato'   => date('Y'),
            'titulo'        => 'Cadastrar Contrato',
        ];
    }

    /**
     * Prepara os dados para o formulário de alteração.
     */
    public function prepararFormularioAlteracao(int $idContrato): array
    {
        $processosModel   = new ProcessosSeletivosModel();
        $cargosModel      = new ProcessosCargosModel();
        $candidatosModel  = new CandidatosModel();
        $setoresModel     = new SetoresModel();
        $contratosModel   = new ContratosModel();

        $contrato = $contratosModel->find($idContrato);

        if (!$contrato) {
            throw new \RuntimeException('Contrato não encontrado');
        }

        $candidato = $candidatosModel->find($contrato->fk_id_candidato);

        return [
            'acao'          => 'update',
            'contrato'      => $contrato,
            'candidato'     => $candidato,
            'processos'     => $processosModel->findAll(),
            'cargos'        => $cargosModel->findAll(),
            'setores'       => $setoresModel->findAll(),
            'numeroContrato'=> $contrato->nm_numero_contrato,
            'anoContrato'   => $contrato->nm_ano_contrato,
            'titulo'        => 'Alterar Contrato',
        ];
    }

    /**
     * Retorna o payload a partir do POST para criar/atualizar um contrato.
     */
    public function dadosContrato(): array
    {
        return [
            'pk_id_contrato'     => $this->request->getPost('pk_id_contrato'),
            'nm_numero_contrato' => $this->request->getPost('nm_numero_contrato'),
            'nm_ano_contrato'    => $this->request->getPost('nm_ano_contrato'),
            'fk_id_processo'     => $this->request->getPost('fk_id_processo'),
            'fk_id_candidato'    => $this->request->getPost('fk_id_candidato'),
            'fk_id_cargo'        => $this->request->getPost('fk_id_cargo'),
            'fk_id_setor'        => $this->request->getPost('fk_id_setor'),
            'ds_codigo_oficial'  => $this->request->getPost('ds_codigo_oficial'),
            'dt_data_inicio'     => $this->formatarDataBanco('dt_data_inicio'),
            'dt_data_termino'    => $this->formatarDataBanco('dt_data_termino'),
            'ds_situacao'        => $this->request->getPost('ds_situacao'),
        ];
    }

    /**
     * Retorna o próximo número sequencial de contrato para o ano atual.
     */
    private function gerarNumeroContrato(ContratosModel $contratosModel): int
    {
        $anoAtual = (int) date('Y');
        $ultimo   = $contratosModel
            ->where('nm_ano_contrato', $anoAtual)
            ->selectMax('nm_numero_contrato')
            ->first();

        $numero = $ultimo->nm_numero_contrato ?? 0;

        return (int) $numero + 1;
    }

    /**
     * Converte data do formato d/m/Y ou Y-m-d para Y-m-d.
     */
    private function formatarDataBanco(string $campo): ?string
    {
        $valor = $this->request->getPost($campo);

        if (empty($valor)) {
            return null;
        }

        $valor = trim($valor);

        if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $valor, $matches)) {
            return "{$matches[3]}-{$matches[2]}-{$matches[1]}";
        }

        return $valor;
    }
}
