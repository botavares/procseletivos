<?php

declare(strict_types=1);

namespace App\Services\Admin\Contratos;

use App\Enums\Admin\ContratoStatusEnum;
use App\Models\Common\ContratosModel;
use App\Models\Common\SetoresModel;

/**
 * Prepara os dados para o formulário unificado de aditivo e rescisão.
 */
class ContratoAditivoRescisaoFormService
{
    private ContratosModel $contratosModel;
    private SetoresModel $setoresModel;

    public function __construct()
    {
        $this->contratosModel = new ContratosModel();
        $this->setoresModel   = new SetoresModel();
    }

    /**
     * Prepara os dados para o formulário de aditivo/rescisão.
     *
     * @param string $acao 'aditivo' ou 'rescindir'
     */
    public function preparar(int $idContrato, string $acao): array
    {
        $contrato = $this->contratosModel->getDadoContrato($idContrato);

        if (!$contrato) {
            throw new \RuntimeException('Contrato não encontrado.');
        }

        $situacaoAtual = (int) ($contrato->ds_situacao ?? ContratoStatusEnum::ATIVO->value);

        if ($acao === 'aditivo' && $situacaoAtual === ContratoStatusEnum::RESCINDIDO->value) {
            throw new \RuntimeException('Não é possível aditivar um contrato rescindido.');
        }

        if ($acao === 'rescindir' && $situacaoAtual === ContratoStatusEnum::RESCINDIDO->value) {
            throw new \RuntimeException('O contrato já está rescindido.');
        }

        return [
            'acao'     => $acao,
            'contrato' => $contrato,
            'setores'  => $this->setoresModel->findAll(),
            'titulo'   => $acao === 'aditivo' ? 'Registrar Aditivo' : 'Registrar Rescisão',
        ];
    }
}
