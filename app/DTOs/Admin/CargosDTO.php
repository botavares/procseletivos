<?php

declare(strict_types=1);

namespace App\DTOs\Admin;

class CargosDTO
{
    public function __construct(
        public readonly ?int $pkIdCargo,
        public readonly int $fkIdSecretaria,
        public readonly string $dsNomeCargo,
        public readonly int $nmCargaHoraria,
        public readonly int $nmTipoCargaHoraria,
        public readonly string $dsNivel,
    ) {}

    /**
     * Cria uma instância a partir de um array (ex: $_POST).
     */
    public static function fromArray(array $data): self
    {
        return new self(
            pkIdCargo: isset($data['pk_id_cargo']) && $data['pk_id_cargo'] !== '' ? (int) $data['pk_id_cargo'] : null,
            fkIdSecretaria: (int) $data['fk_id_secretaria'],
            dsNomeCargo: (string) $data['ds_nome_cargo'],
            nmCargaHoraria: (int) $data['nm_carga_horaria'],
            nmTipoCargaHoraria: (int) $data['nm_tipo_carga_horaria'],
            dsNivel: (string) $data['ds_nivel'],
        );
    }

    /**
     * Converte o DTO para um array compatível com o Model.
     */
    public function toArray(): array
    {
        $data = [
            'fk_id_secretaria'      => $this->fkIdSecretaria,
            'ds_nome_cargo'         => $this->dsNomeCargo,
            'nm_carga_horaria'      => $this->nmCargaHoraria,
            'nm_tipo_carga_horaria' => $this->nmTipoCargaHoraria,
            'ds_nivel'              => $this->dsNivel,
        ];

        if ($this->pkIdCargo !== null) {
            $data['pk_id_cargo'] = $this->pkIdCargo;
        }

        return $data;
    }
}
