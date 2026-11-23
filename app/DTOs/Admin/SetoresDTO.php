<?php

declare(strict_types=1);

namespace App\DTOs\Admin;

/**
 * DTO para transporte de dados de setores no painel administrativo.
 */
class SetoresDTO
{
    public function __construct(
        public ?int $pkIdSetor = null,
        public int $fkIdSecretaria = 0,
        public string $dsNomeSetor = '',
        public string $dsRua = '',
        public string $dsNumero = '',
        public string $dsComplemento = '',
        public string $dsBairro = '',
        public string $dsTelefone = '',
        public string $dsEmail = '',
        public string $dsTextoAtendimento = '',
    ) {}

    /**
     * Cria um DTO a partir de um array vindo do formulário.
     *
     * @param array<string, mixed> $dados
     */
    public static function fromArray(array $dados): self
    {
        return new self(
            pkIdSetor: isset($dados['pk_id_setor']) ? (int) $dados['pk_id_setor'] : null,
            fkIdSecretaria: (int) ($dados['fk_id_secretaria'] ?? $dados['pk_id_secretaria'] ?? 0),
            dsNomeSetor: (string) ($dados['ds_nome_setor'] ?? ''),
            dsRua: (string) ($dados['ds_rua'] ?? ''),
            dsNumero: (string) ($dados['ds_numero'] ?? ''),
            dsComplemento: (string) ($dados['ds_complemento'] ?? ''),
            dsBairro: (string) ($dados['ds_bairro'] ?? ''),
            dsTelefone: (string) ($dados['ds_telefone'] ?? ''),
            dsEmail: (string) ($dados['ds_email'] ?? ''),
            dsTextoAtendimento: (string) ($dados['ds_texto_atendimento'] ?? ''),
        );
    }

    /**
     * Retorna os dados prontos para inserção/atualização no Model.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $dados = [
            'fk_id_secretaria'   => $this->fkIdSecretaria,
            'ds_nome_setor'      => $this->dsNomeSetor,
            'ds_rua'             => $this->dsRua,
            'ds_numero'          => $this->dsNumero,
            'ds_complemento'     => $this->dsComplemento,
            'ds_bairro'          => $this->dsBairro,
            'ds_telefone'        => preg_replace('/\D/', '', $this->dsTelefone),
            'ds_email'           => $this->dsEmail,
            'ds_texto_atendimento' => $this->dsTextoAtendimento,
        ];

        if ($this->pkIdSetor !== null) {
            $dados['pk_id_setor'] = $this->pkIdSetor;
        }

        return $dados;
    }
}
