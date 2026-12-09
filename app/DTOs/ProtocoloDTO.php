<?php
namespace App\DTOs;
class ProtocoloDTO
{
    public ?int $idCadastrado;
    public ?int $idSecretaria;
    public ?int $idProcesso;
    public ?int $idCargo;
    public string $cpfCadastrado;
    public string $protocolo;
    public string $dataProtocolo;
    public string $horaProtocolo;
    public ?string $ipProtocolo = null;
    public static function fromDados(
        int $idCadastrado,
        ?int $idSecretaria,
        int $idProcesso,
        int $idCargo,
        ?string $cpf = null,
        ?string $protocoloExistente = null,
        ?string $ip = null
    ): self {
        $dto = new self();
        $dto->idCadastrado = $idCadastrado;
        $dto->idSecretaria = $idSecretaria;
        $dto->idProcesso = $idProcesso;
        $dto->idCargo = $idCargo;
        $dto->cpfCadastrado = preg_replace('/[^0-9]/', '', $cpf);
        $dto->protocolo = $protocoloExistente ?? $idSecretaria . $idCargo . $idProcesso . mt_rand(100000, 999999);
        $dto->dataProtocolo = date('Y-m-d');
        $dto->horaProtocolo = date('H:i:s');
        $dto->ipProtocolo = $ip;
        return $dto;
    }
    public function toArray(): array
    {
        return [
            'fk_id_cadastrado' => $this->idCadastrado,
            'fk_id_secretaria' => $this->idSecretaria,
            'fk_id_processo' => $this->idProcesso,
            'fk_id_cargo' => $this->idCargo,
            'ds_cpf_cadastrado' => $this->cpfCadastrado,
            'ds_protocolo' => $this->protocolo,
            'ds_data_protocolo' => $this->dataProtocolo,
            'ds_hora_protocolo' => $this->horaProtocolo,
            'ds_ip_protocolo' => $this->ipProtocolo,
        ];
    }
}