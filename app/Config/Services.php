<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Config\BaseService;

/**
 * Services Configuration file.
 */
class Services extends BaseService
{
    // -------------------------------------------------------------------------
    // Services de Domínio
    // -------------------------------------------------------------------------

    public static function candidatoService(bool $getShared = true): \App\Services\CandidatoService
    {
        if ($getShared) {
            return static::getSharedInstance('candidatoService');
        }

        return new \App\Services\CandidatoService(
            new \App\Models\Publica\CandidatosModel(),
            new \App\Models\Publica\DeficienciasModel()
        );
    }

    public static function sessao(bool $getShared = true): \App\Services\Base\SessaoService
    {
        if ($getShared) {
            return static::getSharedInstance('sessao');
        }

        return new \App\Services\Base\SessaoService();
    }

    public static function classificatorioService(bool $getShared = true): \App\Services\ClassificatorioService
    {
        if ($getShared) {
            return static::getSharedInstance('classificatorioService');
        }

        return new \App\Services\ClassificatorioService(
            new \App\Models\Publica\CargosModel(),
            service('experienciaService', false),
            service('escolaridadeService', false),
            service('aperfeicoamentoService', false),
            service('criterioAdicionalService', false),
            \Config\Database::connect(),
        );
    }

    public static function experienciaService(bool $getShared = true): \App\Services\ExperienciaService
    {
        if ($getShared) {
            return static::getSharedInstance('experienciaService');
        }

        return new \App\Services\ExperienciaService(
            new \App\Models\Publica\ExperienciasModel(),
            new \App\Models\Publica\CadastradosExperienciasModel(),
            new \App\Models\Publica\CargosExperienciasModel(),
        );
    }

    public static function escolaridadeService(bool $getShared = true): \App\Services\EscolaridadeService
    {
        if ($getShared) {
            return static::getSharedInstance('escolaridadeService');
        }

        return new \App\Services\EscolaridadeService(
            new \App\Models\Publica\EscolaridadesModel(),
            new \App\Models\Publica\CadastradosEscolaridadesModel(),
            new \App\Models\Publica\CargosEscolaridadesModel(),
        );
    }

    public static function aperfeicoamentoService(bool $getShared = true): \App\Services\AperfeicoamentoService
    {
        if ($getShared) {
            return static::getSharedInstance('aperfeicoamentoService');
        }

        return new \App\Services\AperfeicoamentoService(
            new \App\Models\Publica\AperfeicoamentosModel(),
            new \App\Models\Publica\CadastradosAperfeicoamentosModel(),
            new \App\Models\Publica\CargosAperfeicoamentosModel(),
        );
    }

    public static function criterioAdicionalService(bool $getShared = true): \App\Services\CriterioAdicionalService
    {
        if ($getShared) {
            return static::getSharedInstance('criterioAdicionalService');
        }

        return new \App\Services\CriterioAdicionalService(
            new \App\Models\Publica\CriteriosAdicionaisModel(),
            new \App\Models\Publica\CadastradosCriteriosAdicionaisModel(),
            new \App\Models\Publica\CargosCriteriosAdicionaisModel(),
        );
    }

    public static function protocoloService(bool $getShared = true): \App\Services\ProtocoloService
    {
        if ($getShared) {
            return static::getSharedInstance('protocoloService');
        }

        return new \App\Services\ProtocoloService(
            new \App\Models\Admin\ProtocolosModel(),
            new \App\Models\Admin\CandidatosModel(),
            new \App\Models\Admin\CargosModel(),
            service('protocoloRepository', false),
        );
    }

    public static function pdfService(bool $getShared = true): \App\Services\PdfService
    {
        if ($getShared) {
            return static::getSharedInstance('pdfService');
        }

        return new \App\Services\PdfService();
    }

    public static function govBrService(bool $getShared = true): \App\Services\GovBrService
    {
        if ($getShared) {
            return static::getSharedInstance('govBrService');
        }

        return new \App\Services\GovBrService();
    }

    public static function comprovanteService(bool $getShared = true): \App\Services\ComprovanteService
    {
        if ($getShared) {
            return static::getSharedInstance('comprovanteService');
        }

        return new \App\Services\ComprovanteService(
            new \App\Models\Admin\CandidatosModel(),
            new \App\Models\Admin\CargosModel(),
            new \App\Models\Admin\ProtocolosModel(),
            service('pdfService', false),
        );
    }

    public static function candidatoRecursoService(bool $getShared = true): \App\Services\CandidatoRecursoService
    {
        if ($getShared) {
            return static::getSharedInstance('candidatoRecursoService');
        }

        return new \App\Services\CandidatoRecursoService(
            service('recursoRepository', false),
        );
    }

    public static function transparenciaService(bool $getShared = true): \App\Services\Transparencia\TransparenciaService
    {
        if ($getShared) {
            return static::getSharedInstance('transparenciaService');
        }

        return new \App\Services\Transparencia\TransparenciaService(
            service('transparenciaRepository', false),
            service('transparenciaPresenter', false),
            service('desempateConfigService', false),
        );
    }

    public static function desempateConfigService(bool $getShared = true): \App\Services\Classificacao\DesempateConfigService
    {
        if ($getShared) {
            return static::getSharedInstance('desempateConfigService');
        }

        return new \App\Services\Classificacao\DesempateConfigService(
            new \App\Models\Publica\CargosDesempateConfigModel(),
        );
    }

    public static function homeService(bool $getShared = true): \App\Services\HomeService
    {
        if ($getShared) {
            return static::getSharedInstance('homeService');
        }

        return new \App\Services\HomeService(
            new \App\Models\Publica\CandidatosModel(),
            service('sessao', false),
        );
    }

    public static function perguntaFrequenteService(bool $getShared = true): \App\Services\PerguntaFrequenteService
    {
        if ($getShared) {
            return static::getSharedInstance('perguntaFrequenteService');
        }

        return new \App\Services\PerguntaFrequenteService(
            new \App\Models\Publica\PerguntasFrequentesModel(),
        );
    }

    public static function setorService(bool $getShared = true): \App\Services\SetorService
    {
        if ($getShared) {
            return static::getSharedInstance('setorService');
        }

        return new \App\Services\SetorService(
            new \App\Models\Publica\SetoresModel(),
        );
    }

    public static function servicoService(bool $getShared = true): \App\Services\ServicoService
    {
        if ($getShared) {
            return static::getSharedInstance('servicoService');
        }

        return new \App\Services\ServicoService();
    }

    public static function transparenciaFormService(bool $getShared = true): \App\Services\Transparencia\TransparenciaFormService
    {
        if ($getShared) {
            return static::getSharedInstance('transparenciaFormService');
        }

        return new \App\Services\Transparencia\TransparenciaFormService(
            \Config\Services::incomingrequest(),
        );
    }
    public static function cepService(bool $getShared = true): \App\Services\Endereco\CepService
    {
        if ($getShared) {
            return static::getSharedInstance('cepService');
        }

        return new \App\Services\Endereco\CepService();
    }

    public static function verificarContratosService(bool $getShared = true): \App\Services\VerificarContratosService
    {
        if ($getShared) {
            return static::getSharedInstance('verificarContratosService');
        }

        return new \App\Services\VerificarContratosService(
            new \App\Models\Publica\VerificadorModel(),
            new \App\Models\Common\ContratosModel(),
            new \App\Models\Publica\CandidatosModel(),
            new \App\Models\Common\AcademicosModel(),
        );
    }

    public static function ordenacaoDinamicaService(bool $getShared = true): \App\Services\Classificacao\OrdenacaoDinamicaService
    {
        if ($getShared) {
            return static::getSharedInstance('ordenacaoDinamicaService');
        }

        return new \App\Services\Classificacao\OrdenacaoDinamicaService();
    }

    public static function candidatoScoreBuilderService(bool $getShared = true): \App\Services\Classificacao\CandidatoScoreBuilderService
    {
        if ($getShared) {
            return static::getSharedInstance('candidatoScoreBuilderService');
        }

        return new \App\Services\Classificacao\CandidatoScoreBuilderService(
            \Config\Database::connect(),
        );
    }

    public static function transparenciaPresenter(bool $getShared = true): \App\Presenters\TransparenciaPresenter
    {
        if ($getShared) {
            return static::getSharedInstance('transparenciaPresenter');
        }

        return new \App\Presenters\TransparenciaPresenter(
            service('desempateConfigService', false),
        );
    }

    public static function vinculoCandidatoService(bool $getShared = true): \App\Services\VinculoCandidatoService
    {
        if ($getShared) {
            return static::getSharedInstance('vinculoCandidatoService');
        }

        return new \App\Services\VinculoCandidatoService(
            new \App\Models\Common\AcademicosModel(),
            new \App\Models\Admin\CursosModel(),
            new \App\Models\Admin\EditaisCandidatosModel(),
        );
    }

    public static function dadosContratadoService(bool $getShared = true): \App\Services\DadosContratadoService
    {
        if ($getShared) {
            return static::getSharedInstance('dadosContratadoService');
        }

        return new \App\Services\DadosContratadoService(
            new \App\Models\Publica\CandidatosModel(),
            new \App\Models\Publica\SetoresModel(),
            new \App\Models\Common\ContratosModel(),
            service('contratoRepository', false),
        );
    }
    public static function secretariasService(bool $getShared = true): \App\Services\SecretariasService
    {
        if ($getShared) {
            return static::getSharedInstance('secretariasService');
        }

        return new \App\Services\SecretariasService();
    }

    // -------------------------------------------------------------------------
    // Repositories
    // -------------------------------------------------------------------------

    public static function candidatoRepository(bool $getShared = true): \App\Repositories\CandidatoRepository
    {
        if ($getShared) {
            return static::getSharedInstance('candidatoRepository');
        }

        return new \App\Repositories\CandidatoRepository(
            new \App\Models\Publica\CandidatosModel()
        );
    }

    public static function contratoRepository(bool $getShared = true): \App\Repositories\ContratoRepository
    {
        if ($getShared) {
            return static::getSharedInstance('contratoRepository');
        }

        return new \App\Repositories\ContratoRepository(
            new \App\Models\Common\ContratosModel()
        );
    }

    public static function convocadoRepository(bool $getShared = true): \App\Repositories\ConvocadoRepository
    {
        if ($getShared) {
            return static::getSharedInstance('convocadoRepository');
        }

        return new \App\Repositories\ConvocadoRepository(
            new \App\Models\Publica\ConvocadosModel()
        );
    }

    public static function protocoloRepository(bool $getShared = true): \App\Repositories\ProtocoloRepository
    {
        if ($getShared) {
            return static::getSharedInstance('protocoloRepository');
        }

        return new \App\Repositories\ProtocoloRepository(
            new \App\Models\Admin\ProtocolosModel()
        );
    }

    public static function recursoRepository(bool $getShared = true): \App\Repositories\RecursoRepository
    {
        if ($getShared) {
            return static::getSharedInstance('recursoRepository');
        }

        return new \App\Repositories\RecursoRepository(
            \Config\Database::connect()
        );
    }

    public static function transparenciaRepository(bool $getShared = true): \App\Repositories\TransparenciaRepository
    {
        if ($getShared) {
            return static::getSharedInstance('transparenciaRepository');
        }

        return new \App\Repositories\TransparenciaRepository(
            \Config\Database::connect()
        );
    }


    /* ================================================================
     * SERVICES DO ADMIN (migrados de adm/app/Config/Services.php)
     * ================================================================ */

/* ================================================================
     * FACTORIES DE MODELS (Injeção de Dependência)
     * ================================================================ */

    public static function cargosModel(bool $getShared = true): \App\Models\Admin\CargosModel
    {
        return $getShared ? static::getSharedInstance('cargosModel') : new \App\Models\Admin\CargosModel();
    }

    public static function editaisModel(bool $getShared = true): \App\Models\Admin\EditaisModel
    {
        return $getShared ? static::getSharedInstance('editaisModel') : new \App\Models\Admin\EditaisModel();
    }

    public static function editaisCargosModel(bool $getShared = true): \App\Models\Admin\EditaisCargosModel
    {
        return $getShared ? static::getSharedInstance('editaisCargosModel') : new \App\Models\Admin\EditaisCargosModel();
    }

    public static function editaisAbrangenciasModel(bool $getShared = true): \App\Models\Admin\EditaisAbrangenciasModel
    {
        return $getShared ? static::getSharedInstance('editaisAbrangenciasModel') : new \App\Models\Admin\EditaisAbrangenciasModel();
    }

    /* ================================================================
     * FACTORIES DE SERVICES (Injeção de Dependência)
     * ================================================================ */

    public static function editalGridService(bool $getShared = true): \App\Services\Admin\Editais\EditalGridService
    {
        return $getShared ? static::getSharedInstance('editalGridService') : new \App\Services\Admin\Editais\EditalGridService();
    }

    public static function editalFormService(bool $getShared = true): \App\Services\Admin\Editais\EditalFormService
    {
        return $getShared ? static::getSharedInstance('editalFormService') : new \App\Services\Admin\Editais\EditalFormService();
    }

    public static function editalService(bool $getShared = true): \App\Services\Admin\Editais\EditalService
    {
        return $getShared
            ? static::getSharedInstance('editalService')
            : new \App\Services\Admin\Editais\EditalService(service('adminEditalRepository'));
    }

    public static function editalUploadService(bool $getShared = true): \App\Services\Admin\Editais\EditalUploadService
    {
        return $getShared ? static::getSharedInstance('editalUploadService') : new \App\Services\Admin\Editais\EditalUploadService();
    }

    public static function situacaoModel(bool $getShared = true): \App\Models\Admin\SituacaoModel
    {
        return $getShared ? static::getSharedInstance('situacaoModel') : new \App\Models\Admin\SituacaoModel();
    }

    public static function situacaoService($getShared = true){
        if ($getShared) {
            return static::getSharedInstance('situacaoService');
        }

        return new \App\Services\Admin\Candidatos\SituacaoService(
                service('situacaoModel'),
                new \App\Models\Common\SituacaoProcessosModel(),
                new \App\Models\Common\ProcessosSeletivosModel()
        );
    }

    public static function escolaridadeGridService(bool $getShared = true)
    {
        return $getShared ? static::getSharedInstance('escolaridadeGridService') : new \App\Services\Admin\Escolaridades\EscolaridadeGridService();
    }

    public static function adminEscolaridadeService(bool $getShared = true)
    {
        return $getShared ? static::getSharedInstance('adminEscolaridadeService') : new \App\Services\Admin\Escolaridades\EscolaridadeService();
    }

    public static function escolaridadesCargosElegiveisModel(bool $getShared = true): \App\Models\Admin\EscolaridadesCargosElegiveisModel
    {
        return $getShared ? static::getSharedInstance('escolaridadesCargosElegiveisModel') : new \App\Models\Admin\EscolaridadesCargosElegiveisModel();
    }

    public static function experienciaGridService(bool $getShared = true)
    {
        return $getShared ? static::getSharedInstance('experienciaGridService') : new \App\Services\Admin\Experiencias\ExperienciaGridService();
    }

    public static function experienciasCargosElegiveisModel(bool $getShared = true): \App\Models\Admin\ExperienciasCargosElegiveisModel
    {
        return $getShared ? static::getSharedInstance('experienciasCargosElegiveisModel') : new \App\Models\Admin\ExperienciasCargosElegiveisModel();
    }

    public static function adminExperienciaService(bool $getShared = true)
    {
        return $getShared ? static::getSharedInstance('adminExperienciaService') : new \App\Services\Admin\Experiencias\ExperienciaService();
    }

    public static function aperfeicoamentoGridService(bool $getShared = true)
    {
        return $getShared ? static::getSharedInstance('aperfeicoamentoGridService') : new \App\Services\Admin\Aperfeicoamentos\AperfeicoamentoGridService();
    }

    public static function adminAperfeicoamentoService(bool $getShared = true)
    {
        return $getShared ? static::getSharedInstance('adminAperfeicoamentoService') : new \App\Services\Admin\Aperfeicoamentos\AperfeicoamentoService();
    }

    public static function aperfeicoamentosCargosElegiveisModel(bool $getShared = true): \App\Models\Admin\AperfeicoamentosCargosElegiveisModel
    {
        return $getShared ? static::getSharedInstance('aperfeicoamentosCargosElegiveisModel') : new \App\Models\Admin\AperfeicoamentosCargosElegiveisModel();
    }

    /* ================================================================
     * FACTORIES DE EXPORTAÇÃO
     * ================================================================ */

    public static function excelExportService(bool $getShared = true): \App\Services\Admin\Export\ExcelExportService
    {
        return $getShared ? static::getSharedInstance('excelExportService') : new \App\Services\Admin\Export\ExcelExportService();
    }

    public static function pdfExportService(bool $getShared = true): \App\Services\Admin\Export\PdfExportService
    {
        return $getShared ? static::getSharedInstance('pdfExportService') : new \App\Services\Admin\Export\PdfExportService();
    }

    public static function qrCodeService(bool $getShared = true): \App\Services\Admin\Export\QrCodeService
    {
        return $getShared ? static::getSharedInstance('qrCodeService') : new \App\Services\Admin\Export\QrCodeService();
    }

    /* ================================================================
     * FACTORIES DE REPOSITORIES (Injeção de Dependência)
     * ================================================================ */

    public static function adminCandidatoRepository(bool $getShared = true): \App\Repositories\Admin\Interfaces\ICandidatoRepository
    {
        return $getShared
            ? static::getSharedInstance('adminCandidatoRepository')
            : new \App\Repositories\Admin\CandidatoRepository(new \App\Models\Admin\CandidatosModel());
    }

    public static function adminEditalRepository(bool $getShared = true): \App\Repositories\Admin\Interfaces\IEditalRepository
    {
        return $getShared
            ? static::getSharedInstance('adminEditalRepository')
            : new \App\Repositories\Admin\EditalRepository(service('editaisModel'));
    }

    public static function classificacaoRepository(bool $getShared = true): \App\Repositories\Admin\Interfaces\IClassificacaoRepository
    {
        return $getShared
            ? static::getSharedInstance('classificacaoRepository')
            : new \App\Repositories\Admin\ClassificacaoRepository(service('classificacaoModel'));
    }

    public static function adminContratoRepository(bool $getShared = true): \App\Repositories\Admin\Interfaces\IContratoRepository
    {
        return $getShared
            ? static::getSharedInstance('adminContratoRepository')
            : new \App\Repositories\Admin\ContratoRepository(service('dadosContratosModel'));
    }



    public static function criterioAdicionalGridService(bool $getShared = true)
    {
        return $getShared ? static::getSharedInstance('criterioAdicionalGridService') : new \App\Services\Admin\CriteriosAdicionais\CriterioAdicionalGridService();
    }

    public static function adminCriterioAdicionalService(bool $getShared = true)
    {
        return $getShared ? static::getSharedInstance('adminCriterioAdicionalService') : new \App\Services\Admin\CriteriosAdicionais\CriterioAdicionalService();
    }

    public static function secretariasModel(bool $getShared = true): \App\Models\Admin\SecretariasModel
    {
        return $getShared ? static::getSharedInstance('secretariasModel') : new \App\Models\Admin\SecretariasModel();
    }

    public static function setoresModel(bool $getShared = true): \App\Models\Admin\SetoresModel
    {
        return $getShared ? static::getSharedInstance('setoresModel') : new \App\Models\Admin\SetoresModel();
    }

    public static function adminSetorService(bool $getShared = true): \App\Services\Admin\Setores\SetorService
    {
        return $getShared
            ? static::getSharedInstance('adminSetorService')
            : new \App\Services\Admin\Setores\SetorService(
                new \App\Models\Common\SetoresModel()
            );
    }

    public static function usuarioServicoService(bool $getShared = true): \App\Services\Admin\Usuarios\UsuarioServicoService
    {
        return $getShared
            ? static::getSharedInstance('usuarioServicoService')
            : new \App\Services\Admin\Usuarios\UsuarioServicoService(
                new \App\Repositories\Admin\UsuarioServicoRepository(
                    new \App\Models\Admin\UsuarioModel(),
                    new \App\Models\Admin\ServicoModel(),
                    new \App\Models\Admin\ServicoUsuarioModel(),
                )
            );
    }

    public static function vagasModel(bool $getShared = true): \App\Models\Admin\VagasModel
    {
        return $getShared ? static::getSharedInstance('vagasModel') : new \App\Models\Admin\VagasModel();
    }

    public static function cursosModel(bool $getShared = true): \App\Models\Admin\CursosModel
    {
        return $getShared ? static::getSharedInstance('cursosModel') : new \App\Models\Admin\CursosModel();
    }

    public static function cargoRepository(bool $getShared = true): \App\Repositories\Admin\Interfaces\ICargosRepository
    {
        return $getShared
            ? static::getSharedInstance('cargoRepository')
            : new \App\Repositories\Admin\CargosRepository(new \App\Models\Admin\CargosModel());
    }

    public static function cargoService(bool $getShared = true): \App\Services\Admin\Cargos\CargoService
    {
        return $getShared
            ? static::getSharedInstance('cargoService')
            : new \App\Services\Admin\Cargos\CargoService(service('cargoRepository'));
    }

    public static function cargoGridService(bool $getShared = true): \App\Services\Admin\Cargos\CargoGridService
    {
        return $getShared ? static::getSharedInstance('cargoGridService') : new \App\Services\Admin\Cargos\CargoGridService();
    }

    public static function candidatosService(bool $getShared = true)
    {
        return $getShared
            ? static::getSharedInstance('candidatosService')
            : new \App\Services\Admin\Candidatos\CandidatosService(service('adminCandidatoRepository'));
    }
    public static function cargoFormService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('cargoFormService');
        }

        return new \App\Services\Admin\Cargos\CargoFormService();
    }
    public static function cargosCursosFormService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('cargosCursosFormService');
        }

        return new \App\Services\Admin\Cargos\CargosCursosFormService();
    }
    public static function cargosCriteriosFormService($getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('cargosCriteriosFormService');
        }

        return new \App\Services\Admin\Cargos\CargosCriteriosFormService();
    }
    public static function cargosCriteriosService(bool $getShared = true){
        return $getShared ? static::getSharedInstance('cargosCriteriosService') : new \App\Services\Admin\Cargos\CargosCriteriosService();
    }

    /* ================================================================
     * FACTORIES DE MODELS RESTANTES
     * ================================================================ */

    public static function criteriosAdicionaisModel(bool $getShared = true): \App\Models\Admin\CriteriosAdicionaisModel
    {
        return $getShared ? static::getSharedInstance('criteriosAdicionaisModel') : new \App\Models\Admin\CriteriosAdicionaisModel();
    }

    public static function cargosCriteriosAdicionaisModel(bool $getShared = true): \App\Models\Admin\CargosCriteriosAdicionaisModel
    {
        return $getShared ? static::getSharedInstance('cargosCriteriosAdicionaisModel') : new \App\Models\Admin\CargosCriteriosAdicionaisModel();
    }

    public static function cargosCursosModel(bool $getShared = true): \App\Models\Admin\CargosCursosModel
    {
        return $getShared ? static::getSharedInstance('cargosCursosModel') : new \App\Models\Admin\CargosCursosModel();
    }

    public static function escolaridadesModel(bool $getShared = true): \App\Models\Admin\EscolaridadesModel
    {
        return $getShared ? static::getSharedInstance('escolaridadesModel') : new \App\Models\Admin\EscolaridadesModel();
    }

    public static function cargosEscolaridadesModel(bool $getShared = true): \App\Models\Admin\CargosEscolaridadesModel
    {
        return $getShared ? static::getSharedInstance('cargosEscolaridadesModel') : new \App\Models\Admin\CargosEscolaridadesModel();
    }

    public static function experienciasModel(bool $getShared = true): \App\Models\Admin\ExperienciasModel
    {
        return $getShared ? static::getSharedInstance('experienciasModel') : new \App\Models\Admin\ExperienciasModel();
    }

    public static function cargosExperienciasModel(bool $getShared = true): \App\Models\Admin\CargosExperienciasModel
    {
        return $getShared ? static::getSharedInstance('cargosExperienciasModel') : new \App\Models\Admin\CargosExperienciasModel();
    }

    public static function classificacaoModel(bool $getShared = true): \App\Models\Admin\ClassificacaoModel
    {
        return $getShared ? static::getSharedInstance('classificacaoModel') : new \App\Models\Admin\ClassificacaoModel();
    }

    public static function dadosContratosModel(bool $getShared = true): \App\Models\Common\ContratosModel
    {
        return $getShared ? static::getSharedInstance('dadosContratosModel') : new \App\Models\Common\ContratosModel();
    }

    public static function dadosRescisaoModel(bool $getShared = true): \App\Models\Admin\DadosRescisaoModel
    {
        return $getShared ? static::getSharedInstance('dadosRescisaoModel') : new \App\Models\Admin\DadosRescisaoModel();
    }

    public static function dadosAditivosModel(bool $getShared = true): \App\Models\Admin\DadosAditivosModel
    {
        return $getShared ? static::getSharedInstance('dadosAditivosModel') : new \App\Models\Admin\DadosAditivosModel();
    }

    public static function convocadosModel(bool $getShared = true): \App\Models\Admin\ConvocadosModel
    {
        return $getShared ? static::getSharedInstance('convocadosModel') : new \App\Models\Admin\ConvocadosModel();
    }

    public static function convocadosService(bool $getShared = true): \App\Services\Admin\Convocados\ConvocadosService
    {
        return $getShared
            ? static::getSharedInstance('convocadosService')
            : new \App\Services\Admin\Convocados\ConvocadosService(
                service('convocadosModel'),
                service('processosConvocacaoModel'),
                service('situacaoModel')
            );
    }

    public static function verificadorModel(bool $getShared = true): \App\Models\Admin\VerificadorModel
    {
        return $getShared ? static::getSharedInstance('verificadorModel') : new \App\Models\Admin\VerificadorModel();
    }

    public static function contratoService(bool $getShared = true): \App\Services\Admin\Contratos\ContratoService
    {
        return $getShared
            ? static::getSharedInstance('contratoService')
            : new \App\Services\Admin\Contratos\ContratoService(
                service('adminContratoRepository'),
                service('contratoRescisaoRepository'),
                service('logsService'),
                service('convocadosService')
            );
    }

    public static function contratoGridService(bool $getShared = true): \App\Services\Admin\Contratos\ContratoGridService
    {
        return $getShared
            ? static::getSharedInstance('contratoGridService')
            : new \App\Services\Admin\Contratos\ContratoGridService(
                service('dadosContratosModel', false)
            );
    }

    public static function contratosAditivosModel(bool $getShared = true): \App\Models\Common\ContratosAditivosModel
    {
        return $getShared
            ? static::getSharedInstance('contratosAditivosModel')
            : new \App\Models\Common\ContratosAditivosModel();
    }

    public static function contratosRescisaoModel(bool $getShared = true): \App\Models\Common\ContratosRescisaoModel
    {
        return $getShared
            ? static::getSharedInstance('contratosRescisaoModel')
            : new \App\Models\Common\ContratosRescisaoModel();
    }

    public static function contratoAditivoRepository(bool $getShared = true): \App\Repositories\Admin\Interfaces\IContratoAditivoRepository
    {
        return $getShared
            ? static::getSharedInstance('contratoAditivoRepository')
            : new \App\Repositories\Admin\ContratoAditivoRepository(
                service('contratosAditivosModel')
            );
    }

    public static function contratoAditivoService(bool $getShared = true): \App\Services\Admin\Contratos\ContratoAditivoService
    {
        return $getShared
            ? static::getSharedInstance('contratoAditivoService')
            : new \App\Services\Admin\Contratos\ContratoAditivoService(
                service('contratoAditivoRepository'),
                service('adminContratoRepository'),
                service('logsService')
            );
    }

    public static function contratoRescisaoRepository(bool $getShared = true): \App\Repositories\Admin\Interfaces\IContratoRescisaoRepository
    {
        return $getShared
            ? static::getSharedInstance('contratoRescisaoRepository')
            : new \App\Repositories\Admin\ContratoRescisaoRepository(
                service('contratosRescisaoModel')
            );
    }

    public static function contratoRescisaoService(bool $getShared = true): \App\Services\Admin\Contratos\ContratoRescisaoService
    {
        return $getShared
            ? static::getSharedInstance('contratoRescisaoService')
            : new \App\Services\Admin\Contratos\ContratoRescisaoService(
                service('contratoRescisaoRepository'),
                service('adminContratoRepository'),
                service('logsService')
            );
    }

    public static function cadastrosExperienciasModel(bool $getShared = true): \App\Models\Admin\CadastrosExperienciasModel
    {
        return $getShared ? static::getSharedInstance('cadastrosExperienciasModel') : new \App\Models\Admin\CadastrosExperienciasModel();
    }

    public static function cadastrosEscolaridadesModel(bool $getShared = true): \App\Models\Admin\CadastrosEscolaridadesModel
    {
        return $getShared ? static::getSharedInstance('cadastrosEscolaridadesModel') : new \App\Models\Admin\CadastrosEscolaridadesModel();
    }

    public static function cadastrosAperfeicoamentosModel(bool $getShared = true): \App\Models\Admin\CadastrosAperfeicoamentosModel
    {
        return $getShared ? static::getSharedInstance('cadastrosAperfeicoamentosModel') : new \App\Models\Admin\CadastrosAperfeicoamentosModel();
    }

    public static function protocolosModel(bool $getShared = true): \App\Models\Admin\ProtocolosModel
    {
        return $getShared ? static::getSharedInstance('protocolosModel') : new \App\Models\Admin\ProtocolosModel();
    }

    public static function academicosModel(bool $getShared = true): \App\Models\Admin\AcademicosModel
    {
        return $getShared ? static::getSharedInstance('academicosModel') : new \App\Models\Admin\AcademicosModel();
    }

    public static function abrangenciasModel(bool $getShared = true): \App\Models\Admin\EditaisAbrangenciasModel
    {
        return $getShared ? static::getSharedInstance('abrangenciasModel') : new \App\Models\Admin\EditaisAbrangenciasModel();
    }

    public static function cargosCursosService(bool $getShared = true){
        return $getShared ? static::getSharedInstance('cargosCursosService') : new \App\Services\Admin\Cargos\CargosCursosService();
    }

    public static function cargosEscolaridadesService(bool $getShared = true){
        return $getShared ? static::getSharedInstance('cargosEscolaridadesService') : new \App\Services\Admin\Cargos\CargosEscolaridadesService();
    }

    public static function cargosExperienciasService(bool $getShared = true){
        return $getShared ? static::getSharedInstance('cargosExperienciasService') : new \App\Services\Admin\Cargos\CargosExperienciasService();
    }

    public static function recursosService(bool $getShared = true){
        return $getShared ? static::getSharedInstance('recursosService') : new \App\Services\Admin\Candidatos\RecursosService();
    }

    public static function recursosConsultaService(bool $getShared = true){
        return $getShared ? static::getSharedInstance('recursosConsultaService') : new \App\Services\Admin\Candidatos\RecursosConsultaService();
    }

    public static function logsService(bool $getShared = true){
        return $getShared ? static::getSharedInstance('logsService') : new \App\Services\Admin\LogsService();
    }

    public static function relatoriosService(bool $getShared = true){
        return $getShared ? static::getSharedInstance('relatoriosService') : new \App\Services\Admin\Relatorios\RelatoriosService(
            service('candidatosModel'),
            service('academicosModel'),
            service('cursosModel'),
            service('editaisAbrangenciasModel')
        );
    }

    public static function classificacaoService(bool $getShared = true){
        return $getShared
            ? static::getSharedInstance('classificacaoService')
            : new \App\Services\Admin\Classificacao\ClassificacaoService(service('classificacaoRepository'));
    }

    public static function classificacaoColunasService(bool $getShared = true){
        return $getShared
            ? static::getSharedInstance('classificacaoColunasService')
            : new \App\Services\Admin\Classificacao\ClassificacaoColunasService();
    }

    public static function disparoClassificacaoService(bool $getShared = true){
        return $getShared
            ? static::getSharedInstance('disparoClassificacaoService')
            : new \App\Services\Admin\Classificacao\DisparoClassificacaoService(
                null,
                null,
                null,
                null,
                service('classificacaoService', false),
            );
    }

    public static function adminDesempateConfigService(bool $getShared = true){
        return $getShared ? static::getSharedInstance('adminDesempateConfigService') : new \App\Services\Admin\Classificacao\DesempateConfigService();
    }

    public static function processosSeletivosService(bool $getShared = true): \App\Services\ProcessosSeletivos\ProcessosSeletivosService
    {
        return $getShared
            ? static::getSharedInstance('processosSeletivosService')
            : new \App\Services\ProcessosSeletivos\ProcessosSeletivosService(
                new \App\Models\Common\ProcessosSeletivosModel(),
                service('logsService', false),
                new \App\Models\Admin\ProcessosDocumentosModel(),
                new \App\Models\Admin\SecretariasModel(),
                new \App\Models\Publica\CargosModel(),
                new \App\Models\Publica\CargosEscolaridadesModel(),
                new \App\Models\Publica\CargosExperienciasModel(),
                new \App\Models\Publica\CargosAperfeicoamentosModel(),
                new \App\Models\Publica\CargosCriteriosAdicionaisModel(),
                new \App\Models\Publica\CargosDesempateConfigModel(),
            );
    }

    public static function processosDocumentosService(bool $getShared = true): \App\Services\ProcessosDocumentos\ProcessosDocumentosService
    {
        return $getShared
            ? static::getSharedInstance('processosDocumentosService')
            : new \App\Services\ProcessosDocumentos\ProcessosDocumentosService(
                new \App\Models\Admin\ProcessosDocumentosModel(),
                service('logsService', false)
            );
    }

    public static function convocacoesRepository(bool $getShared = true): \App\Repositories\Publica\Interfaces\IConvocacoesRepository
    {
        return $getShared
            ? static::getSharedInstance('convocacoesRepository')
            : new \App\Repositories\Publica\ConvocacoesRepository(
                new \App\Models\Admin\ProcessosConvocacaoModel(),
                new \App\Models\Admin\ProcessosDocumentosModel(),
                new \App\Models\Admin\ConvocadosModel(),
                new \App\Models\Admin\SituacaoModel(),
                new \App\Models\Admin\ClassificacaoModel(),
            );
    }

    public static function convocacoesService(bool $getShared = true): \App\Services\Publica\Interfaces\IConvocacoesService
    {
        return $getShared
            ? static::getSharedInstance('convocacoesService')
            : new \App\Services\Publica\ConvocacoesService(
                service('convocacoesRepository', false)
            );
    }

    public static function processosConvocacaoModel(bool $getShared = true): \App\Models\Admin\ProcessosConvocacaoModel
    {
        return $getShared ? static::getSharedInstance('processosConvocacaoModel') : new \App\Models\Admin\ProcessosConvocacaoModel();
    }

    public static function processosConvocacaoService(bool $getShared = true): \App\Services\Admin\ProcessosConvocacao\ProcessosConvocacaoService
    {
        return $getShared
            ? static::getSharedInstance('processosConvocacaoService')
            : new \App\Services\Admin\ProcessosConvocacao\ProcessosConvocacaoService(
                service('processosConvocacaoModel'),
                new \App\Models\Common\ProcessosSeletivosModel(),
                service('logsService', false)
            );
    }

    public static function processosCargosModel(bool $getShared = true): \App\Models\Admin\ProcessosCargosModel
    {
        return $getShared ? static::getSharedInstance('processosCargosModel') : new \App\Models\Admin\ProcessosCargosModel();
    }

    public static function processosCargosRepository(bool $getShared = true): \App\Repositories\Admin\Interfaces\IProcessosCargosRepository
    {
        return $getShared
            ? static::getSharedInstance('processosCargosRepository')
            : new \App\Repositories\Admin\ProcessosCargosRepository(service('processosCargosModel'));
    }

    public static function processosCargosService(bool $getShared = true): \App\Services\Admin\ProcessosCargos\ProcessosCargosService
    {
        return $getShared
            ? static::getSharedInstance('processosCargosService')
            : new \App\Services\Admin\ProcessosCargos\ProcessosCargosService(service('processosCargosRepository'));
    }

    public static function repetirEditalService(bool $getShared = true): \App\Services\Admin\ProcessosCargos\RepetirEditalService
    {
        return $getShared
            ? static::getSharedInstance('repetirEditalService')
            : new \App\Services\Admin\ProcessosCargos\RepetirEditalService();
    }
}
