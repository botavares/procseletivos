<?php

declare(strict_types=1);

namespace App\DTOs\Admin;

use DateTimeImmutable;
use InvalidArgumentException;

final class ContratoAditivoDTO
{
    public readonly ?int $id;
    public readonly int $contratoId;
    public readonly ?string $codigoOficial;
    public readonly int $tipo;
    public readonly ?DateTimeImmutable $dataInicio;
    public readonly ?DateTimeImmutable $dataTermino;
    public readonly ?int $setorId;
    public readonly ?string $observacao;

    public function __construct(array $data)
    {
        $this->id          = self::nullableInt($data['pk_id_aditivo'] ?? null);
        $this->contratoId  = self::requiredInt($data['fk_id_contrato'] ?? null, 'fk_id_contrato');
        $this->codigoOficial = self::requiredString($data['ds_codigo_oficial'] ?? null, 'ds_codigo_oficial');
        $this->tipo        = self::requiredIntInList($data['nm_tipo'] ?? null, 'nm_tipo', [1, 2]);
        $this->dataInicio  = self::nullableDate($data['dt_data_inicio'] ?? null);
        $this->dataTermino = self::nullableDate($data['ds_data_termino'] ?? null);
        $this->setorId    = self::nullableInt($data['fk_id_setor'] ?? null);
        $this->observacao = self::nullableString($data['ds_observacao'] ?? null);

        $this->validar();
    }

    public function toArray(): array
    {
        return [
            'pk_id_aditivo'     => $this->id,
            'fk_id_contrato'    => $this->contratoId,
            'ds_codigo_oficial' => $this->codigoOficial,
            'nm_tipo'           => $this->tipo,
            'dt_data_inicio'    => $this->dataInicio?->format('Y-m-d'),
            'ds_data_termino'   => $this->dataTermino?->format('Y-m-d'),
            'fk_id_setor'       => $this->setorId,
            'ds_observacao'     => $this->observacao,
        ];
    }

    public function ehAdicaoDeTempo(): bool
    {
        return $this->tipo === 1;
    }

    public function ehAlteracaoDeLotacao(): bool
    {
        return $this->tipo === 2;
    }

    private function validar(): void
    {
        if ($this->ehAdicaoDeTempo()) {
            if ($this->dataInicio === null || $this->dataTermino === null) {
                throw new InvalidArgumentException('Para aditivo de tempo, as datas de início e término são obrigatórias.');
            }
            if ($this->dataTermino < $this->dataInicio) {
                throw new InvalidArgumentException('A data de término do aditivo deve ser igual ou posterior à data de início.');
            }
        }

        if ($this->ehAlteracaoDeLotacao() && $this->setorId === null) {
            throw new InvalidArgumentException('Para alteração de lotação, o setor deve ser informado.');
        }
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

    private static function requiredIntInList($value, string $field, array $allowed): int
    {
        $intValue = self::requiredInt($value, $field);
        if (!in_array($intValue, $allowed, true)) {
            throw new InvalidArgumentException("O campo {$field} possui um valor inválido.");
        }
        return $intValue;
    }

    private static function nullableInt($value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }
        return (int) $value;
    }

    private static function nullableDate($value): ?DateTimeImmutable
    {
        if ($value === null || $value === '') {
            return null;
        }
        if ($value instanceof DateTimeImmutable) {
            return $value;
        }
        try {
            return new DateTimeImmutable($value);
        } catch (\Throwable $e) {
            throw new InvalidArgumentException('Data inválida fornecida.');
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
