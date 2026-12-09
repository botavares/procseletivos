<?php

declare(strict_types=1);

namespace App\Validation;

use App\Enums\Admin\TiposDocumentosEnum;
use Config\Services;

class ProcessosDocumentosRules
{
    /**
     * Recupera o tipo de documento a partir dos dados repassados pela CI4.
     * Quando a regra é invocada sem parâmetros (ex.: documento_retificado_regra),
     * o framework não envia o array $data. Neste caso, faz fallback no POST
     * da requisição para manter a validação consistente com o formulário.
     */
    private function obterTipoDocumento(array $data): int
    {
        if (isset($data['nm_tipo']) && $data['nm_tipo'] !== '') {
            return (int) $data['nm_tipo'];
        }

        $tipo = Services::request()->getPost('nm_tipo');

        return $tipo !== null && $tipo !== '' ? (int) $tipo : 0;
    }

    /**
     * Verifica se o valor contém apenas números.
     */
    public function apenas_numeros(?string $value = null, ?string $params = null, array $data = []): bool
    {
        if ($value === null || $value === '') {
            return false;
        }
        return ctype_digit($value);
    }

    /**
     * Verifica se o ano é igual ou maior que o ano atual.
     */
    public function ano_atual_ou_futuro(?string $value = null, ?string $params = null, array $data = []): bool
    {
        if ($value === null || $value === '') {
            return false;
        }
        if (!ctype_digit($value)) {
            return false;
        }
        $anoInformado = (int) $value;
        $anoAtual     = (int) date('Y');
        return $anoInformado >= $anoAtual;
    }

    /**
     * Arquivo é obrigatório para EDITAL_ABERTURA, RETIFICACAO e REPUBLICACAO.
     * Deve ser PDF.
     */
    public function arquivo_pdf_condicional(?string $value = null, ?string $params = null, array $data = []): bool
    {
        $tipo = $this->obterTipoDocumento($data);

        $tiposComArquivoObrigatorio = [
            TiposDocumentosEnum::EDITAL_ABERTURA->value,
            TiposDocumentosEnum::RETIFICACAO->value,
            TiposDocumentosEnum::REPUBLICACAO->value,
        ];

        // Se não é um tipo com arquivo obrigatório, o arquivo deve estar vazio
        if (!in_array($tipo, $tiposComArquivoObrigatorio, true)) {
            return $value === null || $value === '';
        }

        // Em alteração, se já existe arquivo atual, não exige novo upload
        $acao = Services::request()->getPost('acao');
        $arquivoAtual = Services::request()->getPost('ds_arquivo_atual');
        if ($acao === 'update' && !empty($arquivoAtual)) {
            return true;
        }

        // Se é um tipo com arquivo obrigatório e o arquivo está vazio, é inválido
        if ($value === null || $value === '') {
            return false;
        }

        // Deve terminar com .pdf
        return strtolower(pathinfo($value, PATHINFO_EXTENSION)) === 'pdf';
    }

    /**
     * Permite qualquer valor inteiro para o campo Versão Vigente.
     * Retificações passam a ser o documento vigente após substituir
     * o edital de abertura, portanto o valor 1 também é válido.
     */
    public function versao_vigente_regra(?string $value = null, ?string $params = null, array $data = []): bool
    {
        return $value === null || $value === '' || ctype_digit($value);
    }

    /**
     * Documento retificado só pode ter valor se o tipo for RETIFICACAO.
     */
    public function documento_retificado_regra(?string $value = null, ?string $params = null, array $data = []): bool
    {
        $tipo = $this->obterTipoDocumento($data);

        if ($tipo !== TiposDocumentosEnum::RETIFICACAO->value) {
            return $value === null || $value === '' || (int) $value === 0;
        }

        return true;
    }
}
