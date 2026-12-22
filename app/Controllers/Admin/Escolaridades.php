<?php

namespace App\Controllers\Admin;

use CodeIgniter\Exceptions\PageNotFoundException;
use App\Enums\Admin\ServicosUsuariosEnum;
use App\Models\Admin\EscolaridadesModel;
use App\Models\Admin\NiveisEscolaridadeModel;
use App\Services\Admin\Escolaridades\EscolaridadeService;
use App\Services\Admin\Escolaridades\EscolaridadeGridService;

class Escolaridades extends BaseController
{
    protected $escolaridadesModel;
    protected $niveisEscolaridadeModel;

    public function __construct() {
        $this->escolaridadesModel       = new \App\Models\Admin\EscolaridadesModel();
        $this->niveisEscolaridadeModel = new \App\Models\Admin\NiveisEscolaridadeModel();
    }

    public function index($camada1 = '', $camada2 = 'pages', $page = 'Escolaridades')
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

        $grid = service('escolaridadeGridService')->escolaridades($secretariaId);

        if (!is_array($grid) || !isset($grid['data'], $grid['columns'])) {
            throw new \RuntimeException('Grid retornado em formato inválido');
        }

        return view('Admin/layoutDash', [
            'camada1'              => $camada1,
            'camada2'              => $camada2,
            'pagina'               => $page,
            'tipo'                 => 'escolaridades',
            'titulo'               => 'Gerenciar Escolaridades',
            'escolaridades'        => $grid['data'],
            'titulosTabela'        => $grid['columns'],
            'escolaridadesPorCargo' => $grid['porCargo'] ?? [],
            'titulosTabelaCargo'   => $grid['columnsCargo'] ?? [],
            'user'                 => session('nome'),
        ]);
    }

    public function formularioCadastro($camada1 = 'pages', $camada2 = 'cadastros', $page = 'formEscolaridades')
    {
        return $this->renderFormulario([
            'acao'     => 'create',
            'camada1'  => $camada1,
            'camada2'  => $camada2,
            'page'     => $page,
        ]);
    }

    public function formularioAlteracao($id, $camada1 = 'pages', $camada2 = 'cadastros', $page = 'formEscolaridades')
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
            ? ServicosUsuariosEnum::ESCOLARIDADES_ALTERAR
            : ServicosUsuariosEnum::ESCOLARIDADES_CRIAR;

        if (! pode_executar($permissao)) {
            redirect()->route('Escolaridades')
                ->with('mensagemError', 'Você não tem permissão para ' . ($acao === 'update' ? 'alterar' : 'cadastrar') . ' escolaridades.')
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
            'page'    => 'formEscolaridades',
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
            $dados = $this->escolaridadesModel->find($config['id']);
        }

        $niveis = $this->niveisEscolaridadeModel->findAll();
        $cargosModel = new \App\Models\Admin\CargosModel();
        $cargos = $cargosModel
            ->where('fk_id_secretaria', $secretariaId)
            ->orderBy('ds_nome_cargo', 'asc')
            ->findAll();

        $cargosVinculadosIds = [];
        if ($config['acao'] === 'update' && $config['id']) {
            foreach (service('escolaridadesCargosElegiveisModel')->where('fk_id_escolaridade', $config['id'])->findAll() as $vinc) {
                $cargosVinculadosIds[] = (int) $vinc->fk_id_cargo;
            }
        }

        $viewData = [
            'camada1'             => $config['camada1'],
            'camada2'             => $config['camada2'],
            'pagina'              => $config['page'],
            'acao'                => $config['acao'],
            'dados'               => $dados,
            'niveis'              => $niveis,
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
                'pk_id_escolaridade'  => $this->request->getPost('pk_id_escolaridade'),
                'ds_nome_escolaridade' => $this->request->getPost('ds_nome_escolaridade'),
                'ds_instrucao'        => $this->request->getPost('ds_instrucao'),
                'fk_id_nivel'         => $this->request->getPost('fk_id_nivel'),
            ];
            $cargosVinculados = $this->request->getPost('cargos_vinculados');
            if (! is_array($cargosVinculados)) {
                $cargosVinculados = [];
            }

            if (empty($data['ds_nome_escolaridade'])) {
                throw new \Exception('O nome da escolaridade deve ser informado.');
            }
            if (empty($data['fk_id_nivel'])) {
                throw new \Exception('O nível deve ser selecionado.');
            }

            $service = service('adminEscolaridadeService');

            if ($acao === 'update') {
                $service->atualizar((int)$data['pk_id_escolaridade'], $data);
                $id = (int) $data['pk_id_escolaridade'];
            } else {
                $id = $service->salvar($data);
            }

            service('escolaridadesCargosElegiveisModel')->sincronizarCargos($id, $cargosVinculados);

            return redirect()->route('Escolaridades')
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
            if (! pode_executar(ServicosUsuariosEnum::ESCOLARIDADES_EXCLUIR)) {
                throw new \Exception('Você não tem permissão para excluir escolaridades.');
            }

            $id = (int) $this->request->getPost('chavePrimaria');

            if ($id <= 0) {
                throw new \InvalidArgumentException('Escolaridade inválida');
            }

            service('adminEscolaridadeService')->deletar($id);

            return redirect()
                ->route('Escolaridades')
                ->with('mensagemSuccess', 'Registro excluído com sucesso');

        } catch (\Throwable $e) {
            return redirect()
                ->route('Escolaridades')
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
