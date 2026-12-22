<?php

namespace App\Controllers\Admin;

use CodeIgniter\Exceptions\PageNotFoundException;
use App\Enums\Admin\ServicosUsuariosEnum;
use App\Models\Admin\ExperienciasModel;
use App\Services\Admin\Experiencias\ExperienciaService;
use App\Services\Admin\Experiencias\ExperienciaGridService;

class Experiencias extends BaseController
{
    protected $experienciasModel;

    public function __construct() {
        $this->experienciasModel = new \App\Models\Admin\ExperienciasModel();
    }

    public function index($camada1 = '', $camada2 = 'pages', $page = 'Experiencias')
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

        $grid = service('experienciaGridService')->experiencias($secretariaId);

        if (!is_array($grid) || !isset($grid['data'], $grid['columns'])) {
            throw new \RuntimeException('Grid retornado em formato inválido');
        }

        return view('Admin/layoutDash', [
            'camada1'              => $camada1,
            'camada2'              => $camada2,
            'pagina'               => $page,
            'tipo'                 => 'experiencias',
            'titulo'               => 'Gerenciar Experiências',
            'experiencias'         => $grid['data'],
            'titulosTabela'        => $grid['columns'],
            'experienciasPorCargo' => $grid['porCargo'] ?? [],
            'titulosTabelaCargo'   => $grid['columnsCargo'] ?? [],
            'user'                 => session('nome'),
        ]);
    }

    public function formularioCadastro($camada1 = 'pages', $camada2 = 'cadastros', $page = 'formExperiencias')
    {
        return $this->renderFormulario([
            'acao'     => 'create',
            'camada1'  => $camada1,
            'camada2'  => $camada2,
            'page'     => $page,
        ]);
    }

    public function formularioAlteracao($id, $camada1 = 'pages', $camada2 = 'cadastros', $page = 'formExperiencias')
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
            ? ServicosUsuariosEnum::EXPERIENCIAS_ALTERAR
            : ServicosUsuariosEnum::EXPERIENCIAS_CRIAR;

        if (! pode_executar($permissao)) {
            redirect()->route('Experiencias')
                ->with('mensagemError', 'Você não tem permissão para ' . ($acao === 'update' ? 'alterar' : 'cadastrar') . ' experiências.')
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
            'page'    => 'formExperiencias',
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
            $dados = $this->experienciasModel->find($config['id']);
        }

        $cargosModel = new \App\Models\Admin\CargosModel();
        $cargos = $cargosModel
            ->where('fk_id_secretaria', $secretariaId)
            ->orderBy('ds_nome_cargo', 'asc')
            ->findAll();

        $cargosVinculadosIds = [];
        if ($config['acao'] === 'update' && $config['id']) {
            foreach (service('experienciasCargosElegiveisModel')->where('fk_id_experiencia', $config['id'])->findAll() as $vinc) {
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
                'pk_id_experiencia'   => $this->request->getPost('pk_id_experiencia'),
                'ds_nome_experiencia' => $this->request->getPost('ds_nome_experiencia'),
                'ds_tipo_experiencia' => $this->request->getPost('ds_tipo_experiencia'),
            ];
            $cargosVinculados = $this->request->getPost('cargos_vinculados');
            if (! is_array($cargosVinculados)) {
                $cargosVinculados = [];
            }

            if (empty($data['ds_nome_experiencia'])) {
                throw new \Exception('O nome da experiência deve ser informado.');
            }
            if (empty($data['ds_tipo_experiencia'])) {
                throw new \Exception('O tipo de experiência deve ser informado.');
            }

            $service = service('adminExperienciaService');

            if ($acao === 'update') {
                $service->atualizar((int)$data['pk_id_experiencia'], $data);
                $id = (int) $data['pk_id_experiencia'];
            } else {
                $id = $service->salvar($data);
            }

            service('experienciasCargosElegiveisModel')->sincronizarCargos($id, $cargosVinculados);

            return redirect()->route('Experiencias')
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
            if (! pode_executar(ServicosUsuariosEnum::EXPERIENCIAS_EXCLUIR)) {
                throw new \Exception('Você não tem permissão para excluir experiências.');
            }

            $id = (int) $this->request->getPost('chavePrimaria');

            if ($id <= 0) {
                throw new \InvalidArgumentException('Experiência inválida');
            }

            service('adminExperienciaService')->deletar($id);

            return redirect()
                ->route('Experiencias')
                ->with('mensagemSuccess', 'Registro excluído com sucesso');

        } catch (\Throwable $e) {
            return redirect()
                ->route('Experiencias')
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
