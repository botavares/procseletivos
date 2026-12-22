<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\DTOs\Admin\ContratoAditivoDTO;
use App\DTOs\Admin\ContratoRescisaoDTO;
use App\DTOs\Admin\ContratosDTO;
use App\Enums\Admin\ServicosUsuariosEnum;
use App\Services\Admin\Contratos\ContratoAditivoRescisaoFormService;
use App\Services\Admin\Contratos\ContratoFormService;
use App\Services\Admin\Contratos\ContratoGridService;
use App\Traits\Admin\AutorizacaoTrait;
use CodeIgniter\Exceptions\PageNotFoundException;

class Contratos extends BaseController
{
    use AutorizacaoTrait;

    private ContratoGridService $gridService;

    public function __construct()
    {
        $this->gridService = service('contratoGridService');
    }

    public function index(): string
    {
        return $this->listarParaGrid('Contratos');
    }

    public function convocados(): string{
        $this->validarSessao();
        $this->validarView('pages', 'ContratosConvocados');

        $grid = $this->gridService->convocados();

        return view('Admin/layoutDash', [
            'camada1'       => 'pages',
            'camada2'       => '',
            'pagina'        => 'ContratosConvocados',
            'tipo'          => 'contratos',
            'titulo'        => $grid['titulo'] ?? 'Candidatos Convocados',
            'convocados'    => $grid['convocados'] ?? [],
            'titulosTabela' => $grid['titulosTabela'] ?? [],
            'user'          => session('nome'),
        ]);
    }

    private function listarParaGrid(string $page): string
    {
        $this->validarSessao();
        $this->validarView('pages', $page);

        $grid = $this->gridService->index();

        return view('Admin/layoutDash', [
            'camada1'       => 'pages',
            'camada2'       => '',
            'pagina'        => $page,
            'tipo'          => 'contratos',
            'titulo'        => $grid['titulo'] ?? 'Contratos',
            'contratos'     => $grid['contratos'] ?? [],
            'titulosTabela' => $grid['titulosTabela'] ?? [],
            'user'          => session('nome'),
        ]);
    }

    public function contratosExpirando(): string
    {
        $this->validarSessao();
        $this->validarView('pages', 'Contratos');

        $prazo = (int) ($this->request->getGet('prazo') ?? 30);
        $grid  = $this->gridService->expirando($prazo);

        return view('Admin/layoutDash', [
            'camada1'       => 'pages',
            'camada2'       => '',
            'pagina'        => 'Contratos',
            'tipo'          => 'contratos',
            'titulo'        => $grid['titulo'],
            'contratos'     => $grid['contratos'],
            'titulosTabela' => $grid['titulosTabela'],
            'user'          => session('nome'),
        ]);
    }

    public function formularioCadastro(): string
    {
        $this->validarSessao();
        $this->validarView('pages', 'cadastros/formContratos');

        $formService = new ContratoFormService($this->request);
        $dados       = $formService->prepararFormularioNovo(0);

        return view('Admin/layoutDash', array_merge($dados, [
            'camada1' => 'pages',
            'camada2' => 'cadastros',
            'pagina'  => 'formContratos',
            'user'    => session('nome'),
        ]));
    }

    public function formContratar(int $idCandidato): string
    {
        $this->validarSessao();
        $this->validarView('pages', 'cadastros/formContratos');

        $formService = new ContratoFormService($this->request);
        $dados       = $formService->prepararFormularioNovo($idCandidato);

        return view('Admin/layoutDash', array_merge($dados, [
            'camada1' => 'pages',
            'camada2' => 'cadastros',
            'pagina'  => 'formContratos',
            'user'    => session('nome'),
        ]));
    }

    public function formAlterarContrato(int $idContrato): string
    {
        $this->validarSessao();
        $this->validarView('pages', 'cadastros/formContratos');

        $formService = new ContratoFormService($this->request);
        $dados       = $formService->prepararFormularioAlteracao($idContrato);

        return view('Admin/layoutDash', array_merge($dados, [
            'camada1' => 'pages',
            'camada2' => 'cadastros',
            'pagina'  => 'formContratos',
            'user'    => session('nome'),
        ]));
    }

    public function registrar()
    {
        $negado = $this->verificarPermissao(ServicosUsuariosEnum::CONTRATOS_REGISTRAR);
        if ($negado instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $negado;
        }

        try {
            $formService = new ContratoFormService($this->request);
            $dados       = $formService->dadosContrato();
            $dto         = new ContratosDTO($dados);
            $service     = service('contratoService');

            $id = $service->contratar($dto);

            return redirect()
                ->route('Contratos')
                ->with('mensagemSuccess', "Contrato {$id} cadastrado com sucesso");
        } catch (\Throwable $e) {
            log_message('error', '[Contratos::registrar] ' . $e->getMessage());
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', ['erro' => $e->getMessage()]);
        }
    }

    public function alterar()
    {
        $negado = $this->verificarPermissao(ServicosUsuariosEnum::CONTRATOS_ALTERAR);
        if ($negado instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $negado;
        }

        try {
            $idContrato  = (int) $this->request->getPost('pk_id_contrato');
            $formService = new ContratoFormService($this->request);
            $dados       = $formService->dadosContrato();
            $dto         = new ContratosDTO($dados);
            $service     = service('contratoService');

            $service->alterar($idContrato, $dto);

            return redirect()
                ->route('Contratos')
                ->with('mensagemSuccess', 'Contrato alterado com sucesso');
        } catch (\Throwable $e) {
            log_message('error', '[Contratos::alterar] ' . $e->getMessage());
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', ['erro' => $e->getMessage()]);
        }
    }

    public function deletar()
    {
        $negado = $this->verificarPermissao(ServicosUsuariosEnum::CONTRATOS_RESCINDIR);
        if ($negado instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $negado;
        }

        try {
            $id = (int) $this->request->getPost('chavePrimaria');
            if ($id <= 0) {
                throw new \InvalidArgumentException('Contrato inválido');
            }

            service('contratoService')->deletar($id);

            return redirect()
                ->route('Contratos')
                ->with('mensagemSuccess', 'Contrato excluído com sucesso');
        } catch (\Throwable $e) {
            log_message('error', '[Contratos::deletar] ' . $e->getMessage());
            return redirect()
                ->route('Contratos')
                ->with('mensagemError', $e->getMessage());
        }
    }

    /**
     * Stubs de funcionalidades legadas / a implementar futuramente.
     * Mantêm as rotas existentes sem referenciar models inexistentes.
     */
    /**
     * Mantém compatibilidade com rota legada de alteração.
     */
    public function alterarContrato()
    {
        return $this->alterar();
    }

    /**
     * Exibe o formulário unificado para registrar aditivo ou rescisão.
     */
    public function formAditivoRescindir(int $idContrato): string
    {
        $this->validarSessao();

        $acao  = $this->request->getGet('acao') === 'rescindir' ? 'rescindir' : 'aditivo';
        $pagina = 'formAditivoRescisao';
        $this->validarView('pages/cadastros', $pagina);

        try {
            $formService = new ContratoAditivoRescisaoFormService();
            $dados       = $formService->preparar($idContrato, $acao);
        } catch (\Throwable $e) {
            log_message('error', '[Contratos::formAditivoRescindir] ' . $e->getMessage());
            throw new PageNotFoundException($e->getMessage());
        }

        return view('Admin/layoutDash', array_merge($dados, [
            'camada1' => 'pages',
            'camada2' => 'cadastros',
            'pagina'  => $pagina,
            'user'    => session('nome'),
        ]));
    }

    /**
     * Processa o aditivo ou a rescisão enviados pelo formulário unificado.
     */
    public function aditivarRescindir()
    {
        $acao = (string) $this->request->getPost('acao');
        $permissao = $acao === 'rescindir'
            ? ServicosUsuariosEnum::CONTRATOS_RESCINDIR
            : ServicosUsuariosEnum::CONTRATOS_ALTERAR;

        $negado = $this->verificarPermissao($permissao);
        if ($negado instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $negado;
        }

        try {
            if ($acao === 'aditivo') {
                $post = $this->request->getPost();
                $post['fk_id_contrato'] = $post['pk_id_contrato'] ?? null;
                $dto = new ContratoAditivoDTO($post);
                $id  = service('contratoAditivoService')->aditivar($dto);

                return redirect()
                    ->route('Contratos')
                    ->with('mensagemSuccess', "Aditivo {$id} registrado com sucesso");
            }

            if ($acao === 'rescindir') {
                $post = $this->request->getPost();
                $post['fk_id_contrato'] = $post['pk_id_contrato'] ?? null;
                $post['dt_rescisao']    = $post['dt_data_rescisao'] ?? null;

                $dto = new ContratoRescisaoDTO($post);
                $id  = service('contratoRescisaoService')->rescindir($dto);

                return redirect()
                    ->route('Contratos')
                    ->with('mensagemSuccess', "Rescisão {$id} registrada com sucesso");
            }

            throw new \InvalidArgumentException('Ação não reconhecida.');
        } catch (\Throwable $e) {
            log_message('error', '[Contratos::aditivarRescindir] ' . $e->getMessage());
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', ['erro' => $e->getMessage()]);
        }
    }

    /**
     * Executa a verificação automática de contratos vencidos (rescisão por término).
     */
    public function atualizarVencidos()
    {
        try {
            $this->validarSessao();

            $atualizados = service('contratoService')->verificarContratosVencidos();
            $mensagem    = $atualizados > 0
                ? "{$atualizados} contrato(s) rescindido(s) automaticamente por término."
                : 'Nenhum contrato vencido encontrado.';

            return redirect()
                ->route('Contratos')
                ->with('mensagemSuccess', $mensagem);
        } catch (\Throwable $e) {
            log_message('error', '[Contratos::atualizarVencidos] ' . $e->getMessage());
            return redirect()
                ->route('Contratos')
                ->with('mensagemError', $e->getMessage());
        }
    }

    public function comunicar()
    {
        return redirect()
            ->route('Contratos')
            ->with('mensagemError', 'Funcionalidade de comunicação em desenvolvimento');
    }

    public function formComunicar(int $idContrato, int $idCurso): string
    {
        return $this->viewStub('Comunicar');
    }

    public function imprimirContrato(int $idContrato)
    {
        return $this->response->
            setJSON(['message' => 'Impressão de contrato em desenvolvimento'])
            ->setStatusCode(501);
    }

    public function imprimirAditivo(int $idContrato)
    {
        return $this->response->
            setJSON(['message' => 'Impressão de aditivo em desenvolvimento'])
            ->setStatusCode(501);
    }

    public function imprimirRescisao(int $idContrato)
    {
        return $this->response->
            setJSON(['message' => 'Impressão de rescisão em desenvolvimento'])
            ->setStatusCode(501);
    }

    public function verificarStatusCandidato(int $idCandidato)
    {
        $possuiAtivo = service('contratoService')->possuiContratoAtivo($idCandidato);
        return $this->response->setJSON(['possuiContratoAtivo' => $possuiAtivo]);
    }

    private function viewStub(string $titulo): string
    {
        $this->validarSessao();

        return view('Admin/layoutDash', [
            'camada1' => 'pages',
            'camada2' => '',
            'pagina'  => 'stub',
            'titulo'  => $titulo,
            'user'    => session('nome'),
        ]);
    }

    private function validarSessao(): void
    {
        if (!function_exists('checklogged') || !checklogged()) {
            redirect()->route('home')->with('error', 'Sua sessão expirou')->send();
            exit;
        }
    }

    private function validarView(string $camada2, string $page): void
    {
        $caminho = APPPATH . "Views/Admin/{$camada2}/{$page}_view.php";
        if (!is_file($caminho)) {
            throw new PageNotFoundException("Página não encontrada: {$page}");
        }
    }
}
