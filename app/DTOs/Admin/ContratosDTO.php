<?php

declare(strict_types=1);

namespace App\DTOs\Admin;

use DateTimeImmutable;
use InvalidArgumentException;

final class ContratosDTO
{
    public readonly ?int $id;
    public readonly int $numeroContrato;
    public readonly int $anoContrato;
    public readonly int $processoId;
    public readonly int $candidatoId;
    public readonly int $cargoId;
    public readonly int $setorId;
    public readonly ?string $codigoOficial;
    public readonly DateTimeImmutable $dataInicio;
    public readonly DateTimeImmutable $dataTermino;
    public readonly int $situacao;
    public readonly ?DateTimeImmutable $createdAt;
    public readonly ?DateTimeImmutable $updatedAt;
    public readonly ?DateTimeImmutable $deletedAt;

    public function __construct(array $data)
    {
        $this->id             = self::nullableInt($data['pk_id_contrato'] ?? null);
        $this->numeroContrato  = self::requiredInt($data['nm_numero_contrato'] ?? null, 'nm_numero_contrato');
        $this->anoContrato     = self::requiredInt($data['nm_ano_contrato'] ?? null, 'nm_ano_contrato');
        $this->processoId      = self::requiredInt($data['fk_id_processo'] ?? null, 'fk_id_processo');
        $this->candidatoId     = self::requiredInt($data['fk_id_candidato'] ?? null, 'fk_id_candidato');
        $this->cargoId         = self::requiredInt($data['fk_id_cargo'] ?? null, 'fk_id_cargo');
        $this->setorId         = self::requiredInt($data['fk_id_setor'] ?? null, 'fk_id_setor');
        $this->codigoOficial   = self::requiredString($data['ds_codigo_oficial'] ?? null, 'ds_codigo_oficial');
        $this->dataInicio      = self::requiredDate($data['dt_data_inicio'] ?? null, 'dt_data_inicio');
        $this->dataTermino     = self::requiredDate($data['dt_data_termino'] ?? null, 'dt_data_termino');
        $this->situacao        = self::requiredInt($data['ds_situacao'] ?? null, 'ds_situacao');
        $this->createdAt       = self::nullableDate($data['created_at'] ?? null);
        $this->updatedAt       = self::nullableDate($data['updated_at'] ?? null);
        $this->deletedAt       = self::nullableDate($data['dt_deletado'] ?? null);
    }

    public function toArray(): array
    {
        return [
            'pk_id_contrato'      => $this->id,
            'nm_numero_contrato'  => $this->numeroContrato,
            'nm_ano_contrato'     => $this->anoContrato,
            'fk_id_processo'      => $this->processoId,
            'fk_id_candidato'     => $this->candidatoId,
            'fk_id_cargo'         => $this->cargoId,
            'fk_id_setor'         => $this->setorId,
            'ds_codigo_oficial'   => $this->codigoOficial,
            'dt_data_inicio'      => $this->dataInicio->format('Y-m-d'),
            'dt_data_termino'     => $this->dataTermino->format('Y-m-d'),
            'ds_situacao'         => $this->situacao,
        ];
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
            throw new InvalidArgumentException("O campo {$field} contém uma data inválida.");
        }
    }

    private static function nullableDate($value): ?DateTimeImmutable
    {
        if ($value === null || $value === '' || $value === '0000-00-00 00:00:00') {
            return null;
        }
        if ($value instanceof DateTimeImmutable) {
            return $value;
        }
        try {
            return new DateTimeImmutable($value);
        } catch (\Throwable $e) {
            return null;
        }
    }
}
