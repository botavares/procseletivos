<?php

namespace App\Controllers\Admin;

use CodeIgniter\Exceptions\PageNotFoundException;
use App\Enums\Admin\ServicosUsuariosEnum;
use App\Models\Admin\AperfeicoamentosModel;
use App\Services\Admin\Aperfeicoamentos\AperfeicoamentoService;
use App\Services\Admin\Aperfeicoamentos\AperfeicoamentoGridService;

class Aperfeicoamentos extends BaseController
{
    protected $aperfeicoamentosModel;

    public function __construct() {
        $this->aperfeicoamentosModel = new \App\Models\Admin\AperfeicoamentosModel();
    }

    public function index($camada1 = '', $camada2 = 'pages', $page = 'Aperfeicoamentos')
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

        $grid = service('aperfeicoamentoGridService')->aperfeicoamentos($secretariaId);

        if (!is_array($grid) || !isset($grid['data'], $grid['columns'])) {
            throw new \RuntimeException('Grid retornado em formato inválido');
        }

        return view('Admin/layoutDash', [
            'camada1'               => $camada1,
            'camada2'               => $camada2,
            'pagina'                => $page,
            'tipo'                  => 'aperfeicoamentos',
            'titulo'                => 'Gerenciar Cursos de Aperfeiçoamento',
            'aperfeicoamentos'      => $grid['data'],
            'titulosTabela'         => $grid['columns'],
            'aperfeicoamentosPorCargo' => $grid['porCargo'] ?? [],
            'titulosTabelaCargo'    => $grid['columnsCargo'] ?? [],
            'user'                  => session('nome'),
        ]);
    }

    public function formularioCadastro($camada1 = 'pages', $camada2 = 'cadastros', $page = 'formAperfeicoamentos')
    {
        return $this->renderFormulario([
            'acao'     => 'create',
            'camada1'  => $camada1,
            'camada2'  => $camada2,
            'page'     => $page,
        ]);
    }

    public function formularioAlteracao($id, $camada1 = 'pages', $camada2 = 'cadastros', $page = 'formAperfeicoamentos')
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
            ? ServicosUsuariosEnum::CURSOS_ALTERAR
            : ServicosUsuariosEnum::CURSOS_CRIAR;

        if (! pode_executar($permissao)) {
            redirect()->route('Aperfeicoamentos')
                ->with('mensagemError', 'Você não tem permissão para ' . ($acao === 'update' ? 'alterar' : 'cadastrar') . ' cursos de aperfeiçoamento.')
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
            'page'    => 'formAperfeicoamentos',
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
            $dados = $this->aperfeicoamentosModel->find($config['id']);
        }

        $cargosModel = new \App\Models\Admin\CargosModel();
        $cargos = $cargosModel
            ->where('fk_id_secretaria', $secretariaId)
            ->orderBy('ds_nome_cargo', 'asc')
            ->findAll();

        $cargosVinculadosIds = [];
        if ($config['acao'] === 'update' && $config['id']) {
            foreach (service('aperfeicoamentosCargosElegiveisModel')->where('fk_id_curso', $config['id'])->findAll() as $vinc) {
                $cargosVinculadosIds[] = (int) $vinc->fk_id_cargo;
            }
        }

        $viewData = [
            'camada1'             => $config['camada1'],
            'camada2'             => $config['camada2'],
            'pagina'              => $config['page'],
            'acao'                => $config['acao'],
            'dados'               => $dados,
            'cargos'              => $cargos,
            'cargosVinculadosIds' => $cargosVinculadosIds,
            'user'                => session('nome'),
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
                'pk_id_curso'   => $this->request->getPost('pk_id_curso'),
                'ds_nome_curso' => $this->request->getPost('ds_nome_curso'),
            ];
            $cargosVinculados = $this->request->getPost('cargos_vinculados');
            if (! is_array($cargosVinculados)) {
                $cargosVinculados = [];
            }

            if (empty($data['ds_nome_curso'])) {
                throw new \Exception('O nome do curso deve ser informado.');
            }

            $service = service('adminAperfeicoamentoService');

            if ($acao === 'update') {
                $service->atualizar((int)$data['pk_id_curso'], $data);
                $id = (int) $data['pk_id_curso'];
            } else {
                $id = $service->salvar($data);
            }

            service('aperfeicoamentosCargosElegiveisModel')->sincronizarCargos($id, $cargosVinculados);

            return redirect()->route('Aperfeicoamentos')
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
            if (! pode_executar(ServicosUsuariosEnum::CURSOS_EXCLUIR)) {
                throw new \Exception('Você não tem permissão para excluir cursos de aperfeiçoamento.');
            }

            $id = (int) $this->request->getPost('chavePrimaria');

            if ($id <= 0) {
                throw new \InvalidArgumentException('Curso de aperfeiçoamento inválido');
            }

            service('adminAperfeicoamentoService')->deletar($id);

            return redirect()
                ->route('Aperfeicoamentos')
                ->with('mensagemSuccess', 'Registro excluído com sucesso');

        } catch (\Throwable $e) {
            return redirect()
                ->route('Aperfeicoamentos')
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
