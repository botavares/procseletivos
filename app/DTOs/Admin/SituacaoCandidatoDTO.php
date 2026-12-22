<?php

declare(strict_types=1);

namespace App\DTOs\Admin;

use App\Enums\SituacaoCandidatosEnum;

readonly class SituacaoCandidatoDTO
{
    public function __construct(
        public ?int $idSituacao,
        public int $idProcesso,
        public int $idCargo,
        public int $idCandidato,
        public int $nmSituacao,
        public ?string $dsCodigoOficial,
    ) {
        if ($this->idProcesso <= 0) {
            throw new \InvalidArgumentException('O processo seletivo é obrigatório para registrar a situação.');
        }

        if ($this->idCargo <= 0) {
            throw new \InvalidArgumentException('O cargo vinculado é obrigatório para registrar a situação.');
        }

        if ($this->idCandidato <= 0) {
            throw new \InvalidArgumentException('O candidato é obrigatório para registrar a situação.');
        }

        if (! in_array($this->nmSituacao, [
            SituacaoCandidatosEnum::AGUARDANDO->value,
            SituacaoCandidatosEnum::DESCLASSIFICADO->value,
        ], true)) {
            throw new \InvalidArgumentException('Situação não permitida nesta ferramenta. Convocação e contratação possuem ferramentas próprias.');
        }

        if ($this->nmSituacao === SituacaoCandidatosEnum::DESCLASSIFICADO->value
            && ($this->dsCodigoOficial === null || trim($this->dsCodigoOficial) === '')
        ) {
            throw new \InvalidArgumentException('O código oficial do Diário Oficial é obrigatório para desclassificar o candidato.');
        }
    }

    public static function fromArray(array $data): self
    {
        return new self(
            idSituacao: isset($data['pk_id_situacao']) ? (int) $data['pk_id_situacao'] : null,
            idProcesso: (int) ($data['fk_id_processo'] ?? 0),
            idCargo: (int) ($data['fk_id_cargo'] ?? 0),
            idCandidato: (int) ($data['fk_id_candidato'] ?? 0),
            nmSituacao: (int) ($data['nm_id_situacao'] ?? 0),
            dsCodigoOficial: isset($data['ds_codigo_oficial'])
                ? (trim((string) $data['ds_codigo_oficial']) !== '' ? trim((string) $data['ds_codigo_oficial']) : null)
                : null,
        );
    }

    public function toArray(): array
    {
        return [
            'pk_id_situacao'  => $this->idSituacao,
            'fk_id_processo'  => $this->idProcesso,
            'fk_id_cargo'     => $this->idCargo,
            'fk_id_candidato' => $this->idCandidato,
            'nm_id_situacao'  => $this->nmSituacao,
        ];
    }

    public function isDesclassificado(): bool
    {
        return $this->nmSituacao === SituacaoCandidatosEnum::DESCLASSIFICADO->value;
    }

    public function codigoOficial(): ?string
    {
        return ($this->dsCodigoOficial !== null && trim($this->dsCodigoOficial) !== '')
            ? trim($this->dsCodigoOficial)
            : null;
    }
}
