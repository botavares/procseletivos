<?php

declare(strict_types=1);

namespace App\Services\Admin\Classificacao;

use App\Models\Admin\UsuarioModel;
use App\Models\Admin\LogsModel;
use App\Models\Common\ProcessosSeletivosModel;


/**
 * Servico responsavel pelo disparo controlado de classificacao.
 *
 * - Verifica se o usuario e administrador.
 * - Aciona o reprocessamento da classificacao (sem alterar a situacao do processo).
 * - Registra log da acao em tb_logs.
 *
 * A alteracao da situacao do processo (RESULTADO_PUBLICADO / VIGENTE) passa a ser
 * responsabilidade do registro do documento oficial em ProcessosDocumentosService.
 */
class DisparoClassificacaoService
{
    protected ProcessosSeletivosModel $processosModel;

    public function __construct(
        protected ?UsuarioModel $usuarioModel = null,
        protected ?LogsModel $logsModel = null,
        protected ?ClassificacaoService $classificacaoService = null,
        ?ProcessosSeletivosModel $processosModel = null,
    ) {
        $this->usuarioModel         ??= new UsuarioModel();
        $this->logsModel            ??= new LogsModel();
        $this->classificacaoService ??= service('classificacaoService');
        $this->processosModel        = $processosModel ?? new ProcessosSeletivosModel();
    }

    /**
     * Dispara a classificacao para um processo/cargo especifico.
     *
     * @param int    $processo   ID do processo seletivo.
     * @param int    $cargo      ID do cargo.
     * @param string $tipo       Tipo de classificacao: 'preliminar' ou 'homologacao'.
     * @param int    $usuarioId  ID do usuario logado.
     *
     * @throws RuntimeException quando o usuario nao e administrador ou o tipo e invalido.
     */
    public function disparar(int $processo, int $cargo, string $tipo, int $usuarioId): void
    {
        if (!in_array($tipo, ['preliminar', 'homologacao'], true)) {
            throw new \RuntimeException('Tipo de classificação invalido. Use preliminar ou homologação.');
        }

        $usuario = $this->usuarioModel->find($usuarioId);
        if (!$usuario || (string) $usuario->ds_administrador !== '1') {
            throw new \RuntimeException('Apenas administradores podem disparar a classificação.');
        }

        if ($this->estaEmPeriodoDeInscricao($processo)) {
            throw new \RuntimeException('Não é permitido disparar classificação enquanto o processo estiver em período de inscrição.');
        }

        $this->classificacaoService->reprocessar($processo, $cargo, null, $tipo);

        $this->registrarLog(
            $processo,
            $cargo,
            $tipo,
            $usuarioId,
            (string) ($usuario->ds_nome_user ?? 'ADMINISTRADOR')
        );
    }

    /**
     * Verifica se o processo seletivo esta dentro do periodo de inscricao.
     */
    private function estaEmPeriodoDeInscricao(int $processoId): bool
    {
        $processo = $this->processosModel->find($processoId);
        if (!$processo) {
            return false;
        }

        $inicio = $processo->dt_inicio_inscricao ?? null;
        $fim    = $processo->dt_fim_inscricao ?? null;

        if (empty($inicio) || empty($fim)) {
            return false;
        }

        $hoje = date('Y-m-d');

        return $hoje >= $inicio && $hoje <= $fim;
    }

    /**
     * Registra log da acao de disparo de classificação.
     */
    private function registrarLog(
        int $processo,
        int $cargo,
        string $tipo,
        int $usuarioId,
        string $nomeUsuario
    ): void {
        $labelTipo = $tipo === 'preliminar' ? 'PRELIMINAR' : 'HOMOLOGACAO';

        $this->logsModel->insert([
            'id_usuario'  => $usuarioId,
            'ds_usuario'  => $nomeUsuario,
            'ds_acao'     => 'DISPARO DE CLASSIFICAÇÃO',
            'ds_tabela'   => 'tb_situacao_processos',
            'ds_mensagem' => "Classificação {$labelTipo} disparada para o processo {$processo} e cargo {$cargo}.",
            'ds_data'     => date('Y-m-d'),
            'ds_hora'     => date('H:i:s'),
        ]);
    }
}
