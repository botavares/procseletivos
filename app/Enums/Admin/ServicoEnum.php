<?php

declare(strict_types=1);

namespace App\Enums\Admin;

/**
 * Domínios de serviço (tb_servicos) que agrupam as permissões de
 * ServicosUsuariosEnum.
 *
 * O valor (backing) de cada caso é o ds_codigo_servico (slug técnico);
 * nome() mapeia ds_nome_servico e grupo() mapeia ds_grupo. A tabela é
 * populada pelo ServicosSeed derivando destes casos, o que garante
 * sincronia entre enum e banco.
 */
enum ServicoEnum: string
{
    case Processos             = 'processos';
    case Documentos            = 'documentos';
    case Cargos                = 'cargos';
    case VincularCargos        = 'vincular_cargos';
    case ClassificatorioCargos = 'classificatorio_cargos';
    case DesempateCargos       = 'desempate_cargos';
    case DispararClassificacao = 'disparar_classificacao';
    case Classificacao         = 'classificacao';
    case Convocacao            = 'convocacao';
    case Contratos             = 'contratos';
    case Candidatos            = 'candidatos';
    case Experiencias          = 'experiencias';
    case Escolaridades         = 'escolaridades';
    case Cursos                = 'cursos';
    case Criterios             = 'criterios';

    /**
     * Configuração única de cada serviço: nome legível e grupo em um só lugar.
     */
    private function dados(): array
    {
        return match ($this) {
            self::Processos             => ['nome' => 'Processos Seletivos', 'grupo' => 'processo_seletivo'],
            self::Documentos            => ['nome' => 'Documentos de Processos Seletivos', 'grupo' => 'processo_seletivo'],
            self::Cargos                => ['nome' => 'Cargos', 'grupo' => 'cargos'],
            self::VincularCargos        => ['nome' => 'Vincular Cargos', 'grupo' => 'cargos'],
            self::ClassificatorioCargos => ['nome' => 'Classificatório para cargos', 'grupo' => 'cargos'],
            self::DesempateCargos       => ['nome' => 'Desempate para cargos', 'grupo' => 'cargos'],
            self::DispararClassificacao => ['nome' => 'Disparar classificação de candidatos', 'grupo' => 'classificacao'],
            self::Classificacao         => ['nome' => 'Classificação', 'grupo' => 'classificacao'],
            self::Convocacao            => ['nome' => 'Divulgar Convocação', 'grupo' => 'convocacao'],
            self::Contratos             => ['nome' => 'Contratos', 'grupo' => 'contratos'],
            self::Candidatos            => ['nome' => 'Candidatos', 'grupo' => 'candidatos'],
            self::Experiencias          => ['nome' => 'Experiências', 'grupo' => 'experiencias'],
            self::Escolaridades         => ['nome' => 'Escolaridades', 'grupo' => 'escolaridades'],
            self::Cursos                => ['nome' => 'Cursos de aperfeiçoamento', 'grupo' => 'cursos'],
            self::Criterios             => ['nome' => 'Critérios Adicionais de cargos', 'grupo' => 'cargos'],
        };
    }

    /**
     * Nome legível do serviço (deve coincidir com ds_nome_servico em tb_servicos).
     */
    public function nome(): string
    {
        return $this->dados()['nome'];
    }

    /**
     * Grupo lógico do serviço (ds_grupo em tb_servicos).
     */
    public function grupo(): string
    {
        return $this->dados()['grupo'];
    }

    /**
     * Serviços cujas permissões concedem acesso à área de navegação deste serviço.
     */
    public function agregados(): array
    {
        return match ($this) {
            self::Processos => [self::Processos, self::Documentos, self::VincularCargos],
            self::Cargos    => [self::Cargos, self::ClassificatorioCargos, self::DesempateCargos],
            default         => [$this],
        };
    }
}
