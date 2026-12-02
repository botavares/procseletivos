<?php

declare(strict_types=1);

namespace App\Controllers\Publica;

use App\Controllers\BaseController;
use App\Services\PerguntaFrequenteService;
use App\Modules\Breadcrumbs\Breadcrumbs;
use CodeIgniter\Exceptions\PageNotFoundException;

class PerguntasFrequentes extends BaseController
{
    protected PerguntaFrequenteService $perguntaFrequenteService;
    protected array $breadcrumbs;

    public function __construct()
    {
        $breadcrumb = new Breadcrumbs();
        $this->breadcrumbs = [
            'breads' => $breadcrumb->buildAuto(),
        ];
        $this->perguntaFrequenteService = service('perguntaFrequenteService');
    }

    public function index($camada1 = '', $camada2 = 'pages')
    {
        $page = 'PerguntasFrequentes';

        if (!is_file(APPPATH . 'Views/Publica/' . $camada1 . '/' . $camada2 . '/' . $page . '_view.php')) {
            throw new PageNotFoundException("página não encontrada: " . $page);
        }

        $layout = checklogged() ? 'Publica/layoutLogado' : 'Publica/layoutSimples';

        $perguntas = $this->perguntaFrequenteService->listarTodas();
        $tipos     = $this->perguntaFrequenteService->listarTipos();

        $parametros = [
            'camada1'  => $camada1,
            'camada2'  => $camada2,
            'pagina'   => $page,
            'dados'    => $perguntas,
            'tipos'    => $tipos,
            'tipoAtual'=> 'todos',
            'titulo'   => ucfirst('Perguntas Frequentes'),
        ];

        return view($layout, array_merge($parametros, $this->breadcrumbs));
    }
}
