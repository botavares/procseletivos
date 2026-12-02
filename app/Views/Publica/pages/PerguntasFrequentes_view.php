<div class="main-content pl-sm-3 mt-0" id="main-content">
    <nav class="br-breadcrumb" aria-label="Breadcrumbs">
        <ol class="crumb-list" role="list">
            <li class="crumb home">
                <a class="br-button circle" href="<?= base_url('Home') ?>">
                    <span class="sr-only">Página inicial</span>
                    <i class="fas fa-home"></i>
                </a>
            </li>
            <li class="crumb" data-active="active">
                <i class="icon fas fa-chevron-right"></i>
                <span tabindex="0" aria-current="page">Perguntas Frequentes (Página Atual)</span>
            </li>
        </ol>
    </nav>

    <section class="bloco-superior bg-silver pdd-5 mrg-bottom-20 chanfrado">
        <h1 class="bold font-blue">Perguntas Frequentes</h1>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="col-md-12">
                <?php if (session()->has('error')) : ?>
                    <div class="porta-mensagem alert alert-danger col-md-12">
                        <ul>
                            <?php foreach (session()->getFlashdata('error') as $valueError) : ?>
                                <li class="text text-white text-center font22"><?= esc($valueError) ?></li>
                            <?php endforeach ?>
                        </ul>
                    </div>
                <?php endif ?>

                <?php if (session()->has('success')) : ?>
                    <div class="porta-mensagem alert alert-success col-md-12">
                        <span class="text text-white text-center bold font22"><?= esc(session()->getFlashdata('success')) ?></span>
                    </div>
                <?php endif ?>
            </div>

            <div class="faq-bloco">
                <div class="faq-temas" role="group" aria-label="Filtrar perguntas por tema">
                    <button type="button" class="faq-tema" data-faq-tipo="todos" aria-pressed="<?= ($tipoAtual === 'todos') ? 'true' : 'false' ?>">Todos</button>
                    <?php foreach ($tipos as $tipo) : ?>
                        <button type="button" class="faq-tema" data-faq-tipo="<?= esc($tipo['value']) ?>" aria-pressed="<?= ($tipoAtual === (string) $tipo['value']) ? 'true' : 'false' ?>"><?= esc($tipo['label']) ?></button>
                    <?php endforeach ?>
                </div>

                <?php if (!empty($dados)) : ?>
                    <div class="faq-grupos">
                        <?php
                        $grupoAtual = null;
                        foreach ($dados as $pergunta):
                            $tipoValor  = (string) ($pergunta->nm_tipo_pergunta ?? 'todos');
                            $tipoLabel  = '';
                            foreach ($tipos as $tipo) {
                                if ((string) $tipo['value'] === $tipoValor) {
                                    $tipoLabel = $tipo['label'];
                                    break;
                                }
                            }

                            if ($grupoAtual !== $tipoLabel):
                                if ($grupoAtual !== null):
                                    echo "</div>";
                                endif;
                                $grupoAtual = $tipoLabel;
                        ?>
                            <div class="faq-grupo-titulo"><?= esc($tipoLabel) ?></div>
                            <div class="faq-acc" data-faq-grupo="<?= esc($tipoValor) ?>">
                        <?php endif ?>
                                <details class="faq-item" data-faq-tipo="<?= esc($tipoValor) ?>">
                                    <summary class="faq-q">
                                        <span><?= esc($pergunta->ds_pergunta ?? '') ?></span>
                                        <span class="faq-icon" aria-hidden="true">⌄</span>
                                    </summary>
                                    <div class="faq-a">
                                        <?= $pergunta->ds_resposta ?? '' ?>
                                    </div>
                                </details>
                        <?php endforeach ?>
                        <?php if ($grupoAtual !== null): ?>
                            </div>
                        <?php endif ?>
                    </div>
                <?php else : ?>
                    <div class="faq-vazio">Nenhuma pergunta frequente cadastrada no momento.</div>
                <?php endif ?>
            </div>

            <div class="area-botoes mb-3 mt-3 centra-horizontal">
                <a class="br-button block secondary mb-3 col-md-6" href="<?= base_url('Home') ?>">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
            </div>
        </div>
    </section>
</div>
