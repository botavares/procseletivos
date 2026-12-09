<?php

declare(strict_types=1);

namespace Tests\Admin\Validation;

use App\Validation\ProcessosDocumentosRules;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\URI;
use CodeIgniter\HTTP\UserAgent;
use CodeIgniter\Test\CIUnitTestCase;
use Config\App;
use Config\Services;

/**
 * @internal
 */
final class ProcessosDocumentosRulesTest extends CIUnitTestCase
{
    private ProcessosDocumentosRules $rules;

    protected function setUp(): void
    {
        parent::setUp();
        $this->rules = new ProcessosDocumentosRules();
    }

    public function testApenasNumerosAceitaDigitos(): void
    {
        $this->assertTrue($this->rules->apenas_numeros('12345'));
    }

    public function testApenasNumerosRejeitaLetras(): void
    {
        $this->assertFalse($this->rules->apenas_numeros('123a'));
    }

    public function testApenasNumerosRejeitaVazio(): void
    {
        $this->assertFalse($this->rules->apenas_numeros(''));
        $this->assertFalse($this->rules->apenas_numeros(null));
    }

    public function testAnoAtualOuFuturoAceitaAnoAtual(): void
    {
        $this->assertTrue($this->rules->ano_atual_ou_futuro((string) date('Y')));
    }

    public function testAnoAtualOuFuturoAceitaAnoFuturo(): void
    {
        $this->assertTrue($this->rules->ano_atual_ou_futuro((string) (date('Y') + 1)));
    }

    public function testAnoAtualOuFuturoRejeitaAnoPassado(): void
    {
        $this->assertFalse($this->rules->ano_atual_ou_futuro((string) (date('Y') - 1)));
    }

    public function testArquivoPdfCondicionalAceitaPdfParaEditalAbertura(): void
    {
        $data = ['nm_tipo' => '1'];
        $this->assertTrue($this->rules->arquivo_pdf_condicional('doc.pdf', null, $data));
    }

    public function testArquivoPdfCondicionalRejeitaDocParaEditalAbertura(): void
    {
        $data = ['nm_tipo' => '1'];
        $this->assertFalse($this->rules->arquivo_pdf_condicional('doc.docx', null, $data));
    }

    public function testArquivoPdfCondicionalRejeitaPdfParaResultadoParcial(): void
    {
        $data = ['nm_tipo' => '3'];
        $this->assertFalse($this->rules->arquivo_pdf_condicional('doc.pdf', null, $data));
    }

    public function testArquivoPdfCondicionalAceitaVazioParaResultadoParcial(): void
    {
        $data = ['nm_tipo' => '3'];
        $this->assertTrue($this->rules->arquivo_pdf_condicional('', null, $data));
    }

    public function testArquivoPdfCondicionalAceitaPdfParaRepublicacao(): void
    {
        $data = ['nm_tipo' => '7'];
        $this->assertTrue($this->rules->arquivo_pdf_condicional('doc.pdf', null, $data));
    }

    public function testArquivoPdfCondicionalRejeitaVazioParaRepublicacao(): void
    {
        $data = ['nm_tipo' => '7'];
        $this->assertFalse($this->rules->arquivo_pdf_condicional('', null, $data));
    }

    public function testArquivoPdfCondicionalAceitaPdfParaRetificacao(): void
    {
        $data = ['nm_tipo' => '2'];
        $this->assertTrue($this->rules->arquivo_pdf_condicional('doc.pdf', null, $data));
    }

    public function testArquivoPdfCondicionalRejeitaVazioParaRetificacao(): void
    {
        $data = ['nm_tipo' => '2'];
        $this->assertFalse($this->rules->arquivo_pdf_condicional('', null, $data));
    }

    public function testArquivoPdfCondicionalRejeitaArquivoParaComunicado(): void
    {
        $data = ['nm_tipo' => '6'];
        $this->assertFalse($this->rules->arquivo_pdf_condicional('doc.pdf', null, $data));
    }

    public function testArquivoPdfCondicionalAceitaVazioParaComunicado(): void
    {
        $data = ['nm_tipo' => '6'];
        $this->assertTrue($this->rules->arquivo_pdf_condicional('', null, $data));
    }

    public function testVersaoVigenteRegraAceitaValorParaRetificacao(): void
    {
        $data = ['nm_tipo' => '2'];
        $this->assertTrue($this->rules->versao_vigente_regra('1', null, $data));
    }

    public function testVersaoVigenteRegraAceitaZeroParaRetificacao(): void
    {
        $data = ['nm_tipo' => '2'];
        $this->assertTrue($this->rules->versao_vigente_regra('0', null, $data));
    }

    public function testVersaoVigenteRegraAceitaValorParaOutroTipo(): void
    {
        $data = ['nm_tipo' => '1'];
        $this->assertTrue($this->rules->versao_vigente_regra('5', null, $data));
    }

    public function testDocumentoRetificadoRegraRejeitaValorParaNaoRetificacao(): void
    {
        $data = ['nm_tipo' => '1'];
        $this->assertFalse($this->rules->documento_retificado_regra('5', null, $data));
    }

    public function testDocumentoRetificadoRegraAceitaZeroParaNaoRetificacao(): void
    {
        $data = ['nm_tipo' => '1'];
        $this->assertTrue($this->rules->documento_retificado_regra('0', null, $data));
    }

    public function testDocumentoRetificadoRegraAceitaValorParaRetificacao(): void
    {
        $data = ['nm_tipo' => '2'];
        $this->assertTrue($this->rules->documento_retificado_regra('5', null, $data));
    }

    public function testDocumentoRetificadoRegraUsaRequestQuandoDataVazio(): void
    {
        $request = new IncomingRequest(new App(), new URI('http://example.com'), 'php://input', new UserAgent());
        $request->setMethod('POST');
        $request->setGlobal('post', ['nm_tipo' => '2']);
        Services::injectMock('request', $request);

        // Sem $data a regra faz fallback no request POST
        $this->assertTrue($this->rules->documento_retificado_regra('5', null, []));
    }

    public function testVersaoVigenteRegraUsaRequestQuandoDataVazio(): void
    {
        $request = new IncomingRequest(new App(), new URI('http://example.com'), 'php://input', new UserAgent());
        $request->setMethod('POST');
        $request->setGlobal('post', ['nm_tipo' => '2']);
        Services::injectMock('request', $request);

        $this->assertTrue($this->rules->versao_vigente_regra('0', null, []));
    }

    public function testArquivoPdfCondicionalUsaRequestQuandoDataVazio(): void
    {
        $request = new IncomingRequest(new App(), new URI('http://example.com'), 'php://input', new UserAgent());
        $request->setMethod('POST');
        $request->setGlobal('post', ['nm_tipo' => '2']);
        Services::injectMock('request', $request);

        $this->assertTrue($this->rules->arquivo_pdf_condicional('doc.pdf', null, []));
    }

    public function testArquivoPdfCondicionalAceitaVazioNoUpdateComArquivoAtual(): void
    {
        $request = new IncomingRequest(new App(), new URI('http://example.com'), 'php://input', new UserAgent());
        $request->setMethod('POST');
        $request->setGlobal('post', [
            'nm_tipo' => '1',
            'acao' => 'update',
            'ds_arquivo_atual' => 'edital_atual.pdf',
        ]);
        Services::injectMock('request', $request);

        $this->assertTrue($this->rules->arquivo_pdf_condicional('', null, []));
    }

    public function testArquivoPdfCondicionalRejeitaVazioNoUpdateSemArquivoAtual(): void
    {
        $request = new IncomingRequest(new App(), new URI('http://example.com'), 'php://input', new UserAgent());
        $request->setMethod('POST');
        $request->setGlobal('post', [
            'nm_tipo' => '1',
            'acao' => 'update',
        ]);
        Services::injectMock('request', $request);

        $this->assertFalse($this->rules->arquivo_pdf_condicional('', null, []));
    }

    public function testArquivoPdfCondicionalRejeitaVazioNoCreate(): void
    {
        $request = new IncomingRequest(new App(), new URI('http://example.com'), 'php://input', new UserAgent());
        $request->setMethod('POST');
        $request->setGlobal('post', [
            'nm_tipo' => '1',
            'acao' => 'create',
        ]);
        Services::injectMock('request', $request);

        $this->assertFalse($this->rules->arquivo_pdf_condicional('', null, []));
    }
}
