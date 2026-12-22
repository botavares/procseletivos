<?php

declare(strict_types=1);

namespace App\Enums\Admin;

/**
 * Enumera as permissões de serviços disponíveis para usuários do painel administrativo.
 *
 * Cada caso representa uma ação específica dentro de um domínio (serviço).
 * Como uma mesma ação pode existir em vários domínios, este é um enum unitário
 * e o vínculo com o serviço é obtido pelo método `servico()`.
 */
enum ServicosUsuariosEnum:int
{
    //Controller ProcessosSeletivos
    case PROCESSOS_CRIAR                    =   1; //Apenas administradores podem criar processos
    case PROCESSOS_ALTERAR                  =   2; //Apenas administradores podem alterar processos
    case PROCESSOS_EXCLUIR                  =   3; //Apenas administradores podem excluir processos
    case PROCESSOS_PRORROGAR                =   4; //Apenas administradores podem prorrogar processos

    //Controller ProcessosDocumentos
    case DOCUMENTOS_ABERTURA                =   5; //Apenas administradores podem criar, editar e excluir Editais de abertura de processo seletivo
    case DOCUMENTOS_RETIFICAR               =   6; //Apenas administradores podem criar, editar e excluir Editais de retificação de processo seletivo
    case DOCUMENTOS_RESULTADO_PARCIAL       =   7; //Apenas administradores podem criar, editar e excluir Editais de resultado parcial de processo seletivo
    case DOCUMENTOS_HOMOLOGACAO             =   8; //Apenas administradores e operadores designados podem cadastrar homologação de processo seltivo
    case DOCUMENTOS_CONVOCAR                =   9; //Apenas administradores e operadores designados podem cadastrar convocação de processo seletivo
    case DOCUMENTOS_COMUNICADO              =   10;//Apenas administradores e operadores designados podem cadastrar comunicados de processo seletivo
    case DOCUMENTOS_REPUBLICACAO            =   11; //Apenas administradores e operadores designados podem cadastrar republicação consolidada de processo seletivo
    
    //Controller Cargos
    case CARGOS_CRIAR                       =   12; //Apenas administradores e operadores designados podem criar cargos
    case CARGOS_ALTERAR                     =   13; //Apenas administradores  e  operadores designados podem criar cargos
    case CARGOS_EXCLUIR                     =   14; //Apenas administradores  e  operadores designados podem excluir cargos
    case CARGOS_CONSULTAR                   =   15; //Apenas administradores  e  operadores designados podem consultar cargos
    
    // Controller ProcessosCargos
    case CARGOS_VINCULAR                    =   16; //Apenas administradores  e  operadores designados podem vincular cargos

    //Controllers CargosExperiencias, CargosEscolaridades, CargosCursos, CargosCriterios
    case CARGOS_CLASSIFICATORIO             =   17; //Apenas administradores e  operadores designados podem criar classificador de cargos
    case CARGOS_CLASSIFICATORIO_ALTERAR     =   18; //Apenas administradores e  operadores designados podem alterar o classificador de cargos
    case CARGOS_CLASSIFICATORIO_EXCLUIR     =   19; //Apenas administradores e  operadores designados podem excluir o classificador de cargos
    case CARGOS_CLASSIFICATORIO_CONSULTAR   =   20; //Apenas administradores e  operadores designados podem consultar o classificador de cargos

    //Controllers CargosDesempateConfig
    case CARGOS_DESEMPATE_CRIAR             =   21; //Apenas administradores e  operadores designados podem criar desempates
    case CARGOS_DESEMPATE_ALTERAR           =   22; //Apenas administradores e  operadores designados podem alterar desempates
    case CARGOS_DESEMPATE_EXCLUIR           =   23; //Apenas administradores e  operadores designados podem excluir desempates
    case CARGOS_DESEMPATE_CONSULTAR         =   24; //Apenas administradores e  operadores designados podem consultar desempates

    //Controller Classificacoes
    case CLASSIFICACAO_DISPARAR             =   25; //Apenas administradores podem disparar classificação de candidatos (método reprocessar)
    case CLASSIFICACAO_DIVULGAR             =   26; //Apenas administradores e  operadores designados divulgar classificação de candidatos
    case CLASSIFICACAO_CONSULTAR            =   27; //todos podem consultar classificação de candidatos

    case CONVOCACAO_DIVULGAR                =   28; //Apenas administradores e  operadores designados divulgar convocação de candidatos

    case CONTRATOS_REGISTRAR                =   29; //Apenas administradores e  operadores designados registrar contratos
    case CONTRATOS_RESCINDIR                =   30; //Apenas administradores e  operadores designados rescindir contratos
    case CONTRATOS_ALTERAR                  =   31; //Apenas administradores e  operadores designados alterar contratos

    case CANDIDATOS_RECURSOS                =   32; //Apenas administradores e  operadores designados solicitar recursos
    case CANDIDATOS_CONSULTAR               =   33; //Apenas administradores e  operadores designados consultar candidatos
    case CANDIDATOS_DESCLASSIFICAR          =   34; //Apenas administradores e  operadores designados desclassificar candidatos

    //Controller Experiencias
    case EXPERIENCIAS_CRIAR                 =   35; //Apenas administradores e  operadores designados criar experiências
    case EXPERIENCIAS_ALTERAR               =   36; //Apenas administradores e  operadores designados alterar experiências
    case EXPERIENCIAS_EXCLUIR               =   37; //Apenas administradores e  operadores designados excluir experiências
    //Controller Escolaridades
    case ESCOLARIDADES_CRIAR                =   38; //Apenas administradores e  operadores designados criar escolaridades
    case ESCOLARIDADES_ALTERAR              =   39; //Apenas administradores e  operadores designados alterar escolaridades
    case ESCOLARIDADES_EXCLUIR              =   40; //Apenas administradores e  operadores designados excluir escolaridades
    //Controller Cursos
    case CURSOS_CRIAR                       =   41; //Apenas administradores e  operadores designados criar Cursos de aperfeiçoamentos
    case CURSOS_ALTERAR                     =   42; //Apenas administradores e  operadores designados alterar Cursos de aperfeiçoamentos
    case CURSOS_EXCLUIR                     =   43; //Apenas administradores e  operadores designados excluir Cursos de aperfeiçoamentos
    //Controller Criterios
    case CRITERIOS_CRIAR                    =   44; //Apenas administradores e  operadores designados criar critérios adicionais de cargos
    case CRITERIOS_ALTERAR                  =   45; //Apenas administradores e  operadores designados alterar critérios adicionais de cargos
    case CRITERIOS_EXCLUIR                  =   46; //Apenas administradores e  operadores designados excluir critérios adicionais de cargos



    /**
     * Configuração única de cada permissão: rótulo, ação e serviço em um só lugar.
     *
     * O match é exaustivo sem default: ao criar um caso novo, inclua a linha
     * correspondente aqui; faltar configuração gera erro imediato em runtime.
     */
    private function config(): array
    {
        return match ($this) {
            self::PROCESSOS_CRIAR                  => ['label' => 'Criar processos seletivos', 'acao' => 'criar', 'servico' => ServicoEnum::Processos],
            self::PROCESSOS_ALTERAR                => ['label' => 'Alterar processos seletivos', 'acao' => 'alterar', 'servico' => ServicoEnum::Processos],
            self::PROCESSOS_EXCLUIR                => ['label' => 'Excluir processos seletivos', 'acao' => 'excluir', 'servico' => ServicoEnum::Processos],
            self::PROCESSOS_PRORROGAR              => ['label' => 'Prorrogar processos seletivos', 'acao' => 'prorrogar', 'servico' => ServicoEnum::Processos],
            self::DOCUMENTOS_ABERTURA              => ['label' => 'Editais de abertura', 'acao' => 'abertura', 'servico' => ServicoEnum::Documentos],
            self::DOCUMENTOS_RETIFICAR             => ['label' => 'Editais de retificação', 'acao' => 'retificar', 'servico' => ServicoEnum::Documentos],
            self::DOCUMENTOS_RESULTADO_PARCIAL     => ['label' => 'Editais de resultado parcial', 'acao' => 'resultado_parcial', 'servico' => ServicoEnum::Documentos],
            self::DOCUMENTOS_HOMOLOGACAO           => ['label' => 'Editais de homologação', 'acao' => 'homologacao', 'servico' => ServicoEnum::Documentos],
            self::DOCUMENTOS_CONVOCAR              => ['label' => 'Editais de convocação', 'acao' => 'convocar', 'servico' => ServicoEnum::Documentos],
            self::DOCUMENTOS_COMUNICADO            => ['label' => 'Comunicados', 'acao' => 'comunicado', 'servico' => ServicoEnum::Documentos],
            self::DOCUMENTOS_REPUBLICACAO          => ['label' => 'Republicação consolidada', 'acao' => 'republicacao', 'servico' => ServicoEnum::Documentos],
            self::CARGOS_CRIAR                     => ['label' => 'Criar cargos', 'acao' => 'criar', 'servico' => ServicoEnum::Cargos],
            self::CARGOS_ALTERAR                   => ['label' => 'Alterar cargos', 'acao' => 'alterar', 'servico' => ServicoEnum::Cargos],
            self::CARGOS_EXCLUIR                   => ['label' => 'Excluir cargos', 'acao' => 'excluir', 'servico' => ServicoEnum::Cargos],
            self::CARGOS_CONSULTAR                 => ['label' => 'Consultar cargos', 'acao' => 'consultar', 'servico' => ServicoEnum::Cargos],
            self::CARGOS_VINCULAR                  => ['label' => 'Vincular cargos a processos', 'acao' => 'vincular', 'servico' => ServicoEnum::VincularCargos],
            self::CARGOS_CLASSIFICATORIO           => ['label' => 'Criar classificador de cargo', 'acao' => 'criar', 'servico' => ServicoEnum::ClassificatorioCargos],
            self::CARGOS_CLASSIFICATORIO_ALTERAR   => ['label' => 'Alterar classificador de cargo', 'acao' => 'alterar', 'servico' => ServicoEnum::ClassificatorioCargos],
            self::CARGOS_CLASSIFICATORIO_EXCLUIR   => ['label' => 'Excluir classificador de cargo', 'acao' => 'excluir', 'servico' => ServicoEnum::ClassificatorioCargos],
            self::CARGOS_CLASSIFICATORIO_CONSULTAR => ['label' => 'Consultar classificador de cargo', 'acao' => 'consultar', 'servico' => ServicoEnum::ClassificatorioCargos],
            self::CARGOS_DESEMPATE_CRIAR           => ['label' => 'Criar critérios de desempate', 'acao' => 'criar', 'servico' => ServicoEnum::DesempateCargos],
            self::CARGOS_DESEMPATE_ALTERAR         => ['label' => 'Alterar critérios de desempate', 'acao' => 'alterar', 'servico' => ServicoEnum::DesempateCargos],
            self::CARGOS_DESEMPATE_EXCLUIR         => ['label' => 'Excluir critérios de desempate', 'acao' => 'excluir', 'servico' => ServicoEnum::DesempateCargos],
            self::CARGOS_DESEMPATE_CONSULTAR       => ['label' => 'Consultar critérios de desempate', 'acao' => 'consultar', 'servico' => ServicoEnum::DesempateCargos],
            self::CLASSIFICACAO_DISPARAR           => ['label' => 'Disparar classificação', 'acao' => 'disparar', 'servico' => ServicoEnum::DispararClassificacao],
            self::CLASSIFICACAO_DIVULGAR           => ['label' => 'Divulgar classificação', 'acao' => 'divulgar', 'servico' => ServicoEnum::Classificacao],
            self::CLASSIFICACAO_CONSULTAR          => ['label' => 'Consultar classificação', 'acao' => 'consultar', 'servico' => ServicoEnum::Classificacao],
            self::CONVOCACAO_DIVULGAR              => ['label' => 'Divulgar convocação', 'acao' => 'divulgar', 'servico' => ServicoEnum::Convocacao],
            self::CONTRATOS_REGISTRAR              => ['label' => 'Registrar contratos', 'acao' => 'registrar', 'servico' => ServicoEnum::Contratos],
            self::CONTRATOS_RESCINDIR              => ['label' => 'Rescindir contratos', 'acao' => 'rescindir', 'servico' => ServicoEnum::Contratos],
            self::CONTRATOS_ALTERAR                => ['label' => 'Alterar contratos', 'acao' => 'alterar', 'servico' => ServicoEnum::Contratos],
            self::CANDIDATOS_RECURSOS              => ['label' => 'Analisar recursos de candidatos', 'acao' => 'recursos', 'servico' => ServicoEnum::Candidatos],
            self::CANDIDATOS_CONSULTAR             => ['label' => 'Consultar candidatos', 'acao' => 'consultar', 'servico' => ServicoEnum::Candidatos],
            self::CANDIDATOS_DESCLASSIFICAR        => ['label' => 'Desclassificar candidatos', 'acao' => 'desclassificar', 'servico' => ServicoEnum::Candidatos],
            self::EXPERIENCIAS_CRIAR               => ['label' => 'Criar experiências', 'acao' => 'criar', 'servico' => ServicoEnum::Experiencias],
            self::EXPERIENCIAS_ALTERAR             => ['label' => 'Alterar experiências', 'acao' => 'alterar', 'servico' => ServicoEnum::Experiencias],
            self::EXPERIENCIAS_EXCLUIR             => ['label' => 'Excluir experiências', 'acao' => 'excluir', 'servico' => ServicoEnum::Experiencias],
            self::ESCOLARIDADES_CRIAR              => ['label' => 'Criar escolaridades', 'acao' => 'criar', 'servico' => ServicoEnum::Escolaridades],
            self::ESCOLARIDADES_ALTERAR            => ['label' => 'Alterar escolaridades', 'acao' => 'alterar', 'servico' => ServicoEnum::Escolaridades],
            self::ESCOLARIDADES_EXCLUIR            => ['label' => 'Excluir escolaridades', 'acao' => 'excluir', 'servico' => ServicoEnum::Escolaridades],
            self::CURSOS_CRIAR                     => ['label' => 'Criar cursos de aperfeiçoamento', 'acao' => 'criar', 'servico' => ServicoEnum::Cursos],
            self::CURSOS_ALTERAR                   => ['label' => 'Alterar cursos de aperfeiçoamento', 'acao' => 'alterar', 'servico' => ServicoEnum::Cursos],
            self::CURSOS_EXCLUIR                   => ['label' => 'Excluir cursos de aperfeiçoamento', 'acao' => 'excluir', 'servico' => ServicoEnum::Cursos],
            self::CRITERIOS_CRIAR                  => ['label' => 'Criar critérios adicionais', 'acao' => 'criar', 'servico' => ServicoEnum::Criterios],
            self::CRITERIOS_ALTERAR                => ['label' => 'Alterar critérios adicionais', 'acao' => 'alterar', 'servico' => ServicoEnum::Criterios],
            self::CRITERIOS_EXCLUIR                => ['label' => 'Excluir critérios adicionais', 'acao' => 'excluir', 'servico' => ServicoEnum::Criterios],
        };
    }

    /**
     * Retorna o rótulo amigável da permissão.
     */
    public function label(): string
    {
        return $this->config()['label'];
    }

    /**
     * Alias sem acentos para identificação da ação.
     */
    public function acao(): string
    {
        return $this->config()['acao'];
    }

    /**
     * Domínio de serviço ao qual a permissão pertence (ServicoEnum).
     *
     * O nome legível do domínio deve coincidir com ds_nome_servico em
     * tb_servicos; a seed e os helpers derivam do mesmo conjunto.
     */
    public function servico(): ServicoEnum
    {
        return $this->config()['servico'];
    }

    /**
     * Lista todas as permissões agrupadas por código de serviço.
     *
     * @return array<string, array<array{value:int,label:string,acao:string}>>
     */
    public static function porServico(): array
    {
        $grupos = [];

        foreach (self::cases() as $case) {
            $grupos[$case->servico()->nome()][] = [
                'value' => $case->value,
                'label' => $case->label(),
                'acao'  => $case->acao(),
            ];
        }

        return $grupos;
    }

    /**
     * Lista simples de opções para uso em selects/checkboxes.
     *
     * @return array<array{value:int,label:string,servico:string}>
     */
    public static function options(): array
    {
        $list = [];

        foreach (self::cases() as $case) {
            $list[] = [
                'value'   => $case->value,
                'label'   => $case->label(),
                'servico' => $case->servico()->nome(),
            ];
        }

        return $list;
    }

    /**
     * Retorna o caso a partir do nome (ex.: 'PROCESSOS_CRIAR').
     */
    public static function tryFromName(string $name): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->name === $name) {
                return $case;
            }
        }

        return null;
    }
}
