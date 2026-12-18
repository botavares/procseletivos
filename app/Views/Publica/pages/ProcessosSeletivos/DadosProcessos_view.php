<div class="pagina-processos">

<!------------------------
Breadcrumb 
-------------------------->
<nav aria-label="Breadcrumb" class="pagina-crumb">
    <a href="<?= base_url('/') ?>">Início</a> <span>›</span>
    <a href="<?= base_url('Editais') ?>">Editais (Processos Seletivos)</a> <span>›</span>
    <span aria-current="page">PSS <?= esc($secretaria->sigla ?? '') ?> nº <?= esc($processoNum) ?></span>
    
</nav>

<!------------------------
Header do processo 
-------------------------->
<div class="pagina-header">
    <div class="pagina-secretaria"><?= esc($secretaria->nome ?? ($secretaria->sigla ?? 'Secretaria não informada')) ?></div>
    <div class="pagina-processos-numero">
        <h1>Processo Seletivo Simplificado nº <?= esc($processoNum) ?></h1>
        <span class="processo-status <?= $tagClass ?>"><?= esc($tagLabel) ?></span>
    </div>
    <div class="pagina-objetivo"><?= esc($objetivo) ?></div>
</div>

<!----------------------
Faixa de destaque 
---------------------->
<div class="pagina-faixa">
    <div class="pagina-faixa-destaque">
        <?php if ($situacaoId == \App\Enums\Admin\SituacaoProcessosEnum::INSCRICOES_ABERTAS->value) : ?>
            <b>Inscrições abertas até <?= esc($dataTermino) ?></b>
            Inscreva-se com seu login gov.br. As inscrições seguem até o prazo final.
        <?php elseif ($situacaoId == \App\Enums\Admin\SituacaoProcessosEnum::AGENDADO->value) : ?>
            <b>Agendado — inscrições a partir de <?= esc($dataInicial) ?></b>
            O processo ainda não está aberto para inscrições.
        <?php elseif ($situacaoId == \App\Enums\Admin\SituacaoProcessosEnum::RESULTADO_PUBLICADO->value) : ?>
            <b>Resultado publicado</b>
            Acompanhe o resultado parcial e aguarde a homologação.
        <?php elseif ($situacaoId == \App\Enums\Admin\SituacaoProcessosEnum::VIGENTE->value) : ?>
            <b>Processo vigente — convocações em andamento</b>
            Acompanhe as convocações e a situação dos contratados.
        <?php elseif ($situacaoId == \App\Enums\Admin\SituacaoProcessosEnum::INSCRICOES_ENCERRADAS->value) : ?>
            <b>Inscrições encerradas</b>
            Aguarde a publicação do resultado final e das próximas etapas.
        <?php else : ?>
            <b>Processo encerrado</b>
            Os documentos permanecem publicados para consulta.
        <?php endif; ?>
    </div>
    <?php if (!empty($permiteInscricao)) : ?>
        <a href="<?= base_url('Cadastros?processo=' . esc($idProcesso, 'url')) ?>" class="home-btn">Inscrever-se</a>
    <?php else : ?>
        <a href="#conv" class="home-btn home-btn--outline">Ver convocações</a>
    <?php endif; ?>
</div>

<!-------------------]
     Abas (tabs) 
-------------------->
<div class="pagina-abas" role="tablist">
    <button class="pagina-aba pagina-aba--on" data-tab="processo" role="tab" aria-selected="true">
        <span class="pagina-nome-aba">Processo e cargos</span>
        <span class="pagina-status-aba"><?= count($cargos ?? []) ?> cargo(s) · <?= array_sum(array_column($cargos ?? [], 'nm_vagas')) ?> vaga(s)</span>
    </button>

    <?php
    $abaResultadosTexto = 'Ainda não publicado';
    if (!empty($resultados)) {
        $resultadoVigente = null;
        foreach ($resultados as $r) {
            if ((int) ($r['vigente'] ?? 0) === 1) {
                $resultadoVigente = $r;
                break;
            }
        }
        if (!$resultadoVigente) {
            // Se nenhum marcado como vigente, usa o documento de maior ID (mais recente)
            $resultadoVigente = $resultados[0];
            foreach ($resultados as $r) {
                if ((int) ($r['id'] ?? 0) > (int) ($resultadoVigente['id'] ?? 0)) {
                    $resultadoVigente = $r;
                }
            }
        }
        if (!empty($resultadoVigente['data_publicacao'])) {
            $abaResultadosTexto = match ((int) ($resultadoVigente['tipo_id'] ?? 0)) {
                \App\Enums\Admin\TiposDocumentosEnum::HOMOLOGACAO->value => 'homologado em ' . $resultadoVigente['data_publicacao'],
                \App\Enums\Admin\TiposDocumentosEnum::RESULTADO_PARCIAL->value => 'Parcial em ' . $resultadoVigente['data_publicacao'],
                default => 'Publicado em ' . $resultadoVigente['data_publicacao'],
            };
        } else {
            $abaResultadosTexto = 'Publicado';
        }
    }
    ?>
    <button class="pagina-aba" data-tab="resultados" role="tab" aria-selected="false">
        <span class="pagina-nome-aba">Resultados</span>
        <span class="pagina-status-aba"><?= $abaResultadosTexto ?></span>
    </button>

    <button class="pagina-aba" data-tab="conv" role="tab" aria-selected="false">
        <span class="pagina-nome-aba">Convocações</span>
        <span class="pagina-status-aba"><?= !empty($convocacoes ?? []) ? count($convocacoes) . ' chamamento(s)' : 'Ainda não publicado' ?></span>
    </button>

    <button class="pagina-aba" data-tab="contratos" role="tab" aria-selected="false">
        <span class="pagina-nome-aba">Contratos</span>
        <span class="pagina-status-aba"><?= !empty($contratos ?? []) ? count($contratos) . ' contratado(s)' : 'Ainda não publicado' ?></span>
    </button>

</div>

<!-------------------
Painéis 
---------------------->
<div class="datas-processos datas-processos--on" data-panel="processo" style="margin-top:24px">
    <!-- Prazos -->
    <div class="pagina-prazos">
        <div class="pagina-prazo-card">
            <div class="pagina-datas-nome">Inscrições</div>
            <div class="pagina-datas-desc"><?= esc($dataInicial) ?> a <?= esc($dataTermino) ?></div>
            <div class="pagina-datas-status">
                <?php if ($situacaoId == \App\Enums\Admin\SituacaoProcessosEnum::INSCRICOES_ABERTAS->value) : ?>
                    Inscrições abertas
                <?php elseif ($situacaoId == \App\Enums\Admin\SituacaoProcessosEnum::AGENDADO->value) : ?>
                    Aguardando abertura
                <?php elseif ($situacaoId == \App\Enums\Admin\SituacaoProcessosEnum::INSCRICOES_ENCERRADAS->value) : ?>
                    Encerradas
                <?php else : ?>
                    —
                <?php endif; ?>
            </div>
        </div>
        <div class="pagina-prazo-card">
            <div class="pagina-datas-nome">Resultado final (homologação)</div>
            <div class="pagina-datas-desc"><?= esc($dataHomologacao ?? '') ?></div>
            <div class="pagina-datas-status"><?= esc($dataHomologacao ?? '') ? 'Publicado' : 'Aguardando publicação' ?></div>
        </div>
        <div class="pagina-prazo-card">
            <div class="pagina-datas-nome">Validade do processo</div>
            <div class="pagina-datas-desc"><?= esc($validade) ?></div>
            <div class="pagina-datas-status">A contar da homologação</div>
        </div>
    </div>

    <!-- Edital e retificações -->
    <h4 class="pagina-subtitulo">Edital e retificações</h4>
    <div class="pagina-box" style="padding:4px 18px">
        <?php if (!empty($editaisERetificacoes)) : ?>
            <?php foreach ($editaisERetificacoes as $doc) : ?>
                <div class="pagina-documento">
                    <div>
                        <div class="home-doc__d">
                            <?php if ($doc['tipo_id'] == 1) : ?>
                                <b>Edital nº <?= esc($doc['numero_formatado']) ?></b>
                                <?php if (!empty($doc['data_substituicao'])) : ?>
                                    — Substituído em <?= esc($doc['data_substituicao']) ?> 
                                <?php else : ?>
                                    — versão original
                                <?php endif; ?>
                            <?php else : ?>
                                <b>Retificação <?= esc($doc['data_publicacao'] ?? '') ?></b>
                            <?php endif; ?>
                            <?php if ($doc['vigente']) : ?>
                                <span class="pagina-mini pagina-mini-vigente">VIGENTE</span>
                            <?php endif; ?>
                        </div>
                        <div class="pagina-documento-data">
                            <?php if (!empty($doc['data_publicacao'])) : ?>
                                Publicado em <?= esc($doc['data_publicacao']) ?> - Diário Oficial dos Municípios sob o código oficial: <?= esc($doc['codigo']) ?>
                                <?php if (!empty($doc['link'])) : ?>
                                    <a href="<?= esc($doc['link']) ?>" target="_blank" rel="noopener noreferrer">Ver publicação <i class="fas fa-external-link-alt" aria-hidden="true"></i></a>
                                <?php else : ?>
                                    <a href="<?= url_diario_oficial($doc['codigo']) ?>" target="_blank" rel="noopener noreferrer">Ver publicação <i class="fas fa-external-link-alt" aria-hidden="true"></i></a>
                                <?php endif; ?>
                            <?php else : ?>
                                Diário Oficial dos Municípios sob o código oficial: <?= esc($doc['codigo']) ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if (!empty($doc['arquivo'])) : ?>
                        <?php if ($doc['tipo_id'] == 1) : ?>
                            <a href="<?= site_url('ProcessosSeletivos/obterEdital/original/' . $doc['arquivo']) ?>" class="home-btn home-btn--outline">Ver edital (PDF) ↗</a>
                        <?php else : ?>
                            <a href="<?= site_url('ProcessosSeletivos/obterEdital/retificacoes/' . $doc['arquivo']) ?>" class="home-btn home-btn--outline">Ver retificação (PDF) ↗</a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <div class="pagina-vazia" style="border:0; padding: 20px 0;">Nenhum documento publicado ainda.</div>
        <?php endif; ?>
    </div>

    <!-- Cargos ofertados -->
    <h4 class="pagina-subtitulo" style="margin-top:24px">Cargos ofertados</h4>
    <div class="home-tbl-sc">
        <table class="home-tbl">
            <thead>
                <tr>
                    <th>Cargo</th>
                    <th>Vagas</th>
                    <th>PcD</th>
                    <th>Carga horária</th>
                    <th>Remuneração</th>
                    <th>Requisito</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($cargos)) : ?>
                    <?php foreach ($cargos as $cargo) : ?>
                        <tr>
                            <td data-r="Cargo"><b><?= esc($cargo->ds_nome_cargo ?? 'Não informado') ?></b></td>
                            <td data-r="Vagas"><?= esc($cargo->nm_vagas ?? '—') ?></td>
                            <td data-r="PcD"><?= esc($cargo->nm_vagas_pcd ?? '—') ?></td>
                            <td data-r="Carga horária"><?= esc(trim(($cargo->nm_carga_horaria ?? '') . ' ' . ($cargo->ds_tipo_carga_horaria ?? '')) ?: '—') ?></td>
                            <td data-r="Remuneração"><?= esc($cargo->ds_remuneracao ?? '—') ?></td>
                            <td data-r="Requisito"><?= esc($cargo->ds_requisito_provimento ?? '—') ?></td>
                            <td data-r=""><a href="<?= site_url('transparencia') ?>" class="home-lnk">Ver classificação →</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr><td colspan="7" class="pagina-vazia" style="border:0">Nenhum cargo vinculado a este edital.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="home-nota">"Ver classificação" abre a Lista Pública de Candidatos filtrada por este processo e por este cargo.</div>
</div>

<div class="datas-processos" data-panel="resultados">
    <?php if (!empty($resultados)) : ?>
        <h4 class="pagina-subtitulo">Resultados publicados</h4>
        <div class="pagina-box" style="padding:4px 18px">
            <?php foreach ($resultados as $r) : ?>
                <div class="pagina-documento">
                    <div>
                        <div class="home-doc__d">
                            <b><?= esc($r['tipo']) ?> nº <?= esc($r['numero_formatado']) ?></b>
                            <?php if ($r['vigente']) : ?>
                                <span class="pagina-mini pagina-mini-vigente">VIGENTE</span>
                            <?php endif; ?>
                        </div>
                        <div class="pagina-documento-data">
                            <?php if (!empty($r['data_publicacao'])) : ?>
                                <?php
                                $labelResultado = match ((int) $r['tipo_id']) {
                                    \App\Enums\Admin\TiposDocumentosEnum::HOMOLOGACAO->value => 'homologado em',
                                    \App\Enums\Admin\TiposDocumentosEnum::RESULTADO_PARCIAL->value => 'Parcial em',
                                    default => 'Publicado em',
                                };
                                ?>
                                <?= $labelResultado ?> <?= esc($r['data_publicacao']) ?> - Diário Oficial dos Municípios sob o código oficial: <?= esc($r['codigo']) ?>
                                <?php if (!empty($r['link'])) : ?>
                                    <a href="<?= esc($r['link']) ?>" target="_blank" rel="noopener noreferrer">Ver publicação <i class="fas fa-external-link-alt" aria-hidden="true"></i></a>
                                <?php else : ?>
                                    <a href="<?= url_diario_oficial(esc($r['codigo'])) ?>" target="_blank" rel="noopener noreferrer">Ver publicação <i class="fas fa-external-link-alt" aria-hidden="true"></i></a>
                                <?php endif; ?>
                            <?php else : ?>
                                Diário Oficial dos Municípios sob o código oficial: <?= esc($r['codigo']) ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if (!empty($r['arquivo'])) : ?>
                        <a href="<?= site_url('ProcessosSeletivos/obterEdital/republicacoes/' . $r['arquivo']) ?>" class="home-btn home-btn--outline">Abrir (PDF) ↗</a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div class="pagina-vazia">
            Esta etapa do processo ainda não aconteceu.<br>Quando houver resultado publicado, ele aparece aqui.
        </div>
    <?php endif; ?>
    <h4 class="pagina-subtitulo mt-3">Conferir a própria posição</h4>
    <div class="pagina-box" style="margin-top:12px">
        <div class="box" style="display:flex;justify-content:space-between;align-items:center;gap:18px;flex-wrap:wrap">
    <div style="font-size:12.5px;color:var(--texto2);line-height:1.6">A Lista Pública de Candidatos é atualizada em tempo real e serve para acompanhamento.<br><b>O documento oficial publicado no Diário Oficial prevalece sobre a consulta em tela.</b></div>
    <a href="<?= site_url('transparencia') ?>" class="home-btn home-btn--outline">Ver classificação na Lista Pública →</a>
  </div>
    </div>
</div>

    


<div class="datas-processos" data-panel="conv">
    <?php if (!empty($convocacoes)) : ?>
        <div class="home-guia">
            <h4>Fui convocado. E agora?</h4>
            <div class="home-prz">
                <div><b>48 horas</b> para manifestar interesse na vaga, a contar da convocação</div>
                <div><b>10 dias</b> para apresentar toda a documentação e assinar o contrato</div>
                <div><b>Não cumprir os prazos</b> implica desistência da vaga, e novas convocações são realizadas</div>
            </div>
            <div class="home-docs-adm__titulo">Documentos exigidos na admissão</div>
            <div class="home-docs-adm">
                <ul>
                    <li>Documento de identidade com foto (RG, CNH ou passaporte);</li>
                    <li>CPF;</li>
                    <li>Comprovante de residência;</li>
                    <li>Título de eleitor e comprovante de quitação eleitoral;</li>
                    <li>Certificado de reservista (se aplicável);</li>
                    <li>Certidão de nascimento ou casamento;</li>
                    <li>Certidão negativa de antecedentes criminais;</li>
                    <li>Declaração de não acumulação de cargos;</li>
                    <li>Dados bancários para pagamento;</li>
                    <li>Comprovantes de escolaridade e demais títulos previstos no edital.</li>
                </ul>
            </div>
            <div class="home-conv__acoes">
                <span class="home-btn home-btn--outline">Modelos de declaração e manuais ↗</span>
                <span class="home-lnk">Protocolar documentação ↗</span>
            </div>
        </div>

        <h4 class="pagina-subtitulo">Chamamentos publicados</h4>
        <?php $idx = 0; ?>
        <?php foreach ($convocacoes as $c) : ?>
            <?php $isAtual = ($idx === 0); ?>
            <div class="pagina-box home-conv<?= $isAtual ? ' home-conv--open' : ' home-conv--closed' ?>">
                <div class="home-conv__top">
                    <div class="home-conv__info">
                        <button type="button" class="home-conv__toggle" aria-expanded="<?= $isAtual ? 'true' : 'false' ?>" aria-label="<?= $isAtual ? 'Recolher chamamento' : 'Expandir chamamento' ?>">
                            <i class="fas fa-chevron-down" aria-hidden="true"></i>
                        </button>
                        <div>
                            <h4>Edital de Convocação nº <?= esc($c['n'] ?? '') ?></h4>
                            <div class="home-conv__dt">
                                Publicado em <?= esc($c['dt'] ?? '') ?>
                                <?php if (!empty($c['ed'])) : ?>
                                    · Diário Oficial dos Municípios, edição <?= esc($c['ed']) ?>
                                <?php endif; ?>
                                <?php if (!empty($c['ed']) || !empty($c['link'])) : ?>
                                    · <a href="<?= esc($c['link'] ?: url_diario_oficial($c['ed'])) ?>" target="_blank" rel="noopener noreferrer">ver publicação ↗</a>
                                <?php endif; ?>
                                · <?= (int) ($c['q'] ?? 0) ?> convocado(s)
                            </div>
                        </div>
                    </div>
                    <?php if (!empty($c['arquivo'])) : ?>
                        <a href="<?= site_url('ProcessosSeletivos/obterEdital/republicacoes/' . $c['arquivo']) ?>" class="home-btn home-btn--outline" target="_blank" rel="noopener noreferrer">Abrir edital ↗</a>
                    <?php else : ?>
                        <span class="home-btn home-btn--outline">Abrir edital ↗</span>
                    <?php endif; ?>
                </div>
                <?php if (!empty($c['lista'] ?? [])) : ?>
                    <div class="home-conv__tbl">
                        <div class="home-tbl-sc">
                            <table class="home-tbl">
                                <thead>
                                    <tr>
                                        <th style="width:80px">Class.</th>
                                        <th>Nome</th>
                                        <th style="width:200px">Cargo</th>
                                        <th style="width:130px">Condição</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($c['lista'] as $x) : ?>
                                        <tr>
                                            <td data-r="Classificação"><?= esc($x['c'] ?? '') ?></td>
                                            <td data-r="Nome"><?= esc($x['nm'] ?? '') ?></td>
                                            <td data-r="Cargo"><?= esc($x['cg'] ?? '') ?></td>
                                            <td data-r="Condição">
                                                <span class="home-cond <?= ($x['cd'] ?? '') === 'TITULAR' ? 'home-cond--tit' : 'home-cond--sup' ?>">
                                                    <?= esc($x['cd'] ?? '') ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <?php $idx++; ?>
        <?php endforeach; ?>

        <div class="home-callout">
            <b>Não encontrou seu nome?</b> As convocações seguem uma ordem de prioridade definida em lei: primeiro são chamados os aprovados do concurso público em cadastro de reserva; somente depois entram os classificados deste processo seletivo. Cada convocação chama o número exato de pessoas necessário, respeitando a classificação. Estar bem classificado indica a <b>ordem de chamada</b> — não a garantia de assumir.
        </div>
    <?php else : ?>
        <div class="pagina-vazia">
            Esta etapa do processo ainda não aconteceu.<br>Quando houver convocação publicada, ela aparece aqui.
        </div>
    <?php endif; ?>
</div>

<div class="datas-processos" data-panel="contratos">
    <?php if (!empty($contratos)) : ?>
        <h4 class="pagina-subtitulo">Contratados neste processo seletivo</h4>
        <div class="home-nota" style="margin:0 0 14px">Relação nominal dos contratados por prazo determinado. O instrumento contratual não é publicado: cada registro remete ao extrato publicado no Diário Oficial.</div>
        <div class="home-tbl-sc">
            <table class="home-tbl">
                <thead>
                    <tr>
                        <th>Contrato</th>
                        <th>Nome</th>
                        <th>Cargo</th>
                        <th>Lotação</th>
                        <th>Vigência</th>
                        <th>Situação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($contratos as $c) : ?>
                        <tr>
                            <td data-r="Contrato">
                                <b><?= esc($c['n'] ?? '') ?></b><br>
                                <?php if (!empty($c['codigo'])) : ?>
                                    <a href="<?= url_diario_oficial($c['codigo']) ?>" target="_blank" rel="noopener noreferrer" style="font-size:10.5px">extrato ↗</a>
                                <?php else : ?>
                                    <span style="font-size:10.5px;color:var(--texto2)">sem publicação</span>
                                <?php endif; ?>
                            </td>
                            <td data-r="Nome"><?= esc($c['nm'] ?? '') ?></td>
                            <td data-r="Cargo"><?= esc($c['cg'] ?? '') ?></td>
                            <td data-r="Lotação"><?= esc($c['lt'] ?? '') ?></td>
                            <td data-r="Vigência"><?= esc($c['vg'] ?? '') ?></td>
                            <td data-r="Situação">
                                <span class="processo-status processo-status--<?= esc($c['tag'] ?? 'vigente') ?>"><?= esc($c['sit'] ?? '') ?></span>
                            </td>
                        </tr>
                        <?php if (!empty($c['hist'] ?? [])) : ?>
                            <?php foreach ($c['hist'] as $h) : ?>
                                <tr>
                                    <td colspan="6" style="padding:0 12px 12px">
                                        <div class="home-hist">
                                            <b><?= esc($h['t'] ?? '') ?></b> — <?= esc($h['x'] ?? '') ?>
                                            <?php if (!empty($h['codigo'])) : ?>
                                                · <a href="<?= url_diario_oficial($h['codigo']) ?>" target="_blank" rel="noopener noreferrer">extrato ↗</a>
                                            <?php else : ?>
                                                · <span style="color:var(--texto2)">sem publicação</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="home-nota">
            Não são publicados CPF, endereço, estado civil ou qualquer outro dado de qualificação civil dos contratados. A rescisão publica o fato e a data, não o motivo.
        </div>
    <?php else : ?>
        <div class="pagina-vazia">
            Esta etapa do processo ainda não aconteceu.<br>Quando houver contrato publicado, ele aparece aqui.
        </div>
    <?php endif; ?>
</div>

<!-- Contato -->
<div class="home-contato">
    <b><?= esc($secretaria->responsavel_processo) ?></b>
    <?= '·'.esc($secretaria->rua).', '.esc($secretaria->numero).', '.esc($secretaria->complemento). ' — '.esc($secretaria->bairro).' · '.esc($secretaria->telefone).' · '.esc($secretaria->email).' · '.esc($secretaria->atendimento) ?> 
    
</div>

<script>
/* Tabs simples (sem dependência de framework) */
document.addEventListener('click', function(e) {
    var tab = e.target.closest('.pagina-aba');
    if (tab) {
        var tablist = tab.closest('.pagina-abas');
        var paneId = tab.dataset.tab;

        tablist.querySelectorAll('.pagina-aba').forEach(function(t) {
            t.classList.remove('pagina-aba--on');
            t.setAttribute('aria-selected', 'false');
        });
        tab.classList.add('pagina-aba--on');
        tab.setAttribute('aria-selected', 'true');

        var container = tablist.parentElement;
        container.querySelectorAll('.datas-processos').forEach(function(p) {
            p.classList.remove('datas-processos--on');
        });
        var pane = container.querySelector('.datas-processos[data-panel="' + paneId + '"]');
        if (pane) pane.classList.add('datas-processos--on');
        return;
    }

    var toggle = e.target.closest('.home-conv__toggle');
    if (toggle) {
        var card = toggle.closest('.home-conv');
        var isOpen = card.classList.contains('home-conv--open');
        card.classList.toggle('home-conv--open', !isOpen);
        card.classList.toggle('home-conv--closed', isOpen);
        toggle.setAttribute('aria-expanded', String(!isOpen));
    }
});
</script>

</div>
