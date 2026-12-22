<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers\Publica');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// Home
$routes->get('/', 'Home::index');
$routes->get('/home', 'Home::index');
$routes->get('/Home', 'Home::index');

// Gov.BR
$routes->get('/loginGovBr', 'Cadastros::loginGovBr');
$routes->get('/Home/acessarGovBr', 'Home::acessarGovBr');

// Gov.BR
$routes->get('/loginGovBr', 'Cadastros::loginGovBr');
$routes->get('/Home/acessarGovBr', 'Home::acessarGovBr');

// Cadastros
$routes->get('/Cadastros', 'Cadastros::index');
$routes->get('/Cadastros/dadosCandidato', 'Cadastros::dadosCandidato', ['as' => 'dadosCandidato']);
$routes->get('/Cadastros/dadosClassificatorios/(:num)/(:num)/(:num)', 'Cadastros::dadosClassificatorios/$1/$2/$3', ['as' => 'dadosClassificatorios']);
$routes->get('/Cadastros/sucessoClassificatorio/(:num)/(:num)/(:num)', 'Cadastros::sucessoClassificatorio/$1/$2/$3', ['as' => 'sucessoClassificatorio']);
$routes->get('/Cadastros/gerarComprovante/(:num)/(:num)/(:num)', 'Cadastros::gerarComprovante/$1/$2/$3', ['as' => 'gerarComprovante']);
$routes->get('/Cadastros/visualizarComprovante/(:num)/(:num)/(:num)', 'Cadastros::visualizarComprovante/$1/$2/$3', ['as' => 'visualizarComprovante']);
$routes->get('/Cadastros/detalhesRecurso/(:any)', 'Cadastros::detalhesRecurso/$1', ['as' => 'detalhesRecurso']);
$routes->get('/Cadastros/logOut', 'Cadastros::logOut', ['as' => 'logOut']);

$routes->post('/Cadastros/registrarDadosPessoais', 'Cadastros::registrarDadosPessoais');
$routes->post('/Cadastros/registrarDadosClassificatorios', 'Cadastros::registrarDadosClassificatorios');

// Editais
$routes->get('/Editais', 'Editais::index', ['as' => 'editaisPublico']);
$routes->get('/Editais/filtrar', 'Editais::filtrar', ['as' => 'editaisFiltrar']);
$routes->get('/ProcessosSeletivos', 'ProcessosSeletivos::index');
$routes->get('/ProcessosSeletivos/detalhes/(:num)', 'ProcessosSeletivos::detalhes/$1', ['as' => 'detalhesEdital']);
$routes->get('/ProcessosSeletivos/obterEdital/(:any)/(:any)', 'ProcessosSeletivos::obterEdital/$1/$2', ['as' => 'obterEdital']);
$routes->get('/ProcessosSeletivos/autenticarEdital/(:any)', 'ProcessosSeletivos::autenticarEdital/$1');

// Perguntas Frequentes
$routes->get('/PerguntasFrequentes', 'PerguntasFrequentes::index');

// Transparência
$routes->get('/transparencia', 'Transparencia::index');
$routes->get('/transparencia/carregarTabela', 'Transparencia::carregarTabela');
$routes->get('/transparencia/carregarCargosPorProcesso', 'Transparencia::carregarCargosPorProcesso');

// API
$routes->get('api/cep', 'Api\CepController::buscar');



/*
 * --------------------------------------------------------------------
 * Admin Routes (migrado de adm/app/Config/Routes.php)
 * --------------------------------------------------------------------
 */
$routes->group('adm', ['namespace' => 'App\Controllers\Admin', 'filter' => 'adminauth'], function($routes) {
    $routes->get('', 'Home::index', ['as' => 'home']);
    $routes->get('/', 'Home::index');
    $routes->get('tempcheck', 'TempCheck::index', ['filter'=>'adminauth:administrador']);
    $routes->get('login', 'Login::index', ['as'=>'login']);
    $routes->post('login', 'Login::acesso', ['as'=>'login.acesso']);
    $routes->get('Login/formAlterarSenha', 'Login::formAlterarSenha', ['as'=>'Login.formAlterarSenha']);
    $routes->post('Login/alterarSenha', 'Login::alterarSenha', ['as'=>'Login.alterarSenha']);
    $routes->get('Login/logOut', 'Login::logOut', ['as'=>'Login.logOut']);
    $routes->get('Dashboard', 'Dashboard::index', ['as'=>'Dashboard']);
    $routes->get('seguranca/csrf', 'Seguranca::getCsrf');
    $routes->get('Classificacoes/(:num)/(:num)', 'Classificacoes::index/$1/$2', ['as'=>'Classificacoes', 'filter'=>'adminauth:classificacao']);
    $routes->get('Classificacoes/gerarClassificacao/(:num)/(:num)/(:num)', 'Classificacoes::gerarClassificacao/$1/$2/$3', ['as'=>'Classificacoes.gerarClassificacao', 'filter'=>'adminauth:classificacao']);
    $routes->get('Classificacoes/reprocessar/(:num)/(:num)', 'Classificacoes::reprocessar/$1/$2', ['as'=>'Classificacoes.reprocessar', 'filter'=>'adminauth:administrador']);
    $routes->get('Classificacoes/gerarPdf/(:num)/(:num)', 'Classificacoes::gerarPdf/$1/$2', ['as'=>'Classificacoes.gerarPdf', 'filter'=>'adminauth:classificacao']);
    $routes->get('Classificacoes/exportarXlsx/(:num)/(:num)', 'Classificacoes::exportarXlsx/$1/$2', ['as'=>'Classificacoes.exportarXlsx', 'filter'=>'adminauth:classificacao']);
    $routes->post('Classificacoes/exportarTabela/(:num)/(:num)', 'Classificacoes::exportarTabela/$1/$2', ['as'=>'Classificacoes.exportarTabela', 'filter'=>'adminauth:classificacao']);
    // Rotas AJAX de leitura para popular selects: acessíveis a qualquer usuário logado.
    $routes->get('Editais/editaisAtivos', 'Editais::editaisAtivos');
    $routes->get('Editais/editaisTodos', 'Editais::editaisTodos');
    $routes->get('ProcessosSeletivos/processosTodos', 'ProcessosSeletivos::processosTodos');
    $routes->post('ProcessosSeletivos/getCargosByProcesso', 'ProcessosSeletivos::getCargosByProcesso');
    $routes->post('Classificacoes/salvarEscolha', 'Classificacoes::salvarEscolha', ['filter'=>'adminauth:classificacao']);
    $routes->post('Classificacoes/disparar', 'Classificacoes::disparar', ['as' => 'Classificacoes.disparar', 'filter'=>'adminauth:administrador']);
    $routes->get('Recursos/(:num)/(:num)/(:num)', 'Recursos::index/$1/$2/$3', ['as'=>'Recursos', 'filter'=>'adminauth:candidatos']);
    $routes->post('Recursos/cargosCandidato/', 'Recursos::cargosCandidato', ['as'=>'Recursos.cargosCandidato', 'filter'=>'adminauth:candidatos']);
    $routes->post('Recursos/registrar', 'Recursos::registrar', ['as'=>'Recursos.registrar', 'filter'=>'adminauth:candidatos']);
    $routes->get('Recursos/historico', 'Recursos::historico', ['as'=>'Recursos.historico', 'filter'=>'adminauth:candidatos']);
    $routes->post('Recursos/historico', 'Recursos::historico', ['as'=>'Recursos.historico.post', 'filter'=>'adminauth:candidatos']);
    $routes->get('Recursos/detalhes/(:num)', 'Recursos::detalhes/$1', ['as'=>'Recursos.detalhes', 'filter'=>'adminauth:candidatos']);
    $routes->get('Recursos/listar/(:num)/(:num)', 'Recursos::listar/$1/$2', ['as'=>'Recursos.listar', 'filter'=>'adminauth:candidatos']);
    $routes->post('Recursos/salvarEscolha', 'Recursos::salvarEscolha', ['filter'=>'adminauth:candidatos']);
    $routes->get('Cargos', 'Cargos::index', ['as'=>'Cargos', 'filter'=>'adminauth:cargos']);
    $routes->get('Cargos/formularioCadastro', 'Cargos::formularioCadastro', ['as'=>'Cargos.formularioCadastro', 'filter'=>'adminauth:cargos']);
    $routes->post('Cargos/registrar', 'Cargos::registrar', ['filter'=>'adminauth:cargos']);
    $routes->get('Cargos/formularioAlteracao/(:num)', 'Cargos::formularioAlteracao/$1', ['as'=>'Cargos.formularioAlteracao', 'filter'=>'adminauth:cargos']);
    $routes->post('Cargos/deletar', 'Cargos::deletar', ['filter'=>'adminauth:cargos']);
    $routes->get('Experiencias', 'Experiencias::index', ['as'=>'Experiencias', 'filter'=>'adminauth:experiencias']);
    $routes->get('Experiencias/formularioCadastro', 'Experiencias::formularioCadastro', ['as'=>'Experiencias.formularioCadastro', 'filter'=>'adminauth:experiencias']);
    $routes->post('Experiencias/registrar', 'Experiencias::registrar', ['filter'=>'adminauth:experiencias']);
    $routes->get('Experiencias/formularioAlteracao/(:num)', 'Experiencias::formularioAlteracao/$1', ['as'=>'Experiencias.formularioAlteracao', 'filter'=>'adminauth:experiencias']);
    $routes->post('Experiencias/deletar', 'Experiencias::deletar', ['filter'=>'adminauth:experiencias']);
    $routes->get('Escolaridades', 'Escolaridades::index', ['as'=>'Escolaridades', 'filter'=>'adminauth:escolaridades']);
    $routes->get('Escolaridades/formularioCadastro', 'Escolaridades::formularioCadastro', ['as'=>'Escolaridades.formularioCadastro', 'filter'=>'adminauth:escolaridades']);
    $routes->post('Escolaridades/registrar', 'Escolaridades::registrar', ['filter'=>'adminauth:escolaridades']);
    $routes->get('Escolaridades/formularioAlteracao/(:num)', 'Escolaridades::formularioAlteracao/$1', ['as'=>'Escolaridades.formularioAlteracao', 'filter'=>'adminauth:escolaridades']);
    $routes->post('Escolaridades/deletar', 'Escolaridades::deletar', ['filter'=>'adminauth:escolaridades']);
    $routes->get('Aperfeicoamentos', 'Aperfeicoamentos::index', ['as'=>'Aperfeicoamentos', 'filter'=>'adminauth:cursos']);
    $routes->get('Aperfeicoamentos/formularioCadastro', 'Aperfeicoamentos::formularioCadastro', ['as'=>'Aperfeicoamentos.formularioCadastro', 'filter'=>'adminauth:cursos']);
    $routes->post('Aperfeicoamentos/registrar', 'Aperfeicoamentos::registrar', ['filter'=>'adminauth:cursos']);
    $routes->get('Aperfeicoamentos/formularioAlteracao/(:num)', 'Aperfeicoamentos::formularioAlteracao/$1', ['as'=>'Aperfeicoamentos.formularioAlteracao', 'filter'=>'adminauth:cursos']);
    $routes->post('Aperfeicoamentos/deletar', 'Aperfeicoamentos::deletar', ['filter'=>'adminauth:cursos']);
    $routes->get('CriteriosAdicionais', 'CriteriosAdicionais::index', ['as'=>'CriteriosAdicionais', 'filter'=>'adminauth:criterios']);
    $routes->get('CriteriosAdicionais/formularioCadastro', 'CriteriosAdicionais::formularioCadastro', ['as'=>'CriteriosAdicionais.formularioCadastro', 'filter'=>'adminauth:criterios']);
    $routes->post('CriteriosAdicionais/registrar', 'CriteriosAdicionais::registrar', ['filter'=>'adminauth:criterios']);
    $routes->get('CriteriosAdicionais/formularioAlteracao/(:num)', 'CriteriosAdicionais::formularioAlteracao/$1', ['as'=>'CriteriosAdicionais.formularioAlteracao', 'filter'=>'adminauth:criterios']);
    $routes->post('CriteriosAdicionais/deletar', 'CriteriosAdicionais::deletar', ['filter'=>'adminauth:criterios']);
    $routes->get('CargosExperiencias/formularioCargosExperiencia/(:num)/(:num)', 'CargosExperiencias::formularioCargosExperiencia/$1/$2', ['as'=>'CargosExperiencias.formularioCargosExperiencia', 'filter'=>'adminauth:administrador']);
    $routes->get('CargosExperiencias/formularioCargosExperiencia/(:num)', 'CargosExperiencias::formularioCargosExperiencia/$1', ['as'=>'CargosExperiencias.formularioCargosExperiencia.cargo', 'filter'=>'adminauth:administrador']);
    $routes->post('CargosExperiencias/registrarAssociacaoCargoExperiencia', 'CargosExperiencias::registrarAssociacaoCargoExperiencia', ['filter'=>'adminauth:administrador']);
    $routes->post('CargosExperiencias/deletarAssociacaoCargoExperiencia', 'CargosExperiencias::deletarAssociacaoCargoExperiencia', ['filter'=>'adminauth:administrador']);
    $routes->get('CargosExperiencias/buscarAssociacao/(:num)', 'CargosExperiencias::buscarAssociacao/$1', ['filter'=>'adminauth:administrador']);
    $routes->get('CargosEscolaridades/formularioCargosEscolaridade/(:num)/(:num)', 'CargosEscolaridades::formularioCargosEscolaridade/$1/$2', ['as'=>'CargosEscolaridades.formularioCargosEscolaridade', 'filter'=>'adminauth:administrador']);
    $routes->get('CargosEscolaridades/formularioCargosEscolaridade/(:num)', 'CargosEscolaridades::formularioCargosEscolaridade/$1', ['as'=>'CargosEscolaridades.formularioCargosEscolaridade.cargo', 'filter'=>'adminauth:administrador']);
    $routes->post('CargosEscolaridades/registrarAssociacaoCargoEscolaridade', 'CargosEscolaridades::registrarAssociacaoCargoEscolaridade', ['filter'=>'adminauth:administrador']);
    $routes->post('CargosEscolaridades/deletarAssociacaoCargoEscolaridade', 'CargosEscolaridades::deletarAssociacaoCargoEscolaridade', ['filter'=>'adminauth:administrador']);
    $routes->get('CargosEscolaridades/buscarAssociacao/(:num)', 'CargosEscolaridades::buscarAssociacao/$1', ['filter'=>'adminauth:administrador']);
    $routes->get('CargosCursos/formularioCargosCurso/(:num)/(:num)', 'CargosCursos::formularioCargosCurso/$1/$2', ['as'=>'CargosCursos.formularioCargosCurso', 'filter'=>'adminauth:administrador']);
    $routes->get('CargosCursos/formularioCargosCurso/(:num)', 'CargosCursos::formularioCargosCurso/$1', ['as'=>'CargosCursos.formularioCargosCurso.cargo', 'filter'=>'adminauth:administrador']);
    $routes->post('CargosCursos/registrarAssociacaoCargoCursos', 'CargosCursos::registrarAssociacaoCargoCursos', ['filter'=>'adminauth:administrador']);
    $routes->post('CargosCursos/deletarAssociacaoCargoCursos', 'CargosCursos::deletarAssociacaoCargoCursos', ['filter'=>'adminauth:administrador']);
    $routes->get('CargosCursos/buscarAssociacao/(:num)', 'CargosCursos::buscarAssociacao/$1', ['filter'=>'adminauth:administrador']);
    $routes->get('CargosCriterios/formularioCargosCriterio/(:num)/(:num)', 'CargosCriterios::formularioCargosCriterio/$1/$2', ['as'=>'CargosCriterios.formularioCargosCriterio', 'filter'=>'adminauth:administrador']);
    $routes->get('CargosCriterios/formularioCargosCriterio/(:num)', 'CargosCriterios::formularioCargosCriterio/$1', ['as'=>'CargosCriterios.formularioCargosCriterio.cargo', 'filter'=>'adminauth:administrador']);

    /* =============================================================
     * PROCESSOS CLASSIFICATÓRIOS
     * Tela central de acesso aos dados classificatórios de um cargo vinculado a um processo seletivo.
     ============================================================= */
    $routes->get('ProcessosCargos/classificatorios/(:num)/(:num)', 'ProcessosCargos::classificatorios/$1/$2', ['as' => 'ProcessosCargos.classificatorios', 'filter'=>'adminauth:administrador']);
    $routes->post('CargosCriterios/registrarAssociacaoCargoCriterio', 'CargosCriterios::registrarAssociacaoCargoCriterio', ['filter'=>'adminauth:administrador']);
    $routes->post('CargosCriterios/deletarAssociacaoCargoCriterio', 'CargosCriterios::deletarAssociacaoCargoCriterio', ['filter'=>'adminauth:administrador']);
    $routes->get('CargosCriterios/buscarAssociacao/(:num)', 'CargosCriterios::buscarAssociacao/$1', ['filter'=>'adminauth:administrador']);
    $routes->get('Instituicoes', 'Instituicoes::index', ['filter'=>'adminauth:administrador']);
    $routes->get('Instituicoes/formularioCadastro', 'Instituicoes::formularioCadastro', ['as'=>'Instituicoes.formularioCadastro', 'filter'=>'adminauth:administrador']);
    $routes->post('Instituicoes/registrar', 'Instituicoes::registrar', ['filter'=>'adminauth:administrador']);
    $routes->get('Instituicoes/formularioAlteracao/(:num)', 'Instituicoes::formularioAlteracao/$1', ['as'=>'Instituicoes.formularioAlteracao', 'filter'=>'adminauth:administrador']);
    $routes->post('Instituicoes/deletar', 'Instituicoes::deletar', ['filter'=>'adminauth:administrador']);
    $routes->get('Editais', 'Editais::index', ['as'=>'Editais', 'filter'=>'adminauth:processos']);
    $routes->get('Editais/encerrados', 'Editais::encerrados', ['filter'=>'adminauth:processos']);
    $routes->get('Editais/formularioCadastro', 'Editais::formularioCadastro', ['as'=>'Editais.formularioCadastro', 'filter'=>'adminauth:processos']);
    $routes->post('Editais/registrar', 'Editais::registrar', ['filter'=>'adminauth:processos']);
    $routes->get('Editais/formularioAlteracao/(:num)', 'Editais::formularioAlteracao/$1', ['as'=>'Editais.formularioAlteracao', 'filter'=>'adminauth:processos']);
    $routes->post('Editais/deletar', 'Editais::deletar', ['filter'=>'adminauth:processos']);
    $routes->post('Editais/getCargosByEdital', 'Editais::getCargosByEdital', ['filter'=>'adminauth:processos']);
    $routes->get('Editais/obterEdital/(:any)', 'Editais::obterEdital/$1', ['as'=>'Editais.obterEdital', 'filter'=>'adminauth:processos']);
    $routes->post('Candidatos/salvarEscolha', 'Candidatos::salvarEscolha', ['filter'=>'adminauth:candidatos']);
    //$routes->get('Candidatos/formularioConvocar/(:num)', 'Candidatos::formularioConvocar/$1', ['as'=>'Candidatos.formularioConvocar']);
    $routes->get('Candidatos/(:num)/(:num)', 'Candidatos::index/$1/$2', ['as'=>'Candidatos', 'filter'=>'adminauth:candidatos']);
    $routes->get('Candidatos/exportarXlsx/(:num)/(:num)', 'Candidatos::exportarXlsx/$1/$2', ['as'=>'Candidatos.exportarXlsx', 'filter'=>'adminauth:candidatos']);
    $routes->get('Candidatos/formularioCadastro', 'Candidatos::formularioCadastro', ['as'=>'Candidatos.formularioCadastro', 'filter'=>'adminauth:candidatos']);
    $routes->post('Candidatos/registrar', 'Candidatos::registrar', ['filter'=>'adminauth:candidatos']);
    $routes->get('Candidatos/exibirDados/(:num)/(:num)/(:num)', 'Candidatos::exibirDados/$1/$2/$3', ['as'=>'Candidatos.exibirDados', 'filter'=>'adminauth:candidatos']);
    $routes->get('Candidatos/atualizarInteresse/(:num)/(:num)/(:num)', 'Candidatos::atualizarInteresse/$1/$2/$3', ['as'=>'Candidatos.atualizarInteresse', 'filter'=>'adminauth:candidatos']);
    $routes->get('Candidatos/formularioAlteracao/(:num)', 'Candidatos::formularioAlteracao/$1', ['as'=>'Candidatos.formularioAlteracao', 'filter'=>'adminauth:candidatos']);
    $routes->post('Candidatos/deletar', 'Candidatos::deletar', ['filter'=>'adminauth:candidatos']);
    $routes->post('Candidatos/getCandidatosByCargoAndProcesso', 'Candidatos::getCandidatosByCargoAndProcesso', ['filter'=>'adminauth:candidatos']);
    $routes->get('Candidatos/formSituacaoCandidato/(:num)/(:num)/(:num)', 'Candidatos::formSituacaoCandidato/$1/$2/$3', ['as'=>'Candidatos.formSituacaoCandidato', 'filter'=>'adminauth:candidatos']);
    $routes->post('Candidatos/registrarSituacao', 'Candidatos::registrarSituacao', ['as'=>'Candidatos.registrarSituacao', 'filter'=>'adminauth:candidatos']);
    $routes->get('Convocados/(:num)/(:num)', 'Convocados::index/$1/$2', ['as'=>'Convocados', 'filter'=>'adminauth:convocacao']);
    $routes->post('Convocados/convocarCandidato', 'Convocados::convocarCandidato', ['as'=>'Convocados.convocarCandidato', 'filter'=>'adminauth:convocacao']);
    $routes->post('Convocados/salvarEscolha', 'Convocados::salvarEscolha', ['as'=>'Convocados.salvarEscolha', 'filter'=>'adminauth:convocacao']);
    // Rota AJAX de leitura para popular select de convocações: acessível a qualquer usuário logado.
    $routes->post('Convocados/getConvocacoesByProcesso', 'Convocados::getConvocacoesByProcesso', ['as'=>'Convocados.getConvocacoesByProcesso']);
    $routes->get('Vagas', 'Vagas::index', ['as'=>'Vagas', 'filter'=>'adminauth:processos']);
    $routes->get('Vagas/formularioCadastro', 'Vagas::formularioCadastro', ['as'=>'Vagas.formularioCadastro', 'filter'=>'adminauth:processos']);
    $routes->post('Vagas/registrar', 'Vagas::registrar', ['filter'=>'adminauth:processos']);
    $routes->get('Vagas/formularioAlteracao/(:num)', 'Vagas::formularioAlteracao/$1', ['as'=>'Vagas.formularioAlteracao', 'filter'=>'adminauth:processos']);
    $routes->post('Vagas/deletar', 'Vagas::deletar', ['filter'=>'adminauth:processos']);
    $routes->post('Vagas/getSetoresByCargo', 'Vagas::getSetoresByCargo', ['filter'=>'adminauth:processos']);
    $routes->get('Contratos', 'Contratos::index', ['as'=>'Contratos', 'filter'=>'adminauth:contratos']);
    $routes->get('Contratos/convocados', 'Contratos::convocados', ['as'=>'Contratos.convocados', 'filter'=>'adminauth:contratos']);
    $routes->get('Contratos/formularioCadastro', 'Contratos::formularioCadastro', ['as'=>'Contratos.formularioCadastro', 'filter'=>'adminauth:contratos']);
    $routes->get('Contratos/formContratar/(:num)', 'Contratos::formContratar/$1', ['as'=>'Contratos.formContratar', 'filter'=>'adminauth:contratos']);
    $routes->post('Contratos/registrar', 'Contratos::registrar', ['filter'=>'adminauth:contratos']);
    $routes->post('Contratos/alterar', 'Contratos::alterar', ['filter'=>'adminauth:contratos']);
    $routes->get('Contratos/contratosExpirando', 'Contratos::contratosExpirando', ['as'=>'Contratos.contratosExpirando', 'filter'=>'adminauth:contratos']);
    $routes->post('Contratos/comunicar', 'Contratos::comunicar', ['as'=>'Contratos.comunicar', 'filter'=>'adminauth:contratos']);
    $routes->post('Contratos/alterarContrato', 'Contratos::alterarContrato', ['filter'=>'adminauth:contratos']);
    $routes->get('Contratos/formComunicar/(:num)/(:num)', 'Contratos::formComunicar/$1/$2', ['as'=>'Contratos.formComunicar', 'filter'=>'adminauth:contratos']);
    $routes->get('Contratos/imprimirContrato/(:num)', 'Contratos::imprimirContrato/$1', ['as'=>'Contratos.imprimirContrato', 'filter'=>'adminauth:contratos']);
    $routes->get('Contratos/imprimirAditivo/(:num)', 'Contratos::imprimirAditivo/$1', ['as'=>'Contratos.imprimirAditivo', 'filter'=>'adminauth:contratos']);
    $routes->get('Contratos/imprimirRescisao/(:num)', 'Contratos::imprimirRescisao/$1', ['as'=>'Contratos.imprimirRescisao', 'filter'=>'adminauth:contratos']);
    $routes->post('Contratos/contratar/', 'Contratos::contratar', ['as'=>'Contratos.contratar', 'filter'=>'adminauth:contratos']);
    $routes->get('Contratos/formAlterarContrato/(:num)', 'Contratos::formAlterarContrato/$1', ['as'=>'Contratos.formAlterarContrato', 'filter'=>'adminauth:contratos']);
    $routes->get('Contratos/verificarStatusCandidato/(:num)', 'Contratos::verificarStatusCandidato/$1', ['as'=>'Contratos.verificarStatusCandidato', 'filter'=>'adminauth:contratos']);
    $routes->get('Contratos/formAditivoRescindir/(:num)', 'Contratos::formAditivoRescindir/$1', ['as'=>'Contratos.formAditivoRescindir', 'filter'=>'adminauth:contratos']);
    $routes->post('Contratos/aditivarRescindir', 'Contratos::aditivarRescindir', ['filter'=>'adminauth:contratos']);
    $routes->get('Contratos/atualizarVencidos', 'Contratos::atualizarVencidos', ['as'=>'Contratos.atualizarVencidos', 'filter'=>'adminauth:contratos']);
    $routes->post('Contratos/deletar', 'Contratos::deletar', ['filter'=>'adminauth:contratos']);
    $routes->get('Ferias', 'Ferias::index', ['filter'=>'adminauth:contratos']);
    $routes->get('Ferias/formularioCadastro/(:num)', 'Ferias::formularioCadastro/$1', ['as'=>'Ferias.formularioCadastro', 'filter'=>'adminauth:contratos']);
    $routes->get('Ferias/formularioAlteracao/(:num)', 'Ferias::formularioAlteracao/$1', ['as'=>'Ferias.formularioAlteracao', 'filter'=>'adminauth:contratos']);
    $routes->post('Ferias/registrar', 'Ferias::registrar', ['filter'=>'adminauth:contratos']);
    $routes->post('Ferias/deletar', 'Ferias::deletar', ['filter'=>'adminauth:contratos']);
    $routes->get('Secretarias', 'Secretarias::index', ['as'=>'Secretarias', 'filter'=>'adminauth:administrador']);
    $routes->get('Secretarias/formularioCadastro', 'Secretarias::formularioCadastro', ['as'=>'Secretarias.formularioCadastro', 'filter'=>'adminauth:administrador']);
    $routes->post('Secretarias/registrar', 'Secretarias::registrar', ['filter'=>'adminauth:administrador']);
    $routes->post('Secretarias/deletar', 'Secretarias::deletar', ['filter'=>'adminauth:administrador']);
    $routes->get('Secretarias/formularioAlteracao/(:num)', 'Secretarias::formularioAlteracao/$1', ['as'=>'Secretarias.formularioAlteracao', 'filter'=>'adminauth:administrador']);
    $routes->get('Seguros', 'Seguros::index', ['filter'=>'adminauth:contratos']);
    $routes->get('Seguros/formularioCadastro', 'Seguros::formularioCadastro', ['as'=>'Seguros.formularioCadastro', 'filter'=>'adminauth:contratos']);
    $routes->post('Seguros/registrar', 'Seguros::registrar', ['filter'=>'adminauth:contratos']);
    $routes->get('Seguros/formularioAlteracao/(:num)', 'Seguros::formularioAlteracao/$1', ['as'=>'Seguros.formularioAlteracao', 'filter'=>'adminauth:contratos']);
    $routes->post('Seguros/deletar', 'Seguros::deletar', ['filter'=>'adminauth:contratos']);
    $routes->get('Setores', 'Setores::index', ['as'=>'Setores', 'filter'=>'adminauth:administrador']);
    $routes->get('Setores/formularioCadastro', 'Setores::formularioCadastro', ['as'=>'Setores.formularioCadastro', 'filter'=>'adminauth:administrador']);
    $routes->get('Setores/formularioAlteracao/(:num)', 'Setores::formularioAlteracao/$1', ['as'=>'Setores.formularioAlteracao', 'filter'=>'adminauth:administrador']);
    $routes->post('Setores/registrar', 'Setores::registrar', ['filter'=>'adminauth:administrador']);
    $routes->post('Setores/deletar', 'Setores::deletar', ['filter'=>'adminauth:administrador']);
    $routes->get('Relatorios', 'Relatorios::index', ['as'=>'Relatorios', 'filter'=>'adminauth:administrador']);
    $routes->get('Relatorios/formCandidatosPorCurso', 'Relatorios::formCandidatosPorCurso', ['as'=>'Relatorios.formCandidatosPorCurso', 'filter'=>'adminauth:administrador']);
    $routes->get('Relatorios/relatorioCandidatosPorCurso/(:num)', 'Relatorios::relatorioCandidatosPorCurso/$1', ['as'=>'Relatorios.relatorioCandidatosPorCurso', 'filter'=>'adminauth:administrador']);
    $routes->post('Relatorios/relatorioCandidatosPorCurso', 'Relatorios::relatorioCandidatosPorCurso', ['as'=>'Relatorios.relatorioCandidatosPorCurso.post', 'filter'=>'adminauth:administrador']);
    $routes->get('Relatorios/formCandidatosPorAbrangencia', 'Relatorios::formCandidatosPorAbrangencia', ['as'=>'Relatorios.formCandidatosPorAbrangencia', 'filter'=>'adminauth:administrador']);
    $routes->get('Relatorios/relatorioCandidatosPorAbrangencia/(:num)', 'Relatorios::relatorioCandidatosPorAbrangencia/$1', ['as'=>'Relatorios.relatorioCandidatosPorAbrangencia', 'filter'=>'adminauth:administrador']);
    $routes->post('Relatorios/relatorioCandidatosPorAbrangencia', 'Relatorios::relatorioCandidatosPorAbrangencia', ['as'=>'Relatorios.relatorioCandidatosPorAbrangencia.post', 'filter'=>'adminauth:administrador']);
    $routes->get('Respostas', 'Respostas::index', ['filter'=>'adminauth:candidatos']);
    $routes->post('Respostas/registrarResposta', 'Respostas::registrarResposta', ['filter'=>'adminauth:candidatos']);
    $routes->get('Respostas/gerarResposta/(:num)', 'Respostas::gerarResposta/$1', ['as'=>'Respostas.gerarResposta', 'filter'=>'adminauth:candidatos']);
    $routes->get('Respostas/alterarResposta/(:num)', 'Respostas::alterarResposta/$1', ['as'=>'alterarResposta', 'filter'=>'adminauth:candidatos']);
    $routes->get('Respostas/gerarRespostaContestacao/(:num)', 'Respostas::gerarRespostaContestacao/$1', ['as'=>'Respostas.gerarRespostaContestacao', 'filter'=>'adminauth:candidatos']);
    $routes->get('Respostas/marcarRespondido/(:num)', 'Respostas::marcarRespondido/$1', ['as'=>'Respostas.marcarRespondido', 'filter'=>'adminauth:candidatos']);
    $routes->get('Perguntas', 'Perguntas::index', ['filter'=>'adminauth:candidatos']);
    $routes->post('Perguntas/registrar', 'Perguntas::registrar', ['filter'=>'adminauth:candidatos']);
    $routes->get('Perguntas/formularioCadastro', 'Perguntas::formularioCadastro', ['as'=>'Perguntas.formularioCadastro', 'filter'=>'adminauth:candidatos']);
    $routes->get('Perguntas/formularioAlteracao/(:num)', 'Perguntas::formularioAlteracao/$1', ['as'=>'Perguntas.formularioAlteracao', 'filter'=>'adminauth:candidatos']);
    $routes->get('Perguntas/getPerguntas/', 'Perguntas::getPerguntas/', ['as'=>'Perguntas.getPerguntas', 'filter'=>'adminauth:candidatos']);
    $routes->post('Perguntas/deletar', 'Perguntas::deletar', ['filter'=>'adminauth:candidatos']);
    $routes->get('Migrador/migrar', 'Migrador::migrar', ['filter'=>'adminauth:superadmin']);
    $routes->get('Migrador/adequarContratos', 'Migrador::adequarContratos', ['filter'=>'adminauth:superadmin']);

    /* ============================================================
     * Controle de Acesso - Usuários e Serviços
     * ============================================================ */
    $routes->get('UsuariosServicos', 'UsuariosServicos::index', ['as' => 'UsuariosServicos', 'filter'=>'adminauth:superadmin']);
    $routes->get('UsuariosServicos/formularioCadastro', 'UsuariosServicos::formularioCadastro', ['as' => 'UsuariosServicos.formularioCadastro', 'filter'=>'adminauth:superadmin']);
    $routes->get('UsuariosServicos/formularioAlteracao/(:num)', 'UsuariosServicos::formularioAlteracao/$1', ['as' => 'UsuariosServicos.formularioAlteracao', 'filter'=>'adminauth:superadmin']);
    $routes->post('UsuariosServicos/registrar', 'UsuariosServicos::registrar', ['as' => 'UsuariosServicos.registrar', 'filter'=>'adminauth:superadmin']);

    /* ============================================================
     * Processos Seletivos
     * ============================================================ */
    $routes->get('ProcessosSeletivos', 'ProcessosSeletivos::index', ['as' => 'AdminProcessosSeletivos', 'filter'=>'adminauth:processos']);
    $routes->get('ProcessosSeletivos/formularioCadastro', 'ProcessosSeletivos::formularioCadastro', ['as' => 'ProcessosSeletivos.formularioCadastro', 'filter'=>'adminauth:processos']);
    $routes->get('ProcessosSeletivos/formularioAlteracao/(:num)', 'ProcessosSeletivos::formularioAlteracao/$1', ['as' => 'ProcessosSeletivos.formularioAlteracao', 'filter'=>'adminauth:processos']);
    $routes->post('ProcessosSeletivos/registrar', 'ProcessosSeletivos::registrar', ['filter'=>'adminauth:processos']);
    $routes->post('ProcessosSeletivos/deletar', 'ProcessosSeletivos::deletar', ['filter'=>'adminauth:processos']);
    $routes->get('ProcessosSeletivos/buscarPorAno/(:num)', 'ProcessosSeletivos::buscarPorAno/$1', ['filter'=>'adminauth:processos']);
    $routes->get('ProcessosSeletivos/buscarPorSituacao/(:num)', 'ProcessosSeletivos::buscarPorSituacao/$1', ['filter'=>'adminauth:processos']);
    $routes->get('ProcessosSeletivos/buscarPorFaixaDeTempo/(:any)/(:any)', 'ProcessosSeletivos::buscarPorFaixaDeTempo/$1/$2', ['filter'=>'adminauth:processos']);
    /* ============================================================
     * Processos Documentos
     * ============================================================ */
    $routes->get('ProcessosDocumentos', 'ProcessosDocumentos::index', ['as' => 'ProcessosDocumentos', 'filter'=>'adminauth:processos']);
    $routes->get('ProcessosDocumentos/formularioCadastro', 'ProcessosDocumentos::formularioCadastro', ['as' => 'ProcessosDocumentos.formularioCadastro', 'filter'=>'adminauth:processos']);
    $routes->get('ProcessosDocumentos/formularioCadastro/(:num)', 'ProcessosDocumentos::formularioCadastro/$1', ['as' => 'ProcessosDocumentos.formularioCadastro.id', 'filter'=>'adminauth:processos']);
    $routes->get('ProcessosDocumentos/formularioCadastro/(:num)/from/(:any)', 'ProcessosDocumentos::formularioCadastro/$1/$2', ['as' => 'ProcessosDocumentos.formularioCadastro.return', 'filter'=>'adminauth:processos']);
    $routes->get('ProcessosDocumentos/formularioAlteracao/(:num)', 'ProcessosDocumentos::formularioAlteracao/$1', ['as' => 'ProcessosDocumentos.formularioAlteracao', 'filter'=>'adminauth:processos']);
    $routes->post('ProcessosDocumentos/registrar', 'ProcessosDocumentos::registrar', ['filter'=>'adminauth:processos']);
    $routes->post('ProcessosDocumentos/deletar', 'ProcessosDocumentos::deletar', ['filter'=>'adminauth:processos']);
    $routes->get('ProcessosDocumentos/buscarPorTipo/(:num)', 'ProcessosDocumentos::buscarPorTipo/$1', ['filter'=>'adminauth:processos']);
    $routes->get('ProcessosDocumentos/buscarPorNumeroProcesso/(:num)/(:num)', 'ProcessosDocumentos::buscarPorNumeroProcesso/$1/$2', ['filter'=>'adminauth:processos']);
    $routes->get('ProcessosDocumentos/buscarPorNumeroDocumentoEAno/(:num)/(:num)', 'ProcessosDocumentos::buscarPorNumeroDocumentoEAno/$1/$2', ['filter'=>'adminauth:processos']);
    $routes->get('ProcessosDocumentos/buscarPorFaixaDeTempo/(:any)/(:any)', 'ProcessosDocumentos::buscarPorFaixaDeTempo/$1/$2', ['filter'=>'adminauth:processos']);
    $routes->get('ProcessosDocumentos/proximoNumeroConvocacao/(:num)', 'ProcessosDocumentos::proximoNumeroConvocacao/$1', ['filter'=>'adminauth:processos']);
    /* ============================================================
     * Processos Cargos
     * ============================================================ */
    $routes->get('ProcessosCargos', 'ProcessosCargos::index', ['as' => 'ProcessosCargos', 'filter'=>'adminauth:processos']);
    $routes->get('ProcessosCargos/vincular/(:num)/from/(:any)', 'ProcessosCargos::vincular/$1/$2', ['as' => 'ProcessosCargos.vincular', 'filter'=>'adminauth:processos']);
        $routes->post('ProcessosCargos/repetirClassificatorios/(:num)/(:num)', 'ProcessosCargos::repetirClassificatorios/$1/$2', ['as' => 'ProcessosCargos.repetirClassificatorios', 'filter'=>'adminauth:processos']);
        $routes->post('ProcessosCargos/repetirDesempate/(:num)/(:num)', 'ProcessosCargos::repetirDesempate/$1/$2', ['as' => 'ProcessosCargos.repetirDesempate', 'filter'=>'adminauth:processos']);
    $routes->get('ProcessosCargos/formularioCadastro/(:num)/(:num)', 'ProcessosCargos::formularioCadastro/$1/$2', ['as' => 'ProcessosCargos.formularioCadastro', 'filter'=>'adminauth:processos']);
    $routes->get('ProcessosCargos/formularioCadastro/(:num)/(:num)/returnTo/(:any)', 'ProcessosCargos::formularioCadastro/$1/$2/$3', ['as' => 'ProcessosCargos.formularioCadastro.return', 'filter'=>'adminauth:processos']);
    $routes->get('ProcessosCargos/formularioAlteracao/(:num)', 'ProcessosCargos::formularioAlteracao/$1', ['as' => 'ProcessosCargos.formularioAlteracao', 'filter'=>'adminauth:processos']);
    $routes->get('ProcessosCargos/formularioAlteracao/(:num)/returnTo/(:any)', 'ProcessosCargos::formularioAlteracao/$1/$2', ['as' => 'ProcessosCargos.formularioAlteracao.return', 'filter'=>'adminauth:processos']);
    $routes->post('ProcessosCargos/registrar', 'ProcessosCargos::registrar', ['filter'=>'adminauth:processos']);
    $routes->post('ProcessosCargos/deletar', 'ProcessosCargos::deletar', ['filter'=>'adminauth:processos']);
    $routes->get('ProcessosCargos/buscarPorProcesso/(:num)', 'ProcessosCargos::buscarPorProcesso/$1', ['filter'=>'adminauth:processos']);
    /* ============================================================
     * Rotas de Configuração de Critérios de Desempate por Cargo
     * ============================================================ */
    $routes->get('CargosDesempateConfig/(:num)/(:num)', 'CargosDesempateConfig::index/$1/$2', ['as' => 'CargosDesempateConfig', 'filter'=>'adminauth:classificacao']);
    $routes->get('CargosDesempateConfig/(:num)', 'CargosDesempateConfig::index/$1', ['as' => 'CargosDesempateConfig.cargo', 'filter'=>'adminauth:classificacao']);
    $routes->get('CargosDesempateConfig', 'CargosDesempateConfig::index', ['as' => 'CargosDesempateConfig.semCargo', 'filter'=>'adminauth:classificacao']);
    $routes->get('CargosDesempateConfig/listar/(:num)', 'CargosDesempateConfig::listar/$1', ['as' => 'CargosDesempateConfig.listar', 'filter'=>'adminauth:classificacao']);
    $routes->get('CargosDesempateConfig/listar/(:num)/(:num)', 'CargosDesempateConfig::listar/$1/$2', ['as' => 'CargosDesempateConfig.listarProcesso', 'filter'=>'adminauth:classificacao']);
    $routes->post('CargosDesempateConfig/salvar', 'CargosDesempateConfig::salvar', ['as' => 'CargosDesempateConfig.salvar', 'filter'=>'adminauth:classificacao']);
    $routes->post('CargosDesempateConfig/reordenar', 'CargosDesempateConfig::reordenar', ['as' => 'CargosDesempateConfig.reordenar', 'filter'=>'adminauth:classificacao']);
    $routes->post('CargosDesempateConfig/excluir/(:num)', 'CargosDesempateConfig::excluir/$1', ['as' => 'CargosDesempateConfig.excluir', 'filter'=>'adminauth:classificacao']);
    $routes->get('CargosDesempateConfig/excluir/(:num)', 'CargosDesempateConfig::excluir/$1', ['as' => 'CargosDesempateConfig.excluirGet', 'filter'=>'adminauth:classificacao']);
    $routes->get('CargosDesempateConfig/mover/(:num)', 'CargosDesempateConfig::mover/$1', ['as' => 'CargosDesempateConfig.mover', 'filter'=>'adminauth:classificacao']);
    $routes->get('CargosDesempateConfig/referencias/(:num)', 'CargosDesempateConfig::referencias/$1', ['as' => 'CargosDesempateConfig.referencias', 'filter'=>'adminauth:classificacao']);
});
/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 */
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}