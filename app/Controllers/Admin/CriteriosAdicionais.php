<?php

namespace App\Controllers\Admin;

use CodeIgniter\Exceptions\PageNotFoundException;
use App\Enums\Admin\ServicosUsuariosEnum;
use App\Models\Admin\CriteriosAdicionaisModel;
use App\Services\Admin\CriteriosAdicionais\CriterioAdicionalService;
use App\Services\Admin\CriteriosAdicionais\CriterioAdicionalGridService;

class CriteriosAdicionais extends BaseController
{
    protected $criteriosAdicionaisModel;

    public function __construct() {
        $this->criteriosAdicionaisModel = new \App\Models\Admin\CriteriosAdicionaisModel();
    }

    public function index($camada1 = '', $camada2 = 'pages', $page = 'CriteriosAdicionais')
    {
        return $this->listarParaGrid($camada1, $camada2, $page);
    }

    private function listarParaGrid(string $camada1, string $camada2, string $page)
    {
        $this->validarSessao();
        $this->validarView($camada1, $camada2, $page);

        $secretariaId = (int) session('fk_id_secretaria');

        if ($secretariaId <= 0) {
            return redirect()
                ->route('home')
                ->with('error', 'Sua sessão não contém a secretaria vinculada. Faça login novamente.');
        }

        $grid = service('criterioAdicionalGridService')->criterios($secretariaId);

        if (!is_array($grid) || !isset($grid['data'], $grid['columns'])) {
            throw new \RuntimeException('Grid retornado em formato inválido');
        }

        return view('Admin/layoutDash', [
            'camada1'        => $camada1,
            'camada2'        => $camada2,
            'pagina'         => $page,
            'tipo'           => 'criteriosadicionais',
            'titulo'         => 'Gerenciar Critérios Adicionais',
            'criterios'      => $grid['data'],
            'titulosTabela'  => $grid['columns'],
            'user'           => session('nome'),
        ]);
    }

    public function formularioCadastro($camada1 = 'pages', $camada2 = 'cadastros', $page = 'formCriteriosAdicionais')
    {
        return $this->renderFormulario([
            'acao'     => 'create',
            'camada1'  => $camada1,
            'camada2'  => $camada2,
            'page'     => $page,
        ]);
    }

    public function formularioAlteracao($id, $camada1 = 'pages', $camada2 = 'cadastros', $page = 'formCriteriosAdicionais')
    {
        return $this->renderFormulario([
            'id'       => $id,
            'acao'     => 'update',
            'camada1'  => $camada1,
            'camada2'  => $camada2,
            'page'     => $page,
        ]);
    }

    private function bloquearSemPermissao(string $acao): void
    {
        $permissao = $acao === 'update'
            ? ServicosUsuariosEnum::CRITERIOS_ALTERAR
            : ServicosUsuariosEnum::CRITERIOS_CRIAR;

        if (! pode_executar($permissao)) {
            redirect()->route('CriteriosAdicionais')
                ->with('mensagemError', 'Você não tem permissão para ' . ($acao === 'update' ? 'alterar' : 'cadastrar') . ' critérios adicionais.')
                ->send();
            exit;
        }
    }

    private function renderFormulario(array $config)
    {
        $config = array_merge([
            'id'      => null,
            'camada1' => 'pages',
            'camada2' => 'cadastros',
            'page'    => 'formCriteriosAdicionais',
        ], $config);

        $this->validarSessao();
        $this->bloquearSemPermissao($config['acao']);
        $this->validarView($config['camada1'], $config['camada2'], $config['page']);

        $secretariaId = (int) session('fk_id_secretaria');

        if ($secretariaId <= 0) {
            return redirect()
                ->route('home')
                ->with('error', 'Sua sessão não contém a secretaria vinculada. Faça login novamente.');
        }

        $dados = null;
        if ($config['acao'] === 'update' && $config['id']) {
            $dados = $this->criteriosAdicionaisModel->find($config['id']);
        }

        $cargosModel = new \App\Models\Admin\CargosModel();
        $cargos = $cargosModel
            ->where('fk_id_secretaria', $secretariaId)
            ->orderBy('ds_nome_cargo', 'asc')
            ->findAll();

        $viewData = [
            'camada1' => $config['camada1'],
            'camada2' => $config['camada2'],
            'pagina'  => $config['page'],
            'acao'    => $config['acao'],
            'dados'   => $dados,
            'cargos'  => $cargos,
            'user'    => session('nome'),
        ];

        $padroes = ['id', 'acao', 'camada1', 'camada2', 'page', 'titulo'];
        foreach ($config as $chave => $valor) {
            if (!in_array($chave, $padroes, true)) {
                $viewData[$chave] = $valor;
            }
        }

        return view('Admin/layoutDash', $viewData);
    }

    public function registrar()
    {
        try {
            $acao = $this->request->getPost('action') ?? 'create';
            $this->bloquearSemPermissao($acao);

            $data = [
                'pk_id_criterio'  => $this->request->getPost('pk_id_criterio'),
                'fk_id_cargo'      => $this->request->getPost('fk_id_cargo') ?: null,
                'ds_nome_criterio' => $this->request->getPost('ds_nome_criterio'),
            ];

            if (empty($data['ds_nome_criterio'])) {
                throw new \Exception('O nome do critério deve ser informado.');
            }

            $service = service('adminCriterioAdicionalService');

            if ($acao === 'update') {
                $service->atualizar((int)$data['pk_id_criterio'], $data);
            } else {
                $id = $service->salvar($data);
            }

            return redirect()->route('CriteriosAdicionais')
                ->with('mensagemSuccess', 'Registro salvo com sucesso');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('errors', ['erro' => $e->getMessage()]);
        }
    }

    public function deletar()
    {
        try {
            if (! pode_executar(ServicosUsuariosEnum::CRITERIOS_EXCLUIR)) {
                throw new \Exception('Você não tem permissão para excluir critérios adicionais.');
            }

            $id = (int) $this->request->getPost('chavePrimaria');

            if ($id <= 0) {
                throw new \InvalidArgumentException('Critério adicional inválido');
            }

            service('adminCriterioAdicionalService')->deletar($id);

            return redirect()
                ->route('CriteriosAdicionais')
                ->with('mensagemSuccess', 'Registro excluído com sucesso');

        } catch (\Throwable $e) {
            return redirect()
                ->route('CriteriosAdicionais')
                ->with('mensagemError', $e->getMessage());
        }
    }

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
}
