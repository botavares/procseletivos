<?php

namespace Tests\Admin\Seed;

use CodeIgniter\Test\CIUnitTestCase;
use App\Enums\Admin\ServicosUsuariosEnum;
use App\Enums\Admin\ServicoEnum;

/**
 * Valida o contrato de derivação do ServicosSeed em relação aos enums.
 *
 * A seed constrói tb_servicos (ds_codigo_servico, ds_nome_servico, ds_grupo)
 * a partir de $permissao->servico() — não há mapa manual duplicado. Logo,
 * se estes pinos passarem, as linhas geradas pela seed são coerentes com o
 * código; só é possível ter drift entre enum e banco com edição manual da
 * tabela em produção (código não deriva mais de duas fontes).
 *
 * @internal
 */
final class ServicosSeedConsistenciaTest extends CIUnitTestCase
{
    public function testCadaPermissaoDerivaDoMesmoServico(): void
    {
        foreach (ServicosUsuariosEnum::cases() as $permissao) {
            $servico = $permissao->servico();

            $this->assertNotSame('', $servico->value);
            $this->assertNotSame('', $servico->nome());
            $this->assertNotSame('', $servico->grupo());
        }
    }

    public function testNomesLegiveisSaoUnicos(): void
    {
        $nomes = array_map(
            static fn (ServicosUsuariosEnum $p): string => $p->servico()->nome(),
            ServicosUsuariosEnum::cases()
        );

        $this->assertCount(15, array_unique($nomes));
    }

    public function testQuinzeTuplasCorrespondemAosCasesDoServicoEnum(): void
    {
        $derivados = [];
        foreach (ServicosUsuariosEnum::cases() as $permissao) {
            $derivados[$permissao->servico()->value] = [
                $permissao->servico()->nome(),
                $permissao->servico()->grupo(),
            ];
        }

        $esperados = [];
        foreach (ServicoEnum::cases() as $servico) {
            $esperados[$servico->value] = [$servico->nome(), $servico->grupo()];
        }

        $this->assertSame($esperados, $derivados);
        $this->assertCount(15, $derivados);
    }

    public function testChavesDaSeedTemMesmaOrdemDoEnum(): void
    {
        // A seed mantém a ordem de primeira aparição dos cases (mesmo
        // comportamento do porServico), garantindo estabilidade na reseed.
        $ordemCases = array_map(
            static fn (ServicosUsuariosEnum $p): string => $p->servico()->nome(),
            ServicosUsuariosEnum::cases()
        );
        $ordemUnica = [];

        foreach ($ordemCases as $nome) {
            if (! isset($ordemUnica[$nome])) {
                $ordemUnica[$nome] = true;
            }
        }

        $this->assertSame(array_keys($ordemUnica), array_keys(ServicosUsuariosEnum::porServico()));
    }
}
