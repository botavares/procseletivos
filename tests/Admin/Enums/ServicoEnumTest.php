<?php

namespace Tests\Admin\Enums;

use CodeIgniter\Test\CIUnitTestCase;
use App\Enums\Admin\ServicoEnum;

/**
 * @internal
 */
final class ServicoEnumTest extends CIUnitTestCase
{
    public function testPossuiQuinzeServicos(): void
    {
        $this->assertCount(15, ServicoEnum::cases());
    }

    public function testSlugsSaoUnicos(): void
    {
        $this->assertCount(15, array_unique(array_map(static fn (ServicoEnum $s): string => $s->value, ServicoEnum::cases())));
    }

    /**
     * @return array<string, array{0: ServicoEnum, 1: string, 2: string}>
     */
    public static function providerNomeEGrupo(): array
    {
        return [
            'processos'                => [ServicoEnum::Processos, 'Processos Seletivos', 'processo_seletivo'],
            'documentos'               => [ServicoEnum::Documentos, 'Documentos de Processos Seletivos', 'processo_seletivo'],
            'cargos'                   => [ServicoEnum::Cargos, 'Cargos', 'cargos'],
            'vincular_cargos'          => [ServicoEnum::VincularCargos, 'Vincular Cargos', 'cargos'],
            'classificatorio_cargos'   => [ServicoEnum::ClassificatorioCargos, 'Classificatório para cargos', 'cargos'],
            'desempate_cargos'         => [ServicoEnum::DesempateCargos, 'Desempate para cargos', 'cargos'],
            'disparar_classificacao'   => [ServicoEnum::DispararClassificacao, 'Disparar classificação de candidatos', 'classificacao'],
            'classificacao'            => [ServicoEnum::Classificacao, 'Classificação', 'classificacao'],
            'convocacao'               => [ServicoEnum::Convocacao, 'Divulgar Convocação', 'convocacao'],
            'contratos'                => [ServicoEnum::Contratos, 'Contratos', 'contratos'],
            'candidatos'               => [ServicoEnum::Candidatos, 'Candidatos', 'candidatos'],
            'experiencias'             => [ServicoEnum::Experiencias, 'Experiências', 'experiencias'],
            'escolaridades'            => [ServicoEnum::Escolaridades, 'Escolaridades', 'escolaridades'],
            'cursos'                   => [ServicoEnum::Cursos, 'Cursos de aperfeiçoamento', 'cursos'],
            'criterios'                => [ServicoEnum::Criterios, 'Critérios Adicionais de cargos', 'cargos'],
        ];
    }

    /**
     * @dataProvider providerNomeEGrupo
     */
    public function testNomeCorrespondeADsNomeServico(ServicoEnum $servico, string $nomeEsperado, string $grupoEsperado): void
    {
        $this->assertSame($nomeEsperado, $servico->nome());
        $this->assertSame($grupoEsperado, $servico->grupo());
    }

    public function testAgregadosDoProcessoIncluemDocumentosEVincular(): void
    {
        $this->assertSame(
            [ServicoEnum::Processos, ServicoEnum::Documentos, ServicoEnum::VincularCargos],
            ServicoEnum::Processos->agregados()
        );
    }

    public function testAgregadosDeCargosNaoIncluemCriterios(): void
    {
        $this->assertSame(
            [ServicoEnum::Cargos, ServicoEnum::ClassificatorioCargos, ServicoEnum::DesempateCargos],
            ServicoEnum::Cargos->agregados()
        );
    }

    public function testAgregadosPadraoContemApenasOServico(): void
    {
        $this->assertSame([ServicoEnum::Criterios], ServicoEnum::Criterios->agregados());
        $this->assertSame([ServicoEnum::Documentos], ServicoEnum::Documentos->agregados());
        $this->assertSame([ServicoEnum::Cursos], ServicoEnum::Cursos->agregados());
    }
}
