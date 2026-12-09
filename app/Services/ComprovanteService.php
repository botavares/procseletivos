<?php

declare(strict_types=1);

namespace App\Services;

use App\Formatters\DeficienciaFormatter;
use App\Models\Admin\CargosModel;
use App\Models\Admin\CandidatosModel;
use App\Models\Admin\ProtocolosModel;
use App\Services\Interfaces\IComprovanteService;
use App\Services\Interfaces\IPdfService;

class ComprovanteService implements IComprovanteService
{
    public function __construct(
        private CandidatosModel $modelCandidatos,
        private CargosModel $modelCargos,
        private ProtocolosModel $modelProtocolos,
        private IPdfService $pdfService,
    ) {}

    public function gerarComprovanteCompleto(int $idEdital, int $idCargo, int $idCandidato): object
    {
        // O parâmetro $idEdital mantém o nome por compatibilidade da interface,
        // mas após a eliminação da tabela tb_editais ele representa o ID do processo seletivo.
        $dadosComprovante = $this->obterDadosComprovante($idEdital, $idCargo, $idCandidato);

        if ($dadosComprovante === null) {
            return (object) [
                'conteudo'    => null,
                'nomeArquivo' => null,
                'tipoMime'    => null,
                'erro'        => 'Protocolo não encontrado para este candidato, cargo e processo.',
            ];
        }

        $pdfContent = $this->pdfService->gerarPdf($dadosComprovante, 'comprovante');

        return (object) [
            'conteudo'    => $pdfContent,
            'nomeArquivo' => "comprovante_candidato_{$idCandidato}.pdf",
            'tipoMime'    => 'application/pdf',
            'erro'        => null,
        ];
    }

    private function obterDadosComprovante(int $idEdital, int $idCargo, int $idCandidato): ?array
    {
        $dadosCandidatos = $this->modelCandidatos->where('pk_id_cadastrado', $idCandidato)->first();
        $nomeCargo       = $this->modelCargos->where('pk_id_cargo', $idCargo)->select('ds_nome_cargo')->first();
        $dadosProtocolos = $this->modelProtocolos
            ->where('fk_id_cadastrado', $idCandidato)
            ->where('fk_id_cargo', $idCargo)
            ->where('fk_id_processo', $idEdital)
            ->first();

        if (!$dadosProtocolos) {
            return null;
        }

        $def = DeficienciaFormatter::formatar(
            isset($dadosCandidatos->fk_id_pne) ? (int) $dadosCandidatos->fk_id_pne : null,
            $dadosCandidatos->ds_outra_pne ?? null
        );

        return [
            'brasao'        => imageToBase64(ROOTPATH . '/public/publica/external/img/brasao.png'),
            'fundo'         => imageToBase64(ROOTPATH . '/public/publica/external/img/fundo.jpg'),
            'nomeCargo'     => $nomeCargo->ds_nome_cargo ?? null,
            'edital'        => 'Processo Seletivo',
            'protocolo'     => $dadosProtocolos->ds_protocolo,
            'dadosPessoais' => $dadosCandidatos,
            'nascimento'    => date('d/m/Y', strtotime($dadosCandidatos->ds_nascimento)),
            'deficiencia'   => $def,
            'dataCadastro'  => date('d/m/Y', strtotime($dadosProtocolos->ds_data_protocolo)),
            'horaCadastro'  => date('H:i:s', strtotime($dadosProtocolos->ds_hora_protocolo)),
        ];
    }
}
