<?php

namespace App\Services\Admin\Candidatos;

use App\Services\Admin\Base\TransactionalTrait;

use App\DTOs\Admin\SituacaoCandidatoDTO;
use App\Enums\SituacaoCandidatosEnum;
use App\Exceptions\Admin\DomainException;
use App\Models\Admin\SituacaoModel;
use App\Models\Common\ProcessosSeletivosModel;
use App\Models\Common\SituacaoProcessosModel;
use CodeIgniter\Database\BaseConnection;

class SituacaoService
{
    use TransactionalTrait;

    public function __construct(
        private readonly SituacaoModel $situacaoModel,
        ?SituacaoProcessosModel $situacaoProcessosModel = null,
        ?ProcessosSeletivosModel $processosModel = null,
        ?BaseConnection $db = null
    ){
        $this->db = $db ?? \Config\Database::connect();
    }

    private function situacaoProcessos(): SituacaoProcessosModel
    {
        return $this->situacaoProcessosModel ?? new SituacaoProcessosModel();
    }

    public function getCandidatoCargoProcesso(
        int $processo,
        int $cargo,
        int $candidato
    ){
        return $this->situacaoModel
            ->getSituacaoCandidatoCargoProcesso(
                $processo,
                $cargo,
                $candidato
            );
    }

    /**
     * Registra a situação do candidato a partir da ferramenta de
     * desclassificação: grava/atualiza/exclui a linha em
     * tb_situacao_candidato e, quando desclassificado, vincula o
     * código oficial do Diário Oficial na situação do processo.
     */
    public function registrarSituacao(SituacaoCandidatoDTO $dto): string
    {
        return $this->transactional(function () use ($dto) {
            $existente = $this->situacaoModel
                ->getSituacaoCandidatoCargoProcesso($dto->idProcesso, $dto->idCargo, $dto->idCandidato);
            $idRegistro = $existente !== null ? (int) ($existente['pk_id_situacao'] ?? 0) : null;

            $dadosCandidato = [
                'fk_id_processo'  => $dto->idProcesso,
                'fk_id_cargo'     => $dto->idCargo,
                'fk_id_candidato' => $dto->idCandidato,
                'nm_id_situacao'  => $dto->nmSituacao,
            ];

            if (! $dto->isDesclassificado()) {
                if ($existente !== null) {
                    $this->situacaoModel->excluir($idRegistro);
                }
                return 'Candidato na situação padrão (Aguardando).';
            }

            if ($existente === null) {
                $this->situacaoModel->salvar($dadosCandidato);
            } else {
                $this->situacaoModel->atualizar($idRegistro, $dadosCandidato);
            }

            $this->salvarCodigoOficial($dto);

            return 'Candidato desclassificado e código oficial da publicação vinculado ao processo.';
        });
    }

    private function salvarCodigoOficial(SituacaoCandidatoDTO $dto): void
    {
        $situacaoProcessos = $this->situacaoProcessos();
        $registro = $situacaoProcessos->porProcesso($dto->idProcesso);

        if ($registro !== null) {
            $situacaoProcessos->update((int) $registro->pk_id_situacao_processo, [
                'ds_codigo_oficial'   => $dto->codigoOficial(),
                'dt_ultima_alteracao' => date('Y-m-d H:i:s'),
            ]);
            return;
        }

        $processo = ($this->processosModel ?? new ProcessosSeletivosModel())->find($dto->idProcesso);
        if ($processo === null) {
            throw new DomainException('Processo seletivo não encontrado.');
        }

        $situacaoProcessos->insert([
            'fk_id_processo'      => $dto->idProcesso,
            'nm_id_situacao'      => (int) ($processo->nm_situacao ?? 0),
            'dt_ultima_alteracao' => date('Y-m-d H:i:s'),
            'ds_codigo_oficial'   => $dto->codigoOficial(),
        ]);
    }

    public function salvar(array $data): int
    {
        return $this->transactional(function () use ($data) {

            return $this->situacaoModel
                ->salvar($data);
        });
    }

    public function atualizar(
        int $id,
        array $data
    ): bool {

        return $this->transactional(function () use ($id, $data) {

            return $this->situacaoModel
                ->atualizar($id, $data);
        });
    }

    public function excluir(int $id): bool
    {
        return $this->transactional(function () use ($id) {

            return $this->situacaoModel
                ->excluir($id);
        });
    }
}