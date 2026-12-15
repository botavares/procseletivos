<?php

declare(strict_types=1);

namespace App\DTOs\Admin;

use DateTimeImmutable;
use InvalidArgumentException;

final class ContratoRescisaoDTO
{
    public readonly ?int $id;
    public readonly int $contratoId;
    public readonly ?string $codigoOficial;
    public readonly DateTimeImmutable $dataRescisao;
    public readonly ?string $observacao;

    public function __construct(array $data)
    {
        $this->id           = self::nullableInt($data['pk_id_rescisao'] ?? null);
        $this->contratoId   = self::requiredInt($data['fk_id_contrato'] ?? null, 'fk_id_contrato');
        $this->codigoOficial = self::requiredString($data['ds_codigo_oficial'] ?? null, 'ds_codigo_oficial');
        $this->dataRescisao = self::requiredDate($data['dt_rescisao'] ?? null, 'dt_rescisao');
        $this->observacao   = self::nullableString($data['ds_observacao'] ?? null);
    }

    public function toArray(): array
    {
        return [
            'pk_id_rescisao'    => $this->id,
            'fk_id_contrato'    => $this->contratoId,
            'ds_codigo_oficial' => $this->codigoOficial,
            'dt_rescisao'       => $this->dataRescisao->format('Y-m-d'),
            'ds_observacao'     => $this->observacao,
        ];
    }

    private static function requiredString($value, string $field): string
    {
        if ($value === null || $value === '') {
            throw new InvalidArgumentException("O campo {$field} é obrigatório.");
        }
        return (string) $value;
    }

    private static function requiredInt($value, string $field): int
    {
        if ($value === null || $value === '' || !is_numeric($value)) {
            throw new InvalidArgumentException("O campo {$field} é obrigatório e deve ser numérico.");
        }
        return (int) $value;
    }

    private static function nullableInt($value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }
        return (int) $value;
    }

    private static function requiredDate($value, string $field): DateTimeImmutable
    {
        if ($value === null || $value === '') {
            throw new InvalidArgumentException("O campo {$field} é obrigatório.");
        }
        if ($value instanceof DateTimeImmutable) {
            return $value;
        }
        try {
            return new DateTimeImmutable($value);
        } catch (\Throwable $e) {
            throw new InvalidArgumentException("Data inválida fornecida no campo {$field}.");
        }
    }

    private static function nullableString($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        return (string) $value;
    }
}
