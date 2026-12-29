<?php

declare(strict_types=1);

namespace App\Controllers\Publica;

use App\Controllers\BaseController;
use App\Services\Base\SessaoService;
use App\Services\HomeService;
use App\Services\ProcessosSeletivos\ProcessosSeletivosService;
use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends BaseController
{
    protected HomeService $homeService;
    protected SessaoService $sessaoService;
    protected ProcessosSeletivosService $processosSeletivosService;

    public function __construct()
    {
        $this->homeService = service('homeService');
        $this->sessaoService = service('sessao');
        $this->processosSeletivosService = service('processosSeletivosService');
    }

    public function index($camada1 = '', $camada2 = 'pages', $page = 'Capa')
    {
        if (!is_file(APPPATH . 'Views/Publica/' . $camada1 . '/' . $camada2 . '/' . $page . '_view.php')) {
            throw new PageNotFoundException("página não encontrada: " . $page);
        }

        $dadosHome = $this->homeService->obterDadosHome();
        $processosSeletivos = $this->processosSeletivosService->listarAbertosParaHome();

        $parametros = [
            'camada1'            => $camada1,
            'camada2'            => $camada2,
            'params'             => $dadosHome['dataSession'],
            'processosSeletivos' => $processosSeletivos,
            'pagina'             => $page,
            'edital'             => $dadosHome['edital'],
            'status'             => $dadosHome['status'],
            "labelCaption"       => $dadosHome['labelCaption'],
            'dataAtual'          => date('d/m/Y'),
        ];

        return view($dadosHome['layout'], $parametros);
    }

    public function acessarGovBr()
    {
        if (!$this->sessaoService->estaLogado()) {
            // Mock de login para desenvolvimento local (não acessa o gov.br real)
            if (env('GOVBR_MOCK_LOGIN')) {
                return $this->entrarMock();
            }

            $urlToGov = "https://app.prefeituradivinopolis.com.br/app/7ddde5c6897f39b7b139238d0dd94d7f?destino=Home";

            // Marca a intenção do login simples: após aceito e validado,
            // o candidato deve ser direcionado à página inicial (Home)
            session()->set('govbr_destino', 'Home');

            return redirect()->to($urlToGov);
        }

        return redirect()->to('Home');
    }

    private function entrarMock()
    {
        $this->sessaoService->definirUsuario([
            'su'    => 'mock-su-' . bin2hex(random_bytes(4)),
            'id'    => null,
            'email' => 'candidato.mock@exemplo.gov.br',
            'nome'  => 'Candidato Mock (Login Local)',
            'cpf'   => '111.444.777-35',
        ]);
        log_message('info', 'Login MOCK Gov.BR (sem acesso ao sso.real)');

        return redirect()->to('Home');
    }
}
