<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\DTOs\Admin\CargosDTO;
use App\Enums\Admin\ServicosUsuariosEnum;
use App\Services\Admin\Cargos\CargoGridService;
use App\Services\Admin\Cargos\CargoService;
use CodeIgniter\Exceptions\PageNotFoundException;

class Cargos extends BaseController
{
    protected CargoService $cargoService;
    protected CargoGridService $cargoGridService;

    public function __construct()
    {
        $this->cargoService     = service('cargoService');
        $this->cargoGridService   = service('cargoGridService');
    }

    /* =============================================================
     * LISTAGEM
     ============================================================= */
    public function index($camada1 = '', $camada2 = 'pages', $page = 'Cargos')
    {
        $this->validarSessao();
        $this->validarView($camada1, $camada2, $page);

        $secretariaId = (int) session('fk_id_secretaria');

        if ($secretariaId <= 0) {
            return redirect()
                ->route('home')
                ->with('error', 'Sua sessão não contém a secretaria vinculada. Faça login novamente.');
        }

        $grid = $this->cargoGridService->cargos($secretariaId);

        if (! is_array($grid) || ! isset($grid['data'], $grid['columns'])) {
            throw new \RuntimeException('Grid retornado em formato inválido');
        }

        return view('Admin/layoutDash', [
            'camada1'       => $camada1,
            'camada2'       => $camada2,
            'pagina'        => $page,
            'tipo'          => 'cargos',
            'titulo'        => 'Gerenciar Cargos',
            'cargos'        => $grid['data'],
            'titulosTabela' => $grid['columns'],
            'user'          => session('nome'),
        ]);
    }

    /* =============================================================
     * FORMULÁRIOS
     ============================================================= */
    public function formularioCadastro($camada1 = 'pages', $camada2 = 'cadastros', $page = 'formCargos')
    {
        $this->validarSessao();

        if (! pode_executar(ServicosUsuariosEnum::CARGOS_CRIAR)) {
            return redirect()->route('Cargos')
                ->with('mensagemError', 'Você não tem permissão para cadastrar cargos.');
        }

        $this->validarView($camada1, $camada2, $page);

        return view('Admin/layoutDash', [
            'camada1' => $camada1,
            'camada2' => $camada2,
            'pagina'  => $page,
            'acao'    => 'create',
            'dados'   => null,
            'user'    => session('nome'),
        ]);
    }

    public function formularioAlteracao($id, $camada1 = 'pages', $camada2 = 'alteracoes', $page = 'formCargos')
    {
        $this->validarSessao();

        if (! pode_executar(ServicosUsuariosEnum::CARGOS_ALTERAR)) {
            return redirect()->route('Cargos')
                ->with('mensagemError', 'Você não tem permissão para alterar cargos.');
        }

        $this->validarView($camada1, $camada2, $page);

        $dados = $this->cargoService->buscarPorId((int) $id);

        if (! $dados) {
            return redirect()
                ->route('Cargos')
                ->with('mensagemError', 'Cargo não encontrado');
        }

        return view('Admin/layoutDash', [
            'camada1' => $camada1,
            'camada2' => $camada2,
            'pagina'  => $page,
            'acao'    => 'update',
            'dados'   => $dados,
            'user'    => session('nome'),
        ]);
    }

    /* =============================================================
     * AÇÕES CRUD
     ============================================================= */
    public function registrar()
    {
        try {
            $fkIdSecretaria = session('fk_id_secretaria');

            if (empty($fkIdSecretaria)) {
                throw new \Exception('Sua sessão não contém a secretaria vinculada. Faça logout e login novamente.');
            }

            $acao = $this->request->getPost('action') ?? 'create';

            $permissao = $acao === 'update'
                ? ServicosUsuariosEnum::CARGOS_ALTERAR
                : ServicosUsuariosEnum::CARGOS_CRIAR;

            if (! pode_executar($permissao)) {
                throw new \Exception('Você não tem permissão para ' . ($acao === 'update' ? 'alterar' : 'cadastrar') . ' cargos.');
            }

            $rules = [
                'ds_nome_cargo'         => 'required|max_length[255]',
                'nm_carga_horaria'      => 'required|integer',
                'nm_tipo_carga_horaria' => 'required|integer|in_list[1,2]',
                'ds_nivel'              => 'required|max_length[100]',
            ];

            $messages = [
                'ds_nome_cargo' => [
                    'required'   => 'O nome do cargo deve ser informado.',
                    'max_length' => 'O nome do cargo deve ter no máximo 255 caracteres.',
                ],
                'nm_carga_horaria' => [
                    'required' => 'A carga horária deve ser informada.',
                    'integer'  => 'A carga horária deve ser um número inteiro.',
                ],
                'nm_tipo_carga_horaria' => [
                    'required' => 'O tipo de carga horária deve ser informado.',
                    'integer'  => 'O tipo de carga horária deve ser um número inteiro.',
                    'in_list'  => 'O tipo de carga horária deve ser SEMANAIS ou MENSAIS.',
                ],
                'ds_nivel' => [
                    'required'   => 'O nível de escolaridade deve ser informado.',
                    'max_length' => 'O nível de escolaridade deve ter no máximo 100 caracteres.',
                ],
            ];

            if (! $this->validate($rules, $messages)) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('errors', $this->validator->getErrors());
            }

            $dados = $this->request->getPost();
            $dados['fk_id_secretaria'] = (int) $fkIdSecretaria;

            $dto = CargosDTO::fromArray($dados);

            if ($acao === 'update') {
                $id = (int) $this->request->getPost('pk_id_cargo');
                $this->cargoService->atualizar($id, $dto);
            } else {
                $this->cargoService->salvar($dto);
            }

            return redirect()
                ->route('Cargos')
                ->with('mensagemSuccess', 'Registro salvo com sucesso');

        } catch (\Throwable $e) {
            log_message('error', '[Cargos::registrar] ERRO: ' . $e->getMessage());

            return redirect()
                ->back()
                ->withInput()
                ->with('errors', ['erro' => $e->getMessage()]);
        }
    }

    public function deletar()
    {
        try {
            if (! pode_executar(ServicosUsuariosEnum::CARGOS_EXCLUIR)) {
                throw new \Exception('Você não tem permissão para excluir cargos.');
            }

            $id = (int) $this->request->getPost('chavePrimaria');

            if ($id <= 0) {
                throw new \InvalidArgumentException('Cargo inválido');
            }

            $this->cargoService->deletar($id);

            return redirect()
                ->route('Cargos')
                ->with('mensagemSuccess', 'Registro excluído com sucesso');

        } catch (\Throwable $e) {
            return redirect()
                ->route('Cargos')
                ->with('mensagemError', $e->getMessage());
        }
    }

    /* =====================================================
     * VALIDAÇÕES AUXILIARES
     * ===================================================== */
    private function validarSessao(): void{
        if (! checklogged()) {
            redirect()->route('home')->with('error', 'Sua sessão expirou')->send();
            exit;
        }
    }

    private function validarView(string $camada1, string $camada2, string $page): void{
        if (! is_file(APPPATH . "Views/Admin/{$camada1}/{$camada2}/{$page}_view.php")) {
            throw new PageNotFoundException("Página não encontrada: {$page}");
        }
    }
}
