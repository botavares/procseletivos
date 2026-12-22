<?php
namespace App\Controllers\Admin;

use DateTime;
use CodeIgniter\Exceptions\PageNotFoundException;
use App\Models\Admin\CargosModel;
use App\Models\Admin\ExperienciasModel;
use App\Models\Admin\CargosExperienciasModel;
use App\Services\Admin\LogsService;
use App\Services\Admin\Cargos\CargosExperienciasService;


class CargosExperiencias extends BaseController{

    protected $cargosData;
    protected $cargosModel;
    protected $experienciasModel;
    protected $cargosExperienciasModel;

    public function __construct(){
        
        $this->cargosModel             = new \App\Models\Admin\CargosModel();
        $this->experienciasModel       = new \App\Models\Admin\ExperienciasModel();
        $this->cargosExperienciasModel = new \App\Models\Admin\CargosExperienciasModel();
        
        $this->cargosData = [
           'cargos' => $this->cargosModel->orderBy('ds_nome_cargo', 'asc')->findAll(),
        ];
      
    }

    public function formularioCargosExperiencia($idProcesso, $id = null, $camada1 = 'pages', $camada2 = 'cadastros', $page = 'formCargosExperiencia'){
        $this->validarSessao();

        // Compatibilidade com chamada antiga: /formularioCargosExperiencia/{cargo}
        if ($id === null) {
            $id = $idProcesso;
            $idProcesso = null;
        }

        $cargo = $this->cargosModel->find($id);
        
        if (!$cargo) {
            return redirect()
                ->route('Cargos')
                ->with('mensagemError', 'Cargo não encontrado');
        }

        $experiencias = $this->experienciasModel->listarExperienciasPorCargo((int) $id, true);
        
        // Form sempre inicia em branco para nova associação
        $action = 'create';
        $cargoExperiencia = null;

        // Busca as experiências associadas ao cargo (e ao processo, quando informado)
        $experienciasDoCargo = $this->cargosExperienciasModel->listarExperienciasDoCargo($id, $idProcesso);

        return $this->renderFormulario([
                                        'id'                    => $id,
                                        'idProcesso'            => $idProcesso,
                                        'acao'                  => $action,
                                        'camada1'               => 'pages',
                                        'camada2'               => 'cadastros',
                                        'page'                  => 'formCargosExperiencia',
                                        'titulo'                => 'Associar Experiência ao Cargo: ' . esc($cargo->ds_nome_cargo),
                                        'cargo'                 => $cargo,
                                        'experiencias'          => $experiencias,
                                        'cargoExperiencia'      => $cargoExperiencia,
                                        'experienciasDoCargo'   => $experienciasDoCargo,
                                        'user'                  => session('nome'),
                                    ]);
    }

    private function renderFormulario(array $config){

        // criação de um config defaut
        $config = array_merge([
            'id'                   => null,
            
            'camada1'              => 'pages',
            'camada2'              => 'cadastros',
            'page'                 => 'formCargos',
            
        ],$config);

        $this->validarView($config['camada1'],$config['camada2'],$config['page']);
        $this->validarSessao();

        $dados = null;

        if ($config['acao'] === 'update' && $config['id']) {
            $dados = $this->cargosModel->find($config['id']);
        }

        // Dados padrão da view
        $viewData = [
            'camada1'               =>  $config['camada1'],
            'camada2'               =>  $config['camada2'],
            'pagina'                =>  $config['page'],
            'acao'                  =>  $config['acao'],
            "dados"                 =>  $dados,
            "titulo"			    =>	$config['titulo'],
            'user'				    =>	session('nome'),
        ];

        // Repassa quaisquer dados extras (ex: cargo, experiencias) para a view
        $padroes = ['id','acao','camada1','camada2','page','titulo'];
        foreach ($config as $chave => $valor) {
            if (!in_array($chave, $padroes, true)) {
                $viewData[$chave] = $valor;
            }
        }

        return view('Admin/layoutDash', $viewData);
    }

    /**
     * Retorna os dados de uma associação específica para preenchimento do formulário (AJAX).
     */
    public function buscarAssociacao($idAssociacao){
        $this->validarSessao();

        $associacao = $this->cargosExperienciasModel->find($idAssociacao);

        if (!$associacao) {
            return $this->response->setStatusCode(404)->setJSON(['erro' => 'Associação não encontrada']);
        }

        return $this->response->setJSON($associacao);
    }

    /**
     * Registra a associação de uma experiência ao cargo (create ou update).
     */
    public function registrarAssociacaoCargoExperiencia(){
        try {
            $acao = $this->request->getPost('acao') ?? 'create';
            $data = [
                'pk_id_cargos_experiencia' => $this->request->getPost('pk_id_cargos_experiencia'),
                'fk_id_processo_seletivo'   => $this->request->getPost('fk_id_processo') ?: null,
                'fk_id_secretaria'          => $this->request->getPost('fk_id_secretaria') ?: session('fk_id_secretaria'),
                'fk_id_cargo'               => $this->request->getPost('fk_id_cargo'),
                'fk_id_experiencia'         => $this->request->getPost('fk_id_experiencia'),
                'ds_pontuacao_minima'      => $this->request->getPost('ds_pontuacao_minima'),
                'ds_pontuacao_maxima'      => $this->request->getPost('ds_pontuacao_maxima'),
                'ds_tipo_campo'             => $this->request->getPost('ds_tipo_campo'),
            ];

            if (empty($data['fk_id_cargo'])) {
                throw new \Exception('O cargo deve ser informado.');
            }
            if (empty($data['fk_id_experiencia'])) {
                throw new \Exception('A experiência deve ser selecionada.');
            }
            if (empty($data['ds_pontuacao_minima'])) {
                throw new \Exception('A pontuação mínima deve ser informada.');
            }
            if (empty($data['ds_pontuacao_maxima'])) {
                throw new \Exception('A pontuação máxima deve ser informada.');
            }
            if (empty($data['ds_tipo_campo'])) {
                throw new \Exception('O tipo de campo deve ser informado.');
            }
            if ($data['ds_pontuacao_maxima'] < $data['ds_pontuacao_minima']) {
                throw new \Exception('A pontuação máxima deve ser maior ou igual à mínima.');
            }

            service('cargosExperienciasService')->salvar($data, $acao);

            $idProcesso = $this->request->getPost('fk_id_processo');
            if (!empty($idProcesso) && is_numeric($idProcesso)) {
                return redirect()
                    ->route('CargosExperiencias.formularioCargosExperiencia', [(int) $idProcesso, (int) $data['fk_id_cargo']])
                    ->with('mensagemSuccess', 'Experiência associada ao cargo com sucesso');
            }

            return redirect()
                ->route('CargosExperiencias.formularioCargosExperiencia.cargo', [(int) $data['fk_id_cargo']])
                ->with('mensagemSuccess', 'Experiência associada ao cargo com sucesso');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('errors', ['erro' => $e->getMessage()]);
        }
    }

    /**
     * Remove a associação de uma experiência ao cargo.
     */
    public function deletarAssociacaoCargoExperiencia(){
        try {
            $id = (int) $this->request->getPost('pk_id_cargos_experiencia');

            if ($id <= 0) {
                throw new \InvalidArgumentException('Associação inválida');
            }

            service('cargosExperienciasService')->deletar($id);

            return redirect()
                ->back()
                ->with('mensagemSuccess', 'Experiência retirada do cargo com sucesso');

        } catch (\Throwable $e) {
            return redirect()
                ->back()
                ->with('mensagemError', $e->getMessage());
        }
    }


     /* =====================================================
      * VALIDAÇÕES AUXILIARES
      * ===================================================== */

    private function validarSessao(): void{
        if (!checklogged()) {
            redirect()->route('home')->with('error', 'Sua sessão expirou')->send();
            exit;
        }
    }

    private function validarView(string $camada1, string $camada2, string $page): void{
        if (!is_file(APPPATH . "Views/Admin/{$camada1}/{$camada2}/{$page}_view.php")) {
            throw new PageNotFoundException("Página não encontrada: {$page}");
        }
    }

}