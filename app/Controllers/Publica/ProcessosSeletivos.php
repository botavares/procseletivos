<?php

declare(strict_types=1);

namespace App\Controllers\Publica;

use App\Controllers\BaseController;
use App\Enums\Admin\ContratoStatusEnum;
use App\Enums\Admin\SituacaoProcessosEnum;
use App\Enums\TipoCargaHorariaEnum;
use App\Services\Base\SessaoService;
use App\Services\ProcessosSeletivos\ProcessosSeletivosService;
use App\Services\Publica\ConvocacoesService;
use App\Services\ServicoService;
use App\Services\ProcessosDocumentos\ProcessosDocumentosService;
use App\Services\SecretariasService;
use App\Enums\Admin\TiposDocumentosEnum;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProcessosSeletivos extends BaseController
{
    protected ProcessosSeletivosService $processosSeletivosService;
    protected ProcessosDocumentosService $processosDocumentosService;
    protected ConvocacoesService $convocacoesService;
    protected ServicoService $servicoService;
    protected SessaoService $sessaoService;
    protected SecretariasService $secretariasService;

    public function __construct()
    {
        $this->processosSeletivosService = service('processosSeletivosService');
        $this->processosDocumentosService = service('processosDocumentosService');
        $this->convocacoesService = service('convocacoesService');
        $this->servicoService = service('servicoService');
        $this->sessaoService = service('sessao');
        $this->secretariasService = service('secretariasService');
    }

    public function index($camada1 = '', $camada2 = 'pages', $page = 'ProcessosSeletivos'){
        if (!is_file(APPPATH . 'Views/Publica/' . $camada1 . '/' . $camada2 . '/' . $page . '_view.php')) {
            throw new PageNotFoundException("página não encontrada: " . $page);
        }

        $layout = $this->sessaoService->estaLogado() ? 'Publica/layoutLogado' : 'Publica/layoutSimples';

        $parametros = [
            'camada1'                   => $camada1,
            'camada2'                   => $camada2,
            'pagina'                    => $page,
            'titulo'                    => ucfirst('Editais Ativos'),
            'dataAtual'                 => date('d/m/Y'),
        ];

        return view($layout, $parametros);
    }

    public function detalhes(int $idProcesso){
        $processo = $this->processosSeletivosService->buscarPorId($idProcesso);

        if (! $processo || $this->processoInvalido($processo)) {
            $layout = $this->sessaoService->estaLogado() ? 'Publica/layoutLogado' : 'Publica/layoutSimples';

            return view($layout, [
                'camada1' => 'pages',
                'camada2' => 'ProcessosSeletivos',
                'pagina'  => 'ProcessoInvalido',
                'titulo'  => 'Processo inválido ou cancelado',
            ]);
        }

        $secretaria = $this->secretariasService->getSecretariaById((int) ($processo->fk_id_secretaria ?? 0));

        $cargosDoProcesso = $this->processosSeletivosService->buscarCargosPorProcesso($idProcesso);

        // Adiciona label do tipo de carga horária em cada cargo e configura a remuneração formatada
        foreach ($cargosDoProcesso as $cargo) {
            // Adiciona label do tipo de carga horária
            $tipo = TipoCargaHorariaEnum::tryFrom((int) ($cargo->nm_tipo_carga_horaria ?? 0));
            $cargo->ds_tipo_carga_horaria = $tipo?->label() ?? '—';

            // Configura a remuneração formatada
            $remuneracao = $cargo->nm_remuneracao ?? null;
            if ($remuneracao !== null && $remuneracao !== '' && $remuneracao != 0) {
                $cargo->ds_remuneracao = 'R$ ' . number_format((float) $remuneracao, 2, ',', '.');
            } else {
                $cargo->ds_remuneracao = '—';
            }
        }

        // Faz a identificação da situação do processo seletivo e define a classe e o rótulo da tag correspondente
        $situacaoId = (int) ($processo->nm_situacao ?? 0);
        $enum = SituacaoProcessosEnum::tryFrom($situacaoId);
        $tagClass = match ($situacaoId) {
            SituacaoProcessosEnum::INSCRICOES_ABERTAS->value,
            SituacaoProcessosEnum::AGENDADO->value          => 'processo-status--aberto',
            SituacaoProcessosEnum::RESULTADO_PUBLICADO->value,
            SituacaoProcessosEnum::VIGENTE->value             => 'processo-status--vigente',
            default                                            => 'processo-status--encerrado',
        };
        $tagLabel = $enum?->label() ?? 'Encerrado';

        // Configura o layout e os parâmetros para a view (logado no govbr ou não)
        $layout = $this->sessaoService->estaLogado() ? 'Publica/layoutLogado' : 'Publica/layoutSimples';

        //Calcular validade em data do processo
        $validade = $this->processosSeletivosService->calcularValidade($idProcesso);

        // Buscar documentos vinculados ao processo
        $documentos = $this->processosDocumentosService->listarPorProcessoId($idProcesso);
        $documentosFormatados = [];
        
        foreach ($documentos as $doc) {
            $tipoEnum = TiposDocumentosEnum::tryFrom((int) $doc->nm_tipo);
            $documentosFormatados[] = [
                'id'                => $doc->pk_id_documento,
                'tipo'              => $tipoEnum?->label() ?? 'Documento',
                'tipo_id'           => $doc->nm_tipo,
                'numero'            => $doc->nm_numero_documento,
                'ano'               => $doc->nm_ano_documento,
                'numero_formatado'  => formatarNumeroEdital(($doc->nm_numero_documento ?? '') . ($doc->nm_ano_documento ?? '')),
                'codigo'            => $doc->ds_codigo_oficial,
                'arquivo'           => $doc->ds_arquivo,
                'link'              => $doc->ds_link,
                'vigente'           => (bool) $doc->nm_versao_vigente,
                'data_publicacao'   => isset($doc->dt_data_publicacao) ? date('d/m/Y', strtotime($doc->dt_data_publicacao)) : null,
                'data_substituicao' => isset($doc->dt_data_substituicao) ? date('d/m/Y', strtotime($doc->dt_data_substituicao)) : null,
            ];
        }

        // Separar documentos por tipo para a view
        $editais = array_values(array_filter($documentosFormatados, fn($d) => $d['tipo_id'] == TiposDocumentosEnum::EDITAL_ABERTURA->value));
        $retificacoes = array_values(array_filter($documentosFormatados, fn($d) => $d['tipo_id'] == TiposDocumentosEnum::RETIFICACAO->value));
        $resultados = array_values(array_filter($documentosFormatados, fn($d) => in_array($d['tipo_id'], [TiposDocumentosEnum::RESULTADO_PARCIAL->value, TiposDocumentosEnum::HOMOLOGACAO->value])));

        // Ordena para que a Homologação apareça sempre como primeiro resultado
        // (só pode existir uma por processo e é o documento final), seguida dos
        // Resultados Parciais do mais recente para o mais antigo.
        usort($resultados, function ($a, $b) {
            $aHomologacao = (int) $a['tipo_id'] === TiposDocumentosEnum::HOMOLOGACAO->value ? 1 : 0;
            $bHomologacao = (int) $b['tipo_id'] === TiposDocumentosEnum::HOMOLOGACAO->value ? 1 : 0;
            if ($aHomologacao !== $bHomologacao) {
                return $bHomologacao <=> $aHomologacao;
            }
            return (int) ($b['id'] ?? 0) <=> (int) ($a['id'] ?? 0);
        });

        // Em "Edital e retificações", unir editais e retificações em uma única lista
        // ordenada do mais novo para o mais antigo (maior ID primeiro). Apenas o
        // documento mais recente recebe a tag "Vigente".
        $editaisERetificacoes = array_merge($editais, $retificacoes);
        usort($editaisERetificacoes, fn($a, $b) => $b['id'] <=> $a['id']);

        if (!empty($editaisERetificacoes)) {
            $editaisERetificacoes[0]['vigente'] = true;

            for ($i = 1; $i < count($editaisERetificacoes); $i++) {
                $editaisERetificacoes[$i]['vigente'] = false;
            }
        }


        
        $parametros = [
            'camada1'       => 'pages',
            'camada2'       => 'ProcessosSeletivos',
            'pagina'        => 'DadosProcessos',
            'titulo'        => 'Detalhes do Processo Seletivo',
            'idProcesso'    => $idProcesso,
            'processo'      => $processo,
            'processoNum'   => formatarNumeroEdital(($processo->nm_numero_processo ?? '') . ($processo->nm_ano_processo ?? '')) ?? '---',
            'validade'      => $validade,
            'secretaria'    => $secretaria,
            'objetivo'      => $processo->ds_objeto ?? 'Objetivo não informado.',
            'dataInicial'   => isset($processo->dt_inicio_inscricao) ? date('d/m/Y', strtotime($processo->dt_inicio_inscricao)) : '—',
            'dataTermino'   => isset($processo->dt_fim_inscricao) ? date('d/m/Y', strtotime($processo->dt_fim_inscricao)) : '—',
            'dataHomologacao' => isset($processo->dt_data_homologacao) ? date('d/m/Y', strtotime($processo->dt_data_homologacao)) : '—',
            'situacaoId'    => $situacaoId,
            'tagClass'      => $tagClass,
            'tagLabel'      => $tagLabel,
            'cargos'             => $cargosDoProcesso,
            'editaisERetificacoes' => $editaisERetificacoes,
            'resultados'         => $resultados,
            'convocacoes'   => $this->convocacoesService->listarPorProcesso($idProcesso),
            'contratos'     => $this->montarContratosDoProcesso($idProcesso),
            'dataAtual'     => date('d/m/Y'),
        ];

        return view($layout, $parametros);
    }

    /**
     * Monta a lista de contratos do processo, com histórico de aditivos e
     * rescisões, no formato esperado pela view pública.
     */
    private function montarContratosDoProcesso(int $idProcesso): array
    {
        $contratosModel = service('dadosContratosModel');
        $aditivosModel  = service('contratosAditivosModel');
        $rescisaoModel  = service('contratosRescisaoModel');

        $contratosRaw = $contratosModel->getContratosPorProcesso($idProcesso);
        if (empty($contratosRaw)) {
            return [];
        }

        $contratos = [];
        foreach ($contratosRaw as $c) {
            $statusEnum  = ContratoStatusEnum::tryFrom((int) ($c->ds_situacao ?? 0));
            $statusLabel = $statusEnum?->label() ?? 'Ativo';
            $tagClass    = $statusEnum === ContratoStatusEnum::RESCINDIDO ? 'encerrado' : 'vigente';

            $inicio    = !empty($c->dt_data_inicio) ? date('d/m/Y', strtotime($c->dt_data_inicio)) : null;
            $termino   = !empty($c->dt_data_termino) ? date('d/m/Y', strtotime($c->dt_data_termino)) : null;
            $vigencia  = ($inicio && $termino) ? "{$inicio} a {$termino}" : ($inicio ?? '—');

            $aditivos       = $aditivosModel->buscarPorContrato((int) $c->pk_id_contrato);
            $rescisoes      = $rescisaoModel->buscarPorContrato((int) $c->pk_id_contrato);
            $aditivoIdx     = 0;
            $historico      = [];

            // Rescisões vêm primeiro, logo acima dos cards de aditivo
            foreach (array_reverse($rescisoes) as $r) {
                $partes = [];
                if (!empty($r->dt_rescisao)) {
                    $partes[] = 'encerrado em ' . date('d/m/Y', strtotime($r->dt_rescisao));
                }
                $observacao = trim((string) ($r->ds_observacao ?? ''));
                if ($observacao !== '') {
                    $partes[] = $observacao;
                }
                $historico[] = [
                    't' => 'Rescisão',
                    'x' => implode(' · ', $partes) ?: '—',
                ];
            }

            // Do mais antigo para o mais recente, para numeração correta dos aditivos
            foreach (array_reverse($aditivos) as $a) {
                $tipo        = (int) ($a->nm_tipo ?? 0);
                $observacao  = trim((string) ($a->ds_observacao ?? ''));

                if ($tipo === 1) {
                    $aditivoIdx++;
                    $label = 'Aditivo ' . str_pad((string) $aditivoIdx, 2, '0', STR_PAD_LEFT);
                    $partes = [];
                    if (!empty($a->dt_data_inicio) && !empty($a->ds_data_termino)) {
                        $partes[] = 'vigência de ' . date('d/m/Y', strtotime($a->dt_data_inicio)) . ' a ' . date('d/m/Y', strtotime($a->ds_data_termino));
                    }
                    if ($observacao !== '') {
                        $partes[] = $observacao;
                    }
                    $historico[] = [
                        't' => $label,
                        'x' => implode(' · ', $partes) ?: '—',
                    ];
                } else {
                    $partes = [];
                    if (!empty($a->ds_data_termino)) {
                        $partes[] = 'encerrado em ' . date('d/m/Y', strtotime($a->ds_data_termino));
                    }
                    if ($observacao !== '') {
                        $partes[] = $observacao;
                    }
                    $historico[] = [
                        't' => 'Rescisão',
                        'x' => implode(' · ', $partes) ?: '—',
                    ];
                }
            }

            $contratos[] = [
                'n'    => "{$c->nm_numero_contrato}/{$c->nm_ano_contrato}",
                'nm'   => $c->candidato ?? '',
                'cg'   => $c->cargo ?? '',
                'lt'   => $c->setor ?? '',
                'vg'   => $vigencia,
                'sit'  => $statusLabel,
                'tag'  => $tagClass,
                'hist' => $historico,
            ];
        }

        return $contratos;
    }

    /**
     * Serve um PDF de edital de forma segura.
     * 
     * Rota esperada: ProcessosSeletivos/obterEdital/{tipo}/{arquivo}
     * Onde tipo pode ser: original, retificacoes, republicacoes, anexos
     */
    public function obterEdital(string $tipo, string $arquivo)
    {
        // Sanitização básica
        $tipo = preg_replace('/[^a-zA-Z0-9_-]/', '', $tipo);
        $arquivo = basename($arquivo);
        
        // Tipos permitidos
        $tiposPermitidos = ['original', 'retificacoes', 'republicacoes', 'anexos'];
        if (!in_array($tipo, $tiposPermitidos, true)) {
            throw new PageNotFoundException('Tipo de documento inválido.');
        }
        
        // Extensão obrigatoriamente PDF
        if (!str_ends_with(strtolower($arquivo), '.pdf')) {
            throw new PageNotFoundException('Arquivo deve ser PDF.');
        }
        
        $path = WRITEPATH . 'uploads/editais/' . $tipo . '/' . $arquivo;

        if (!is_file($path)) {
            throw new PageNotFoundException('Arquivo não encontrado.');
        }

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $arquivo . '"')
            ->setBody(file_get_contents($path));
    }

    public function buscarServicosServidores()
    {
        $busca = $this->request->getGet('q');

        if ($busca === null) {
            return $this->response->setJSON([]);
        }

        $dataBusca = $this->servicoService->buscarServicosServidores((string) $busca);

        return $this->response->setJSON($dataBusca);
    }

    public function autenticarProcesso($token)
    {
        throw new PageNotFoundException('Funcionalidade descontinuada. Utilize os detalhes do processo seletivo.');
    }

    /**
     * Verifica se o processo deve ser considerado invalido/inacessivel publicamente.
     * Retorna true quando o registro esta deletado (soft delete) ou cancelado.
     */
    private function processoInvalido(?object $processo): bool
    {
        if ($processo === null) {
            return true;
        }

        $deletado = ($processo->dt_deletado ?? null);
        if ($deletado !== null && $deletado !== '' && $deletado !== '0000-00-00 00:00:00') {
            return true;
        }

        return false;
    }
}
