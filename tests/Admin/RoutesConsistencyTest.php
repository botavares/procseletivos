<?php

namespace Tests\Admin;

use CodeIgniter\Test\CIUnitTestCase;
use PHPUnit\Framework\Attributes\CoversNothing;

#[CoversNothing]
class RoutesConsistencyTest extends CIUnitTestCase
{
    private array $rotasValidas = [];

    protected function setUp(): void
    {
        parent::setUp();

        $output = shell_exec('cd ' . escapeshellarg(ROOTPATH) . ' && php spark routes 2>&1');
        if (!$output) {
            $this->markTestSkipped('Não foi possível obter a listagem de rotas via spark.');
        }

        foreach (explode("\n", (string) $output) as $line) {
            if (str_contains($line, '|') === false
                || str_contains($line, 'Handler')
                || str_contains($line, 'Method')) {
                continue;
            }

            $cols = array_map('trim', explode('|', $line));
            if (count($cols) < 5) {
                continue;
            }

            $handler = ltrim($cols[4], '\\');
            $parts   = explode('::', $handler, 2);
            if (count($parts) !== 2) {
                continue;
            }

            $this->rotasValidas[] = [
                'rota'    => $cols[1],
                'classe'  => $parts[0],
                'metodo'  => explode('/', $parts[1])[0],
            ];
        }
    }

    public function testTodasRotasApontamParaArquivoExistente(): void
    {
        $this->assertNotEmpty($this->rotasValidas, 'Nenhuma rota com handler foi encontrada.');

        $problemas = [];
        foreach ($this->rotasValidas as $rota) {
            $arquivo = ROOTPATH . str_replace('\\', '/', $rota['classe']) . '.php';
            if (! file_exists($arquivo)) {
                $problemas[] = "{$rota['rota']} => {$rota['classe']} (arquivo inexistente)";
            }
        }

        $this->assertEmpty($problemas, "Rotas com arquivos inexistentes:\n" . implode("\n", $problemas));
    }

    public function testTodasRotasApontamParaMetodoExistente(): void
    {
        $this->assertNotEmpty($this->rotasValidas, 'Nenhuma rota com handler foi encontrada.');

        $conteudos = [];
        $problemas = [];
        foreach ($this->rotasValidas as $rota) {
            $arquivo = ROOTPATH . str_replace('\\', '/', $rota['classe']) . '.php';
            if (! file_exists($arquivo)) {
                continue;
            }

            $conteudos[$arquivo] ??= file_get_contents($arquivo);

            $padrao = '/(?:public\s+)?function\s+' . preg_quote($rota['metodo'], '/') . '\s*\(/';
            if (! preg_match($padrao, $conteudos[$arquivo])) {
                $problemas[] = "{$rota['rota']} => {$rota['classe']}::{$rota['metodo']} (método inexistente)";
            }
        }

        $this->assertEmpty($problemas, "Rotas com métodos inexistentes:\n" . implode("\n", $problemas));
    }
}
