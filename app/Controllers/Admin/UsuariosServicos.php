<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use CodeIgniter\Exceptions\PageNotFoundException;
use App\DTOs\Admin\UsuarioServicoDTO;
use App\Traits\Admin\AutorizacaoTrait;

class UsuariosServicos extends BaseController
{
    use AutorizacaoTrait;

    protected $usuarioServicoService;

    public function __construct()
    {
        $this->usuarioServicoService = service('usuarioServicoService');
    }

    public function index($camada1 = '', $camada2 = 'pages', $page = 'UsuariosServicos')
    {
        if (! is_file(APPPATH . 'Views/Admin/' . $camada1 . '/' . $camada2 . '/' . $page . '_view.php')) {
            throw new PageNotFoundException("página não encontrada: " . $page);
        }

        if (! checklogged()) {
            return redirect()->route('home')->with('error', 'Sua sessão expirou');
        }

        $negado = $this->verificarSuperAdmin();
        if ($negado !== null) {
            return $negado;
        }

        $secretariaId = (int) session('fk_id_secretaria');

        $titulosTabela = [
            "Nome",
            "Usuário",
            "E-mail",
            "Administrador",
            "Status",
        ];

        $parametros = [
            'camada1'       => $camada1,
            'camada2'       => $camada2,
            'pagina'        => $page,
            'titulo'        => 'Gerenciar Usuários e Serviços',
            'usuarios'      => $this->usuarioServicoService->listarUsuarios($secretariaId),
            'titulosTabela' => $titulosTabela,
        ];

        echo view('Admin/layoutDash', $parametros);
    }

    public function formularioCadastro($camada1 = 'pages', $camada2 = 'cadastros', $page = 'formUsuariosServicos')
    {
        if (! is_file(APPPATH . 'Views/Admin/' . $camada1 . '/' . $camada2 . '/' . $page . '_view.php')) {
            throw new PageNotFoundException("página não encontrada: " . $page);
        }

        if (! checklogged()) {
            return redirect()->route('home')->with('error', 'Sua sessão expirou');
        }

        $negado = $this->verificarSuperAdmin();
        if ($negado !== null) {
            return $negado;
        }

        $dados = $this->usuarioServicoService->buscarParaCriacao();

        $parametros = [
            'camada1'              => $camada1,
            'camada2'              => $camada2,
            'pagina'               => $page,
            'acao'                 => 'create',
            'dados'                => $dados['usuario'],
            'servicos'             => $dados['servicos'],
            'permissoesPorServico' => $dados['permissoesPorServico'],
            'permissoesUsuario'    => $dados['permissoesUsuario'],
            'titulo'               => 'Criar Novo Usuário',
        ];

        echo view('Admin/layoutDash', $parametros);
    }

    public function formularioAlteracao($id, $camada1 = 'pages', $camada2 = 'cadastros', $page = 'formUsuariosServicos')
    {
        if (! is_file(APPPATH . 'Views/Admin/' . $camada1 . '/' . $camada2 . '/' . $page . '_view.php')) {
            throw new PageNotFoundException("página não encontrada: " . $page);
        }

        if (! checklogged()) {
            return redirect()->route('home')->with('error', 'Sua sessão expirou');
        }

        $negado = $this->verificarSuperAdmin();
        if ($negado !== null) {
            return $negado;
        }

        $secretariaId = (int) session('fk_id_secretaria');

        $dados = $this->usuarioServicoService->buscarParaEdicao((int) $id, $secretariaId);

        if (! $dados) {
            return redirect()->route('UsuariosServicos')->with('mensagemError', 'Registro não encontrado.');
        }

        $parametros = [
            'camada1'              => $camada1,
            'camada2'              => $camada2,
            'pagina'               => $page,
            'acao'                 => 'update',
            'dados'                => $dados['usuario'],
            'servicos'             => $dados['servicos'],
            'permissoesPorServico' => $dados['permissoesPorServico'],
            'permissoesUsuario'    => $dados['permissoesUsuario'],
            'titulo'               => 'Atribuir Permissões ao Usuário',
        ];

        echo view('Admin/layoutDash', $parametros);
    }

    public function registrar()
    {
        if ($this->request->getMethod() !== 'post') {
            return redirect()->route('UsuariosServicos');
        }

        $negado = $this->verificarSuperAdmin();
        if ($negado !== null) {
            return $negado;
        }

        $secretariaId   = (int) session('fk_id_secretaria');
        $ehSuperAdmin    = (bool) session('eh_super_admin');
        $dados           = $this->request->getPost();
        $acao            = (string) ($dados['action'] ?? 'update');
        $dto             = UsuarioServicoDTO::fromArray($dados);

        if (! $ehSuperAdmin && $dto->flSuperAdmin === '1') {
            $dto->flSuperAdmin = '0';
        }

        if ($dto->usuarioId > 0) {
            $pertence = $this->usuarioServicoService->usuarioPertenceASecretaria($dto->usuarioId, $secretariaId);
            if (! $pertence) {
                return redirect()->route('UsuariosServicos')->with('mensagemError', 'Registro não pertence à sua secretaria.');
            }

            if (! $ehSuperAdmin) {
                $dto->flSuperAdmin = '0';
            }
        }

        $resultado = $this->usuarioServicoService->salvar($dto, $secretariaId);
        $erros = $this->usuarioServicoService->erros();

        if ($resultado) {
            $mensagem = $dto->usuarioId > 0 ? 'Registro alterado com sucesso.' : 'Usuário criado com sucesso.';
            return redirect()->route('UsuariosServicos')->with('mensagemSuccess', $mensagem);
        }

        $redirectUrl = ($dto->usuarioId > 0 || $acao === 'update')
            ? base_url_adm('UsuariosServicos/formularioAlteracao/' . $dto->usuarioId)
            : base_url_adm('UsuariosServicos/formularioCadastro');

        return redirect()->to($redirectUrl)
            ->withInput()
            ->with('errors', $erros);
    }

    private function verificarSuperAdmin(): ?\CodeIgniter\HTTP\RedirectResponse
    {
        if (! session()->get('eh_super_admin')) {
            return redirect()->to(base_url_adm('Dashboard'))->with('error', 'Apenas super administradores podem gerenciar permissões de serviço.');
        }

        return null;
    }
}
