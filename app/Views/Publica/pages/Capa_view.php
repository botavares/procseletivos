<?php use App\Enums\Admin\SituacaoProcessosEnum; ?>
<div class="pagina-processos">

    <!-- ACONTECENDO AGORA -->
    <div class="home-secao-titulo" style="margin-top:6px">
        <h3>Acontecendo agora</h3>
        <span class="linha"></span>
    </div>

    <?php if (!empty($processosSeletivos)) : ?>
        <?php foreach ($processosSeletivos as $processo) : ?>
            <div class="home-hero">
                <div class="home-hero__top">
                    <div>
                        <?php
                        $situacaoAtual = SituacaoProcessosEnum::tryFrom((int) ($processo->nm_id_situacao ?? 0))
                            ?? SituacaoProcessosEnum::INSCRICOES_ABERTAS;

                        $statusClasse = match ($situacaoAtual) {
                            SituacaoProcessosEnum::INSCRICOES_ABERTAS,
                            SituacaoProcessosEnum::AGENDADO              => 'processo-status--aberto',
                            SituacaoProcessosEnum::INSCRICOES_ENCERRADAS => 'processo-status--encerrado',
                            SituacaoProcessosEnum::RESULTADO_PUBLICADO   => 'processo-status--resultado',
                        };

                        $hoje = date('Y-m-d');
                        $permiteInscricao = $situacaoAtual === SituacaoProcessosEnum::INSCRICOES_ABERTAS
                            && !empty($processo->dt_inicio_inscricao)
                            && !empty($processo->dt_fim_inscricao)
                            && $hoje >= $processo->dt_inicio_inscricao
                            && $hoje <= $processo->dt_fim_inscricao;

                        $dataInicioFormatada = !empty($processo->dt_inicio_inscricao)
                            ? date('d/m/Y', strtotime($processo->dt_inicio_inscricao))
                            : '—';
                        $dataFimFormatada = !empty($processo->dt_fim_inscricao)
                            ? date('d/m/Y', strtotime($processo->dt_fim_inscricao))
                            : '—';
                        $textoPeriodoInscricao = $situacaoAtual === SituacaoProcessosEnum::AGENDADO
                            ? "Inscrições iniciam em {$dataInicioFormatada}"
                            : "Inscrições de {$dataInicioFormatada} a {$dataFimFormatada}";
                        ?>
                        <h4><?= esc($processo->ds_nome_secretaria ?? 'SEPLAG') ?> · Processo Seletivo Simplificado nº <?= esc(formatarNumeroEdital(($processo->nm_numero_processo ?? '') . ($processo->nm_ano_processo ?? ''))) ?></h4>
                        <div class="home-hero__meta">
                            <p style="margin:0 0 6px 0;font-size:13px;color:var(--home-texto2);line-height:1.6"><?= esc($processo->ds_cargos ?? 'Não informado') ?></p>
                            <b><?= esc($textoPeriodoInscricao) ?></b>
                        </div>
                    </div>
                    <span class="processo-status <?= esc($statusClasse) ?>"><?= esc($situacaoAtual->label()) ?></span>
                </div>
                <div class="home-hero__acoes">
                    <?php if ($permiteInscricao) : ?>
                        <a href="<?= base_url("Cadastros?processo=" . esc($processo->pk_id_processo, 'url')) ?>" class="home-btn">Inscrever-se</a>
                    <?php endif; ?>
                    <a href="<?= base_url("ProcessosSeletivos/detalhes/{$processo->pk_id_processo}") ?>" class="home-btn home-btn--outline">Ver processo completo →</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else : ?>
        <div class="home-vazio">
            No momento não há processo seletivo em exibição.<br>
            Consulte em Editais os processos vigentes e os encerrados.
        </div>
    <?php endif; ?>

    <div class="home-hero__aviso">
        Seus dados pessoais estarão protegidos nos termos da
        <a href="https://www.planalto.gov.br/ccivil_03/_ato2015-2018/2017/lei/l13460.htm" target="_blank">Lei nº 13.460/2017</a>.
    </div>

    <!-- POR ONDE COMEÇAR -->
    <div class="home-secao-titulo">
        <h3>Por onde começar</h3>
        <span class="linha"></span>
    </div>

    <div class="home-portais">

        <!-- Card 1: Editais -->
        <div class="home-portal">
            <h5>Editais<br>(Processos Seletivos)</h5>
            <p>Todos os processos seletivos, vigentes e encerrados. Cada edital reúne suas retificações, resultados, convocações e contratos.</p>
            <a href="<?= base_url("Editais") ?>" class="home-btn home-btn--outline">Acessar</a>
        </div>

        <!-- Card 2: Lista Pública -->
        <div class="home-portal">
            <h5>Lista Pública<br>de Cadastrados</h5>
            <p>Consulte a classificação e a situação de cada candidato, atualizada pela Gerência de Recursos Humanos.</p>
            <a href="<?= site_url("transparencia") ?>" class="home-btn home-btn--outline">Acessar</a>
        </div>

        <!-- Card 3: Perguntas Frequentes -->
        <div class="home-portal">
            <h5>Perguntas<br>Frequentes</h5>
            <p>Respostas às dúvidas mais comuns sobre inscrição, classificação, convocação e contratação.</p>
            <a href="<?= base_url("PerguntasFrequentes") ?>" class="home-btn home-btn--outline">Acessar</a>
        </div>
    </div>

</div>
