<?php

namespace App\Controllers\Admin;

use CodeIgniter\Exceptions\PageNotFoundException;
use App\DTOs\Admin\SetoresDTO;

class Setores extends BaseController
{
    protected $setorService;
    protected $secretariasModel;

    public function __construct()
    {
        $this->setorService    = service('adminSetorService');
        $this->secretariasModel = service('secretariasModel');
    }

    public function index($camada1 = '', $camada2 = 'pages', $page = 'Setores')
    {
        if (! is_file(APPPATH . 'Views/Admin/' . $camada1 . '/' . $camada2 . '/' . $page . '_view.php')) {
            throw new PageNotFoundException("página não encontrada: " . $page);
        }

        if (! checklogged()) {
            return redirect()->route('home')->with('error', 'Sua sessão expirou');
        }

        $titulosTabela = [
            "Nome do Setor",
            "Secretaria",
            "Telefone",
        ];

        $parametros = [
            'camada1'       => $camada1,
            'camada2'       => $camada2,
            'pagina'        => $page,
            "titulo"        => "Gerenciar Setores",
            "setores"       => $this->setorService->listarComSecretarias(),
            "titulosTabela" => $titulosTabela,
        ];

        echo view('Admin/layoutDash', $parametros);
    }

    public function formularioCadastro($camada1 = 'pages', $camada2 = 'cadastros', $page = 'formSetores')
    {
        if (! is_file(APPPATH . 'Views/Admin/' . $camada1 . '/' . $camada2 . '/' . $page . '_view.php')) {
            throw new PageNotFoundException("página não encontrada: " . $page);
        }

        if (! checklogged()) {
            return redirect()->route('home')->with('error', 'Sua sessão expirou');
        }

        $parametros = [
            'camada1'       => $camada1,
            'camada2'       => $camada2,
            'pagina'        => $page,
            'acao'          => 'create',
            'secretarias'   => $this->secretariasModel->orderBy('ds_nome_secretaria', 'asc')->findAll(),
            'titulo'        => 'Cadastro de Setores',
        ];

        echo view('Admin/layoutDash', $parametros);
    }

    public function formularioAlteracao($id, $camada1 = 'pages', $camada2 = 'alteracoes', $page = 'formSetores')
    {
        if (! is_file(APPPATH . 'Views/Admin/' . $camada1 . '/' . $camada2 . '/' . $page . '_view.php')) {
            throw new PageNotFoundException("página não encontrada: " . $page);
        }

        if (! checklogged()) {
            return redirect()->route('home')->with('error', 'Sua sessão expirou');
        }

        $dados = $this->setorService->buscarPorId((int) $id);

        if (! $dados) {
            return redirect()->route('Setores')->with('mensagemError', 'Registro não encontrado.');
        }

        $parametros = [
            'camada1'       => $camada1,
            'camada2'       => $camada2,
            'pagina'        => $page,
            'dados'         => $dados,
            'secretarias'   => $this->secretariasModel->orderBy('ds_nome_secretaria', 'asc')->findAll(),
            'titulo'        => 'Alterar Setores',
        ];

        echo view('Admin/layoutDash', $parametros);
    }

    public function registrar()
    {
        if ($this->request->getMethod() !== 'post') {
            return redirect()->route('Setores');
        }

        $acao = $this->request->getPost('action');
        $dados = $this->request->getPost();
        $dados['fk_id_secretaria'] = $this->request->getPost('pk_id_secretaria');

        $dto = SetoresDTO::fromArray($dados);

        if ($acao === 'create') {
            $resultado = $this->setorService->criar($dto);

            if ($resultado) {
                return redirect()->route('Setores')->with('mensagemSuccess', 'Registro gravado com sucesso');
            }

            return redirect()->to(base_url_adm('Setores/formularioCadastro'))->withInput()->with('error', $this->setorService->erros());
        }

        if ($acao === 'update') {
            $dto->pkIdSetor = (int) $this->request->getPost('pk_id_setor');

            if ($this->setorService->atualizar($dto)) {
                return redirect()->route('Setores')->with('mensagemSuccess', 'Registro alterado com sucesso.');
            }

            return redirect()->route('Setores')->with('mensagemError', 'O registro não pode ser alterado.');
        }

        return redirect()->route('Setores');
    }

    public function deletar()
    {
        $id = (int) $this->request->getPost('chavePrimaria');

        if ($this->setorService->deletar($id)) {
            return redirect()->route('Setores')->with('mensagemSuccess', 'Registro excluído com sucesso');
        }

        return redirect()->route('Setores')->with('mensagemError', 'Erro ao excluir registro');
    }
}
