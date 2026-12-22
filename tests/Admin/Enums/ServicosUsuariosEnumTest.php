<?php

namespace Tests\Admin\Enums;

use CodeIgniter\Test\CIUnitTestCase;
use App\Enums\Admin\ServicosUsuariosEnum;
use App\Enums\Admin\ServicoEnum;

/**
 * @internal
 */
final class ServicosUsuariosEnumTest extends CIUnitTestCase
{
    public function testPossuiQuarentaESeisPermissoes(): void
    {
        $this->assertCount(46, ServicosUsuariosEnum::cases());
    }

    /**
     * Valores são apêndice-only: nunca renumerar, apenas acrescentar.
     */
    public function testValoresSaoSequenciaisDeUmAQuarentaESeis(): void
    {
        $valores = array_map(static fn (ServicosUsuariosEnum $p): int => $p->value, ServicosUsuariosEnum::cases());

        $this->assertSame(range(1, 46), $valores);
    }

    public function testTodosOsCasesPossuemConfiguracao(): void
    {
        foreach (ServicosUsuariosEnum::cases() as $permissao) {
            $this->assertNotSame('', $permissao->label(), "label vazio em {$permissao->name}");
            $this->assertNotSame('', $permissao->acao(), "acao vazia em {$permissao->name}");
            $this->assertNotSame('', $permissao->servico()->nome(), "servico vazio em {$permissao->name}");
        }
    }

    public function testServicoRetornaInstanciaDeEnum(): void
    {
        foreach (ServicosUsuariosEnum::cases() as $permissao) {
            $this->assertInstanceOf(ServicoEnum::class, $permissao->servico());
        }
    }

    /**
     * @return array<string, array{0: ServicosUsuariosEnum, 1: ServicoEnum}>
     */
    public static function providerDominioInicial(): array
    {
        return [
            'criar processo'            => [ServicosUsuariosEnum::PROCESSOS_CRIAR, ServicoEnum::Processos],
            'prorrogar processo'        => [ServicosUsuariosEnum::PROCESSOS_PRORROGAR, ServicoEnum::Processos],
            'edital de abertura'        => [ServicosUsuariosEnum::DOCUMENTOS_ABERTURA, ServicoEnum::Documentos],
            'edital de republicação'    => [ServicosUsuariosEnum::DOCUMENTOS_REPUBLICACAO, ServicoEnum::Documentos],
            'criar cargo'               => [ServicosUsuariosEnum::CARGOS_CRIAR, ServicoEnum::Cargos],
            'vincular cargos'           => [ServicosUsuariosEnum::CARGOS_VINCULAR, ServicoEnum::VincularCargos],
            'classificatório'           => [ServicosUsuariosEnum::CARGOS_CLASSIFICATORIO, ServicoEnum::ClassificatorioCargos],
            'alterar desempate'         => [ServicosUsuariosEnum::CARGOS_DESEMPATE_ALTERAR, ServicoEnum::DesempateCargos],
            'disparar classificação'    => [ServicosUsuariosEnum::CLASSIFICACAO_DISPARAR, ServicoEnum::DispararClassificacao],
            'divulgar classificação'    => [ServicosUsuariosEnum::CLASSIFICACAO_DIVULGAR, ServicoEnum::Classificacao],
            'consultar classificação'   => [ServicosUsuariosEnum::CLASSIFICACAO_CONSULTAR, ServicoEnum::Classificacao],
            'divulgar convocação'       => [ServicosUsuariosEnum::CONVOCACAO_DIVULGAR, ServicoEnum::Convocacao],
            'registrar contrato'        => [ServicosUsuariosEnum::CONTRATOS_REGISTRAR, ServicoEnum::Contratos],
            'analisar recursos'         => [ServicosUsuariosEnum::CANDIDATOS_RECURSOS, ServicoEnum::Candidatos],
            'criar experiência'         => [ServicosUsuariosEnum::EXPERIENCIAS_CRIAR, ServicoEnum::Experiencias],
            'criar escolaridade'        => [ServicosUsuariosEnum::ESCOLARIDADES_CRIAR, ServicoEnum::Escolaridades],
            'criar curso'               => [ServicosUsuariosEnum::CURSOS_CRIAR, ServicoEnum::Cursos],
            'excluir critério'          => [ServicosUsuariosEnum::CRITERIOS_EXCLUIR, ServicoEnum::Criterios],
        ];
    }

    /**
     * @dataProvider providerDominioInicial
     */
    public function testMapeamentoDeDominioPorPermissao(ServicosUsuariosEnum $permissao, ServicoEnum $servicoEsperado): void
    {
        $this->assertSame($servicoEsperado, $permissao->servico());
    }

    public function testPorServicoRetornaQuinzeGruposComQuarentaESeisPermissoes(): void
    {
        $grupos = ServicosUsuariosEnum::porServico();

        $this->assertCount(15, $grupos);
        $this->assertSame(46, array_sum(array_map('count', $grupos)));
    }

    public function testPorServicoChavesSaoNomesLegiveis(): void
    {
        $grupos     = ServicosUsuariosEnum::porServico();
        $nomeCargos = ServicoEnum::Cargos->nome();

        $this->assertArrayHasKey($nomeCargos, $grupos);
        $this->assertSame('Excluir critérios adicionais', array_column($grupos[ServicoEnum::Criterios->nome()], 'label')[2]);
    }

    /**
     * B: os itens expõem o valor inteiro (nr_permissao); renomear o case
     * não quebra os vínculos persistidos.
     */
    public function testPorServicoEOsExponhemValorInteiro(): void
    {
        $vistos = [];

        foreach (ServicosUsuariosEnum::porServico() as $itens) {
            foreach ($itens as $item) {
                $this->assertIsInt($item['value']);
                $this->assertSame(ServicosUsuariosEnum::from($item['value'])->value, $item['value']);
                $vistos[$item['value']] = true;
            }
        }

        $this->assertCount(46, $vistos);
    }

    public function testOptionsTemQuarentaESeisItensComFormatoPadronizado(): void
    {
        $opcoes = ServicosUsuariosEnum::options();

        $this->assertCount(46, $opcoes);

        foreach ($opcoes as $opcao) {
            $this->assertArrayHasKey('value', $opcao);
            $this->assertArrayHasKey('label', $opcao);
            $this->assertArrayHasKey('servico', $opcao);
            $this->assertIsInt($opcao['value']);
            $this->assertIsString($opcao['servico']);
            $this->assertNotSame('', $opcao['servico']);
        }
    }

    public function testTryFromNameResolveCaseValido(): void
    {
        $permissao = ServicosUsuariosEnum::tryFromName('CONVOCACAO_DIVULGAR');

        $this->assertNotNull($permissao);
        $this->assertSame(28, $permissao->value);
        $this->assertSame('divulgar', $permissao->acao());
    }

    public function testTryFromNameRetornaNullParaNomeDesconhecido(): void
    {
        $this->assertNull(ServicosUsuariosEnum::tryFromName('NAO_EXISTE'));
        $this->assertNull(ServicosUsuariosEnum::tryFromName(''));
    }
}
