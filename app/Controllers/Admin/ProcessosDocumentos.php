<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\DTOs\Admin\ProcessosDocumentosDTO;
use App\Enums\Admin\TiposDocumentosEnum;
use App\Models\Admin\ProcessosCargosModel;
use App\Models\Admin\SecretariasModel;
use App\Models\Common\ProcessosSeletivosModel;
use App\Services\Admin\ProcessosConvocacao\ProcessosConvocacaoService;
use App\Services\ProcessosDocumentos\ProcessosDocumentosService;
use App\Traits\Admin\AutorizacaoTrait;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProcessosDocumentos extends BaseController
{
    use AutorizacaoTrait;
    public function __construct(
        protected ?ProcessosDocumentosService $service = null,
        protected ?ProcessosSeletivosModel $processosModel = null,
        protected ?SecretariasModel $secretariasModel = null,
        protected ?ProcessosCargosModel $processosCargosModel = null,
        protected ?ProcessosConvocacaoService $convocacaoService = null,
    ) {
        $this->service ??= service('processosDocumentosService');
        $this->processosModel ??= new ProcessosSeletivosModel();
        $this->secretariasModel ??= new SecretariasModel();
        $this->processosCargosModel ??= service('processosCargosModel');
        $this->convocacaoService ??= service('processosConvocacaoService');
    }

    /* =============================================================
     * LISTAGEM (GRID INICIAL)
     ============================================================= */
    public function index($camada1 = '', $camada2 = 'pages', $page = 'Documentos')
    {
        return $this->listarParaGrid($camada1, $camada2, $page);
    }

    private function listarParaGrid(string $camada1, string $camada2, string $page)
    {
        $this->validarSessao();
        $this->validarView($camada1, $camada2, $page);

        $fkIdSecretaria = (int) session('fk_id_secretaria');
        if ($fkIdSecretaria <= 0) {
            return redirect()
                ->route('Dashboard')
                ->with('mensagemError', 'Secretaria não identificada na sessão.');
        }

        $documentos = $this->service->listarPorSecretaria($fkIdSecretaria);

        // Enriquecer com label do tipo
        foreach ($documentos as $doc) {
            $enum = TiposDocumentosEnum::tryFrom((int) $doc->nm_tipo);
            $doc->tipo_label = $enum?->label() ?? 'Desconhecido';
        }

        return view('Admin/layoutDash', [
            'camada1'    => $camada1,
            'camada2'    => $camada2,
            'pagina'     => $page,
            'titulo'     => 'Gerenciar Documentos',
            'documentos' => $documentos,
            'user'       => session('nome'),
        ]);
    }

    /* =============================================================
     * FORMULÁRIOS
     ============================================================= */
    public function formularioCadastro($idProcesso = null, $from = null, $camada1 = 'pages', $camada2 = 'cadastros', $page = 'formProcessosDocumentos')
    {
        return $this->renderFormulario([
            'acao'        => 'create',
            'idProcesso'  => $idProcesso,
            'from'        => $from,
            'camada1'     => $camada1,
            'camada2'     => $camada2,
            'page'        => $page,
        ]);
    }

    public function formularioAlteracao($id, $camada1 = 'pages', $camada2 = 'cadastros', $page = 'formProcessosDocumentos')
    {
        return $this->renderFormulario([
            'id'      => $id,
            'acao'    => 'update',
            'camada1' => $camada1,
            'camada2' => $camada2,
            'page'    => $page,
        ]);
    }

    private function renderFormulario(array $config)
    {
        $config = array_merge([
            'id'          => null,
            'idProcesso'  => null,
            'acao'        => 'create',
            'camada1'     => 'pages',
            'camada2'     => 'cadastros',
            'page'        => 'formProcessosDocumentos',
            'from'        => null,
        ], $config);

        $this->validarView($config['camada1'], $config['camada2'], $config['page']);
        $this->validarSessao();

        $fkIdSecretaria = (int) session('fk_id_secretaria');
        if ($fkIdSecretaria <= 0) {
            return redirect()
                ->route('Dashboard')
                ->with('mensagemError', 'Secretaria não identificada na sessão.');
        }

        $dados = null;
        if ($config['acao'] === 'update' && $config['id']) {
            $dados = $this->service->buscarPorId((int) $config['id']);
            if (!$dados) {
                return redirect()
                    ->route('ProcessosDocumentos')
                    ->with('mensagemError', 'Documento não encontrado.');
            }
        }

        $processos = $this->processosModel->porSecretaria($fkIdSecretaria);
        $tiposDocumentosPermitidos = $this->tiposDocumentosPermitidos();

        $proximosNumerosConvocacao = [];
        foreach ($processos as $proc) {
            $proximosNumerosConvocacao[(int) $proc->pk_id_processo] = [
                'numero' => $this->convocacaoService->contarPorProcesso((int) $proc->pk_id_processo) + 1,
                'ano'    => (int) ($proc->nm_ano_processo ?? 0),
            ];
        }

        $returnUrl = match ($config['from']) {
            'alteracao' => 'ProcessosSeletivos/formularioAlteracao/' . ($config['idProcesso'] ?? 0),
            default     => !empty($config['idProcesso'])
                ? 'ProcessosSeletivos'
                : 'ProcessosDocumentos',
        };

        $fkProcessoSelecionado = (int) ($dados->fk_processo_referencia ?? $config['idProcesso'] ?? 0);

        $documentosProcesso = [];
        $processoSelecionado = null;
        $cargosProcesso = [];
        $convocacaoVinculada = null;
        $existeEditalAbertura = false;
        if ($fkProcessoSelecionado > 0) {
            $documentosProcesso = $this->service->listarPorProcessoIdParaGrid($fkProcessoSelecionado);
            $processoSelecionado = $this->processosModel->find($fkProcessoSelecionado);
            $cargosProcesso = $this->processosCargosModel->buscarPorProcesso($fkProcessoSelecionado);
            $existeEditalAbertura = $this->service->existeEditalAbertura($fkProcessoSelecionado, $fkIdSecretaria);

            if ($dados) {
                $convocacaoVinculada = $this->convocacaoService->buscarPorDocumento((int) $dados->pk_id_documento);
            }
        }

        // Documentos visíveis no grid respeitam as permissões do usuário.
        // A lista completa continua sendo enviada ao JS para popular o dropdown de retificação.
        $documentosProcessoVisiveis = array_values(array_filter(
            $documentosProcesso ?? [],
            static function ($doc): bool {
                $tipo = TiposDocumentosEnum::tryFrom((int) ($doc->nm_tipo ?? 0));
                return $tipo && pode_executar($tipo->permissao());
            }
        ));

        // Em alteração, o tipo atual do documento deve continuar disponível no dropdown
        // mesmo que o usuário não tenha permissão para criar novos documentos daquele tipo.
        if ($dados) {
            $tipoAtual = TiposDocumentosEnum::tryFrom((int) $dados->nm_tipo);
            if ($tipoAtual && !in_array($tipoAtual, $tiposDocumentosPermitidos, true)) {
                $tiposDocumentosPermitidos[] = $tipoAtual;
            }
        }

        return view('Admin/layoutDash', [
            'camada1'               => $config['camada1'],
            'camada2'               => $config['camada2'],
            'pagina'                => $config['page'],
            'acao'                  => $config['acao'],
            'dados'                 => $dados,
            'processos'             => $processos,
            'cargosProcesso'        => $cargosProcesso,
            'convocacaoVinculada'   => $convocacaoVinculada,
            'idProcesso'                   => $config['idProcesso'],
            'returnUrl'                    => $returnUrl,
            'processoSelecionado'          => $processoSelecionado,
            'documentosProcesso'           => $documentosProcesso,
            'documentosProcessoVisiveis'   => $documentosProcessoVisiveis,
            'proximosNumerosConvocacao'    => $proximosNumerosConvocacao,
            'possuiCargosVinculados'       => !empty($cargosProcesso),
            'existeEditalAbertura'         => $existeEditalAbertura,
            'tipoEditalAbertura'           => TiposDocumentosEnum::EDITAL_ABERTURA->value,
            'tiposDocumentosPermitidos'    => $tiposDocumentosPermitidos,
            'titulo'                       => ($config['acao'] === 'update' ? 'Alterar' : 'Cadastrar') . ' Documento',
            'user'                         => session('nome'),
        ]);
    }

    /* =============================================================
     * AÇÕES CRUD
     ============================================================= */
    public function registrar()
    {
        try {
            $fkIdSecretaria = (int) session('fk_id_secretaria');
            if ($fkIdSecretaria <= 0) {
                throw new \Exception('Sua sessão não contém a secretaria vinculada. Faça logout e login novamente.');
            }

            $acao = $this->request->getPost('acao') ?? 'create';

            $rules = [
                'fk_processo_referencia'  => 'required|integer',
                'fk_id_secretaria'        => 'required|integer',
                'nm_tipo'                 => 'required|integer|in_list[1,2,3,4,5,6,7]',
                'nm_numero_documento'     => 'required|integer|apenas_numeros',
                'nm_ano_documento'        => 'required|integer|ano_atual_ou_futuro',
                'dt_data_publicacao'      => 'required|valid_date[d/m/Y]',
                'ds_codigo_oficial'       => 'required|string|max_length[255]',
                'ds_arquivo'              => 'permit_empty|arquivo_pdf_condicional',
                'nm_versao_vigente'       => 'required|integer|versao_vigente_regra',
                'nm_documento_retificado' => 'required|integer|documento_retificado_regra',
            ];

            $messages = [
                'fk_processo_referencia' => [
                    'required' => 'O campo Processo de Referência é obrigatório.',
                    'integer'  => 'O campo Processo de Referência deve ser um número inteiro.',
                ],
                'fk_id_secretaria' => [
                    'required' => 'A secretaria vinculada não foi identificada.',
                    'integer'  => 'A secretaria vinculada deve ser um número inteiro.',
                ],
                'fk_id_cargo' => [
                    'required' => 'O campo Cargo é obrigatório para Edital de Convocação.',
                    'integer'  => 'O campo Cargo deve ser um número inteiro.',
                ],
                'nm_tipo' => [
                    'required' => 'O campo Tipo é obrigatório.',
                    'integer'  => 'O campo Tipo deve ser um número inteiro.',
                    'in_list'  => 'O campo Tipo deve ser um valor válido (1 a 7).',
                ],
                'nm_numero_documento' => [
                    'required'      => 'O campo Número do Documento é obrigatório.',
                    'integer'         => 'O campo Número do Documento deve ser um número inteiro.',
                    'apenas_numeros'  => 'O campo Número do Documento aceita apenas números.',
                ],
                'nm_ano_documento' => [
                    'required'           => 'O campo Ano do Documento é obrigatório.',
                    'integer'              => 'O campo Ano do Documento deve ser um número inteiro.',
                    'ano_atual_ou_futuro'  => 'O campo Ano do Documento deve ser igual ou maior que o ano atual.',
                ],
                'dt_data_publicacao' => [
                    'required'   => 'O campo Data da Publicação é obrigatório.',
                    'valid_date' => 'O campo Data da Publicação deve ser uma data válida (dd/mm/AAAA).',
                ],
                'ds_codigo_oficial' => [
                    'required'   => 'O campo Código Oficial é obrigatório.',
                    'max_length' => 'O campo Código Oficial deve ter no máximo 255 caracteres.',
                ],
                'ds_arquivo' => [
                    'arquivo_pdf_condicional' => 'O arquivo PDF é obrigatório apenas para Edital de Abertura e Retificação.',
                ],
                'nm_versao_vigente' => [
                    'required'            => 'O campo Versão Vigente é obrigatório.',
                    'integer'             => 'O campo Versão Vigente deve ser um número inteiro.',
                    'versao_vigente_regra' => 'Retificação não permite valor em Versão Vigente.',
                ],
                'nm_documento_retificado' => [
                    'required'                => 'O campo Documento Retificado é obrigatório.',
                    'integer'                 => 'O campo Documento Retificado deve ser um número inteiro.',
                    'documento_retificado_regra' => 'Documento Retificado só pode ter valor quando o Tipo for Retificação.',
                ],
            ];

            if (!$this->validate($rules, $messages)) {
                $erros = $this->validator->getErrors();
                log_message('warning', '[ProcessosDocumentos::registrar] Validação falhou: ' . json_encode($erros));
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('errors', $erros)
                    ->with('mensagemError', 'Verifique os campos destacados e tente novamente.');
            }

            $fkProcessoReferencia = (int) $this->request->getPost('fk_processo_referencia');
            $tipoDocumento = (int) $this->request->getPost('nm_tipo');
            $idDocumentoAtual = $acao === 'update' ? (int) $this->request->getPost('pk_id_documento') : null;

            // Verifica permissão do tipo de documento selecionado
            $tipoDocumentoEnum = TiposDocumentosEnum::tryFrom($tipoDocumento);
            if (!$tipoDocumentoEnum || !pode_executar($tipoDocumentoEnum->permissao())) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('mensagemError', 'Você não tem permissão para manipular este tipo de documento.');
            }

            // Em alteração, também exige permissão para o tipo original do documento
            if ($acao === 'update' && $idDocumentoAtual) {
                $documentoAtual = $this->service->buscarPorId($idDocumentoAtual);
                if ($documentoAtual) {
                    $tipoAtualEnum = TiposDocumentosEnum::tryFrom((int) $documentoAtual->nm_tipo);
                    if ($tipoAtualEnum && !pode_executar($tipoAtualEnum->permissao())) {
                        return redirect()
                            ->back()
                            ->withInput()
                            ->with('mensagemError', 'Você não tem permissão para alterar este documento.');
                    }
                }
            }

            // fk_id_cargo é obrigatório apenas para Edital de Convocação
            if ($tipoDocumento === TiposDocumentosEnum::EDITAL_CONVOCACAO->value) {
                $rules['fk_id_cargo'] = 'required|integer';

                $processoConvocacao = $this->processosModel->find($fkProcessoReferencia);
                if (empty($processoConvocacao->dt_data_homologacao)) {
                    return redirect()
                        ->back()
                        ->withInput()
                        ->with('mensagemError', 'Não é possível gravar um Edital de Convocação sem uma data de homologação registrada no processo seletivo.');
                }
            }

            // Validar unicidade de Edital de Abertura por processo/secretaria
            if ($tipoDocumento === TiposDocumentosEnum::EDITAL_ABERTURA->value) {
                if ($this->service->existeEditalAbertura($fkProcessoReferencia, $fkIdSecretaria, $idDocumentoAtual)) {
                    return redirect()
                        ->back()
                        ->withInput()
                        ->with('mensagemError', 'Ja existe um Edital de Abertura para este processo seletivo.');
                }
            }

            // Se ainda nao existe edital de abertura, somente ele pode ser cadastrado
            if (
                $tipoDocumento !== TiposDocumentosEnum::EDITAL_ABERTURA->value
                && !$this->service->existeEditalAbertura($fkProcessoReferencia, $fkIdSecretaria)
            ) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('mensagemError', 'Cadastre primeiro o Edital de Abertura para este processo seletivo.');
            }

            // Tratar upload de arquivo - salva em subpastas por tipo
            $arquivoNome = '';
            $arquivoAtual = $acao === 'update' ? ($this->request->getPost('ds_arquivo_atual') ?? '') : '';
            $arquivoUpload = $this->request->getFile('ds_arquivo');
            $tipoDocumento = (int) $this->request->getPost('nm_tipo');

            if ($arquivoUpload && $arquivoUpload->isValid() && !$arquivoUpload->hasMoved()) {
                // Buscar dados do processo e secretaria para nomenclatura do arquivo
                $processo = $this->processosModel->find($fkProcessoReferencia);
                $siglaSecretaria = '';
                if ($processo) {
                    $secretaria = $this->secretariasModel->find($processo->fk_id_secretaria);
                    if ($secretaria) {
                        $siglaSecretaria = $secretaria->ds_sigla_secretaria ?? '';
                    }
                }

                $nmDocumento = (int) $this->request->getPost('nm_numero_documento');
                $nmAno = (int) $this->request->getPost('nm_ano_documento');
                $nmProcesso = (int) ($processo->nm_numero_processo ?? 0);
                $anoProcesso = (int) ($processo->nm_ano_processo ?? 0);

                $novoNome = $this->gerarNomeArquivo(
                    $tipoDocumento,
                    $nmDocumento,
                    $nmAno,
                    $nmProcesso,
                    $anoProcesso,
                    $siglaSecretaria
                );

                // Mapear tipo para pasta
                $pastas = [
                    TiposDocumentosEnum::EDITAL_ABERTURA->value   => 'original',
                    TiposDocumentosEnum::RETIFICACAO->value       => 'retificacoes',
                    TiposDocumentosEnum::RESULTADO_PARCIAL->value => 'republicacoes',
                    TiposDocumentosEnum::HOMOLOGACAO->value       => 'republicacoes',
                    TiposDocumentosEnum::EDITAL_CONVOCACAO->value => 'republicacoes',
                    TiposDocumentosEnum::COMUNICADO->value        => 'anexos',
                    TiposDocumentosEnum::REPUBLICACAO->value      => 'republicacoes',
                ];
                $pasta = $pastas[$tipoDocumento] ?? 'anexos';
                $diretorio = WRITEPATH . 'uploads/editais/' . $pasta;
                if (!is_dir($diretorio)) {
                    mkdir($diretorio, 0755, true);
                }
                $arquivoUpload->move($diretorio, $novoNome);
                $arquivoNome = $novoNome;
            } else {
                $arquivoNome = $arquivoAtual;
            }

            $fkIdSecretariaPost = (int) $this->request->getPost('fk_id_secretaria');
            if ($fkIdSecretariaPost <= 0) {
                $fkIdSecretariaPost = $fkIdSecretaria;
            }

            $dataPublicacaoBr = (string) $this->request->getPost('dt_data_publicacao');
            $dataPublicacao = $this->converterDataPublicacao($dataPublicacaoBr);

            $dto = new ProcessosDocumentosDTO(
                idDocumento: $acao === 'update' ? (int) $this->request->getPost('pk_id_documento') : null,
                secretaria: $fkIdSecretariaPost,
                processoReferencia: $fkProcessoReferencia,
                tipo: $tipoDocumento,
                numeroDocumento: (int) $this->request->getPost('nm_numero_documento'),
                anoDocumento: (int) $this->request->getPost('nm_ano_documento'),
                codigoOficial: (string) $this->request->getPost('ds_codigo_oficial'),
                link: '',
                arquivo: $arquivoNome,
                versaoVigente: (int) $this->request->getPost('nm_versao_vigente'),
                documentoRetificado: (int) $this->request->getPost('nm_documento_retificado'),
                dataPublicacao: $dataPublicacao,
            );

            $fkIdCargo = $tipoDocumento === TiposDocumentosEnum::EDITAL_CONVOCACAO->value
                ? (int) $this->request->getPost('fk_id_cargo')
                : 0;

            if ($acao === 'update' && $dto->idDocumento) {
                $sucesso = $this->service->atualizar($dto->idDocumento, $dto);
                if (!$sucesso) {
                    throw new \Exception('Falha ao atualizar o registro. Verifique se o ID existe.');
                }
                $idSalvo = $dto->idDocumento;
            } else {
                $idSalvo = $this->service->criar($dto);
            }

            if ($tipoDocumento === TiposDocumentosEnum::EDITAL_CONVOCACAO->value && $idSalvo && $fkIdCargo > 0) {
                $this->convocacaoService->sincronizarPorDocumento($idSalvo, $fkProcessoReferencia, $fkIdCargo);
            }

            log_message('info', '[ProcessosDocumentos::registrar] Registro salvo com sucesso. Ação: ' . $acao . ', ID: ' . ($idSalvo ?? 'novo'));

            $url = $acao === 'update' && $idSalvo
                ? 'ProcessosDocumentos/formularioAlteracao/' . $idSalvo
                : 'ProcessosDocumentos/formularioCadastro/' . $fkProcessoReferencia;

            return redirect()
                ->to(base_url_adm($url))
                ->with('mensagemSuccess', 'Registro salvo com sucesso');

        } catch (\Throwable $e) {
            log_message('error', '[ProcessosDocumentos::registrar] ERRO: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            return redirect()
                ->back()
                ->withInput()
                ->with('mensagemError', $e->getMessage());
        }
    }

    public function deletar()
    {
        try {
            $id = (int) $this->request->getPost('chavePrimaria');

            if ($id <= 0) {
                throw new \InvalidArgumentException('Documento inválido');
            }

            $documento = $this->service->buscarPorId($id);
            if (!$documento) {
                throw new \InvalidArgumentException('Documento não encontrado');
            }

            $tipoDocumentoEnum = TiposDocumentosEnum::tryFrom((int) $documento->nm_tipo);
            if (!$tipoDocumentoEnum || !pode_executar($tipoDocumentoEnum->permissao())) {
                throw new \InvalidArgumentException('Você não tem permissão para excluir este tipo de documento.');
            }

            $this->service->deletar($id);

            return redirect()
                ->route('ProcessosDocumentos')
                ->with('mensagemSuccess', 'Registro excluído com sucesso');

        } catch (\Throwable $e) {
            return redirect()
                ->route('ProcessosDocumentos')
                ->with('mensagemError', $e->getMessage());
        }
    }

    /* =============================================================
     * CONSULTAS PÚBLICAS (API)
     ============================================================= */
    public function buscarPorTipo(int $tipo)
    {
        return $this->response->setJSON($this->service->listarPorTipo($tipo));
    }

    /**
     * Retorna o próximo número/ano sugerido para um Edital de Convocação.
     * Usado para autopreencher os campos no formulário via AJAX.
     */
    public function proximoNumeroConvocacao(int $processoId)
    {
        $processo = $this->processosModel->find($processoId);
        if (!$processo) {
            return $this->response->setStatusCode(404)->setJSON([
                'error' => 'Processo seletivo não encontrado.',
            ]);
        }

        $quantidade = $this->convocacaoService->contarPorProcesso($processoId);

        return $this->response->setJSON([
            'numero' => $quantidade + 1,
            'ano'    => (int) ($processo->nm_ano_processo ?? 0),
        ]);
    }

    public function buscarPorNumeroProcesso(int $numero, int $ano)
    {
        return $this->response->setJSON($this->service->listarPorNumeroProcesso($numero, $ano));
    }

    public function buscarPorNumeroDocumentoEAno(int $numero, int $ano)
    {
        return $this->response->setJSON($this->service->listarPorNumeroDocumentoEAno($numero, $ano));
    }

    public function buscarPorFaixaDeTempo(string $inicio, string $fim)
    {
        return $this->response->setJSON($this->service->listarPorFaixaDeTempo($inicio, $fim));
    }

    /* =====================================================
     * GERENCIAMENTO DE NOMENCLATURA DE ARQUIVOS
     * ===================================================== */
    private function gerarNomeArquivo(int $tipo, int $numeroDocumento, int $anoDocumento, int $numeroProcesso, int $anoProcesso, string $siglaSecretaria): string
    {
        $sigla = $this->sanitizarNomeArquivo($siglaSecretaria);

        $slugs = [
            TiposDocumentosEnum::EDITAL_ABERTURA->value   => 'edital_abertura',
            TiposDocumentosEnum::RETIFICACAO->value       => 'retificacao',
            TiposDocumentosEnum::RESULTADO_PARCIAL->value => 'resultado_parcial',
            TiposDocumentosEnum::HOMOLOGACAO->value       => 'homologacao',
            TiposDocumentosEnum::EDITAL_CONVOCACAO->value => 'edital_convocacao',
            TiposDocumentosEnum::COMUNICADO->value        => 'comunicado',
            TiposDocumentosEnum::REPUBLICACAO->value      => 'republicacao',
        ];

        $slug = strtoupper($slugs[$tipo] ?? 'documento');

        $numeroDocFmt = str_pad((string) $numeroDocumento, 2, '0', STR_PAD_LEFT);
        $numeroProcFmt = str_pad((string) $numeroProcesso, 2, '0', STR_PAD_LEFT);

        if ($tipo === TiposDocumentosEnum::EDITAL_ABERTURA->value) {
            return sprintf(
                '%s_PSS_%s_%s_%s.pdf',
                $slug,
                $sigla,
                $numeroProcFmt,
                $anoProcesso
            );
        }

        return sprintf(
            '%s_%s_%s_PSS_%s_%s_%s.pdf',
            $slug,
            $numeroDocFmt,
            $anoDocumento,
            $sigla,
            $numeroProcFmt,
            $anoProcesso
        );
    }

    private function sanitizarNomeArquivo(string $nome): string
    {
        $nome = mb_strtoupper($nome, 'UTF-8');
        // Remove acentos
        $nome = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $nome);
        // Remove qualquer caractere que nao seja letra, numero, underscore ou hifen
        $nome = preg_replace('/[^A-Z0-9_-]/', '', $nome);
        return $nome;
    }

    /**
     * Converte data de publicação no formato d/m/Y para Y-m-d H:i:s.
     */
    private function converterDataPublicacao(string $dataBr): string
    {
        $data = \DateTime::createFromFormat('d/m/Y', $dataBr);
        if (!$data) {
            throw new \InvalidArgumentException('Data da Publicação inválida.');
        }
        return $data->format('Y-m-d H:i:s');
    }

    /* =====================================================
     * VALIDAÇÕES AUXILIARES
     * ===================================================== */
    private function validarSessao(): void
    {
        if (!checklogged()) {
            redirect()->route('home')->with('error', 'Sua sessão expirou')->send();
            exit;
        }
    }

    private function validarView(string $camada1, string $camada2, string $page): void
    {
        if (!is_file(APPPATH . "Views/Admin/{$camada1}/{$camada2}/{$page}_view.php")) {
            throw new PageNotFoundException("Página não encontrada: {$page}");
        }
    }

    /**
     * Retorna os tipos de documento que o usuário logado tem permissão de manipular.
     *
     * @return TiposDocumentosEnum[]
     */
    private function tiposDocumentosPermitidos(): array
    {
        return array_values(array_filter(
            TiposDocumentosEnum::cases(),
            static fn (TiposDocumentosEnum $tipo): bool => pode_executar($tipo->permissao())
        ));
    }
}
