<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><?php echo esc($titulo) ?></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url_adm('Dashboard') ?>">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url_adm('Recursos/listar/' . $edital . '/' . $cargo) ?>">Recursos</a></li>
                        <li class="breadcrumb-item active">Aplicação de Recurso</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content pb-4">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-md-12">

                    <!-- VOLTAR -->
                    <div class="mb-2">
                        <a href="<?php echo base_url_adm('Candidatos/exibirDados/' . $dadosRecursos['idProcesso'] . '/' . $dadosRecursos['idCargo'] . '/' . $dadosRecursos['idCandidato']); ?>"
                           class="btn btn-warning btn-sm">
                            <i class="fas fa-arrow-left mr-1"></i> Voltar
                        </a>
                    </div>

                    <!-- MENSAGENS -->
                    <?php if(session()->has('error')): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach(session()->getFlashdata('error') as $valueError): ?>
                                    <li><?php echo esc($valueError); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if(session()->has('success')): ?>
                        <div class="alert alert-success">
                            <?php echo esc(session()->getFlashdata('success')); ?>
                        </div>
                    <?php endif; ?>

                    <?php
                        $cand          = $dadosRecursos['candidato'] ?? null;
                        $nomeCandidato = $cand->ds_nome ?? '';
                        $partesNome    = preg_split('/\s+/', trim($nomeCandidato));
                        $primeiroNome  = $partesNome[0] ?? '';
                        $ultimoNome    = $partesNome[count($partesNome) - 1] ?? '';
                        $iniciais      = strtoupper(mb_substr($primeiroNome, 0, 1) . mb_substr($ultimoNome, 0, 1));
                        if ($iniciais === '') {
                            $iniciais = 'NA';
                        }
                    ?>

                    <form method="POST" action="<?php echo base_url_adm('Recursos/registrar') ?>" enctype="multipart/form-data"
                          data-confirm-submit="Confirma o registro do recurso para este candidato?">

                        <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                        <input type="hidden" name="recurso-aberto" value="true">
                        <input type="hidden" name="action" value="<?= $acao ?>">
                        <input type="hidden" name="pk_id_processo" value="<?= $edital ?>">
                        <input type="hidden" name="pk_id_cargo" value="<?= $cargo ?>">
                        <input type="hidden" name="pk_id_candidato" value="<?= $dadosRecursos['candidato']->pk_id_cadastrado ?>">
                        <input type="hidden" name="ds_nome" value="<?= esc($dadosRecursos['candidato']->ds_nome) ?>">

                        <!-- PAINEL DO CANDIDATO -->
                        <div class="card card-outline card-info mb-3">
                            <div class="card-body py-3">
                                <div class="d-flex align-items-center flex-wrap">
                                    <div class="rounded-circle bg-info text-white d-flex justify-content-center align-items-center font-weight-bold shadow-sm mr-3"
                                         style="width:64px;height:64px;font-size:1.5rem;flex:0 0 64px;">
                                        <?php echo esc($iniciais) ?>
                                    </div>
                                    <div class="mr-auto">
                                        <h5 class="mb-1 font-weight-bold text-dark mb-0">
                                            <?php echo esc(strtoupper($nomeCandidato)) ?>
                                        </h5>
                                        <div class="small text-muted mt-1">
                                            <?php if (!empty($cand->ds_cpf)): ?>
                                                <span class="mr-3"><i class="fas fa-id-card mr-1"></i><?php echo mask($cand->ds_cpf, '###.###.###-##') ?></span>
                                            <?php endif; ?>
                                            <?php if (!empty($cand->ds_nascimento)): ?>
                                                <span class="mr-3"><i class="far fa-calendar mr-1"></i><?php echo date('d/m/Y', strtotime($cand->ds_nascimento)) ?></span>
                                            <?php endif; ?>
                                            <?php if (!empty($cand->ds_email)): ?>
                                                <span><i class="far fa-envelope mr-1"></i><?php echo esc($cand->ds_email) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="text-right mt-2">
                                        <?php if (!empty($numeroProcesso)): ?>
                                            <span class="badge badge-light border px-3 py-2 mb-1">
                                                <i class="fas fa-file-contract text-info mr-1"></i> Processo Nº <?php echo esc($numeroProcesso) ?>
                                            </span><br>
                                        <?php endif; ?>
                                        <?php if (!empty($nomeCargo)): ?>
                                            <span class="badge badge-light border px-3 py-2">
                                                <i class="fas fa-briefcase text-info mr-1"></i> <?php echo esc($nomeCargo) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- DADOS DO RECURSO -->
                        <div class="card card-outline card-primary mb-3">
                            <div class="card-header">
                                <h3 class="card-title font-weight-bold">
                                    <i class="fas fa-file-alt mr-2 text-primary"></i>Dados do Recurso
                                </h3>
                            </div>
                            <div class="card-body pb-2">
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label class="small font-weight-bold">Protocolo do Recurso <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                                            </div>
                                            <input type="text" id="input-protocolo" class="form-control" name="ds_protocolo"
                                                   value="<?= old('ds_protocolo'); ?>" placeholder="Informe o protocolo" required>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label class="small font-weight-bold">Data de Nascimento</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="far fa-calendar-alt"></i></span>
                                            </div>
                                            <input type="text" id="input-data-nascimento" class="form-control input-data"
                                                   name="ds_data_nascimento" value="<?= date('d/m/Y', strtotime($dadosRecursos['candidato']->ds_nascimento)); ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PONTUAÇÕES CLASSIFICATÓRIAS -->
                        <div class="card card-outline card-primary">
                            <div class="card-header d-flex align-items-center">
                                <h3 class="card-title font-weight-bold mb-0">
                                    <i class="fas fa-star mr-2 text-primary"></i>Pontuações Classificatórias
                                </h3>
                                <span id="js-cont-indeferidos" class="badge badge-danger ml-3" style="display:none;">0 indeferimento(s)</span>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-light border-info px-3 py-2 small text-muted mb-3">
                                    <i class="fas fa-info-circle text-info mr-1"></i>
                                    Revise a pontuação de cada item informado pelo candidato. Ajuste o valor quando necessário e, para cada item recusado,
                                    marque <span class="text-danger font-weight-bold">Indeferir</span> e descreva o motivo.
                                </div>

                                <?php
                                    // Helper: indexar dados salvos por ID do campo
                                    $indexar = function($lista, $campoId) {
                                        $map = [];
                                        foreach ($lista as $item) {
                                            $map[(int)$item->{$campoId}] = (int)$item->ds_quantidade;
                                        }
                                        return $map;
                                    };

                                    $experienciasSalvas     = $indexar($dadosRecursos['experiencias'] ?? [], 'fk_id_experiencia');
                                    $escolaridadesSalvas    = $indexar($dadosRecursos['escolaridades'] ?? [], 'fk_id_escolaridade');
                                    $aperfeicoamentosSalvos = $indexar($dadosRecursos['aperfeicoamentos'] ?? [], 'fk_id_curso');
                                    $criteriosSalvos        = $indexar($dadosRecursos['criterios'] ?? [], 'fk_id_criterio');

                                    // Macro para renderizar um campo com opção de indeferimento
                                    $renderCampo = function($campo, $valorAtual, $nomeCategoria, $id, $nomeId) use ($dadosRecursos, $indeferimentosMap) {
                                        $prefix = $nomeCategoria;
                                        $checkId = "check-indef-{$prefix}-{$id}";
                                        $obsId = "obs-{$prefix}-{$id}";

                                        $jaIndeferido = isset($indeferimentosMap[$nomeCategoria][$id]);
                                        $obsTexto = $jaIndeferido ? ($indeferimentosMap[$nomeCategoria][$id]['observacao'] ?? '') : '';
                                ?>
                                        <div class="recurso-item border border-left-secondary border-left-4 rounded px-3 py-2 mb-2 <?= $jaIndeferido ? 'border-danger border-left-danger bg-light' : '' ?>">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div class="small font-weight-bold text-dark mb-1 pr-2">
                                                    <?php echo esc($campo->{"ds_nome_{$nomeId}"}); ?>
                                                </div>
                                                <div class="custom-control custom-switch custom-switch-off-success custom-switch-on-danger flex-shrink-0 text-right">
                                                    <input type="checkbox" class="custom-control-input toggle-observacao"
                                                           id="<?= $checkId ?>"
                                                           name="indef_<?= $prefix ?>[<?= $id ?>]"
                                                           value="1"
                                                           data-target="<?= $obsId ?>"
                                                           <?= $jaIndeferido ? 'checked' : '' ?>>
                                                    <label class="custom-control-label small font-weight-bold <?= $jaIndeferido ? 'text-danger' : 'text-muted' ?>"
                                                           for="<?= $checkId ?>">
                                                        <i class="fas fa-ban mr-1"></i>Indeferir
                                                    </label>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-9">
                                                    <!-- SELECT -->
                                                    <?php if ($campo->ds_tipo_campo === 'SELECT'): ?>
                                                        <?php
                                                            $totalDeAnos = ($campo->ds_pontuacao_maxima / $campo->ds_pontuacao_minima);
                                                            $tipoExp = $campo->ds_tipo_experiencia ?? '';
                                                        ?>
                                                        <select class="form-control form-control-sm" name="ds_<?= $prefix ?>[<?= $id ?>]">
                                                            <option value="0" <?php echo ($valorAtual == 0) ? 'selected' : ''; ?>>Não possui<?php echo $tipoExp ? ' ' . esc($tipoExp) : ''; ?></option>
                                                            <?php for($i = 1; $i <= $totalDeAnos; $i++): ?>
                                                                <?php
                                                                    $textoOption = ($i == $totalDeAnos) ? $i . " ou mais" . ($tipoExp ? ' ' . $tipoExp : '') : $i . ($tipoExp ? ' ' . $tipoExp : '');
                                                                ?>
                                                                <option value="<?= $i ?>" <?php echo ($valorAtual == $i) ? 'selected' : ''; ?>><?php echo esc($textoOption); ?></option>
                                                            <?php endfor; ?>
                                                        </select>
                                                    <?php endif; ?>

                                                    <!-- CHECK -->
                                                    <?php if ($campo->ds_tipo_campo === 'CHECK'): ?>
                                                        <div class="custom-control custom-checkbox">
                                                            <input type="hidden" name="ds_<?= $prefix ?>[<?= $id ?>]" value="0">
                                                            <input type="checkbox" class="custom-control-input" id="check-<?= $prefix ?>-<?= $id ?>" name="ds_<?= $prefix ?>[<?= $id ?>]" value="1" <?php echo ($valorAtual > 0) ? 'checked' : ''; ?>>
                                                            <label class="custom-control-label" for="check-<?= $prefix ?>-<?= $id ?>">Possui</label>
                                                        </div>
                                                    <?php endif; ?>

                                                    <!-- INPUT -->
                                                    <?php if ($campo->ds_tipo_campo === 'INPUT'): ?>
                                                        <input type="number" min="0" class="form-control form-control-sm" name="ds_<?= $prefix ?>[<?= $id ?>]" value="<?= $valorAtual ?>" placeholder="Quantidade">
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <!-- MOTIVO DO INDEFERIMENTO -->
                                            <div id="<?= $obsId ?>" class="mt-2 <?= $jaIndeferido ? '' : 'd-none' ?> <?= $jaIndeferido ? 'bg-white border rounded p-2' : '' ?>">
                                                <label class="small text-danger font-weight-bold mb-1">
                                                    <i class="fas fa-exclamation-circle mr-1"></i>Motivo do Indeferimento:
                                                </label>
                                                <textarea class="form-control form-control-sm border-danger" name="obs_<?= $prefix ?>[<?= $id ?>]" rows="2"
                                                          placeholder="Descreva o motivo do indeferimento..."><?= esc($obsTexto) ?></textarea>
                                            </div>
                                        </div>
                                <?php
                                    };

                                    // Configuração das seções de pontuação
                                    $secoesPontuacao = [
                                        ['key' => 'experiencias',     'label' => 'Experiências',              'icon' => 'fas fa-briefcase',       'nomeId' => 'experiencia',  'salvas' => 'experienciasSalvas'],
                                        ['key' => 'escolaridades',    'label' => 'Escolaridade',              'icon' => 'fas fa-graduation-cap',  'nomeId' => 'escolaridade', 'salvas' => 'escolaridadesSalvas'],
                                        ['key' => 'aperfeicoamentos', 'label' => 'Cursos de Aperfeiçoamento', 'icon' => 'fas fa-user-graduate',   'nomeId' => 'curso',        'salvas' => 'aperfeicoamentosSalvos'],
                                        ['key' => 'criterios',        'label' => 'Critérios Adicionais',      'icon' => 'fas fa-plus-circle',     'nomeId' => 'criterio',     'salvas' => 'criteriosSalvos'],
                                    ];
                                ?>

                                <div class="row">
                                    <?php foreach ($secoesPontuacao as $secao): ?>
                                        <?php $listaCampos = $camposFormularios[$secao['key']] ?? []; ?>
                                        <div class="col-md-6 mb-3">
                                            <!-- CABEÇALHO DA SEÇÃO -->
                                            <div class="bg-light border rounded-top px-3 py-2 d-flex justify-content-between align-items-center">
                                                <span class="font-weight-bold text-primary">
                                                    <i class="<?= $secao['icon'] ?> mr-1"></i><?php echo esc($secao['label']) ?>
                                                </span>
                                                <span class="badge badge-secondary"><?php echo count($listaCampos) ?></span>
                                            </div>
                                            <!-- CAMPOS -->
                                            <div class="border border-top-0 rounded-bottom p-2">
                                                <?php if (!empty($listaCampos)): ?>
                                                    <?php foreach($listaCampos as $campo): ?>
                                                        <?php
                                                            $id = (int)$campo->{'fk_id_' . $secao['nomeId']};
                                                            $valorAtual = ${$secao['salvas']}[$id] ?? 0;
                                                            $renderCampo($campo, $valorAtual, $secao['key'], $id, $secao['nomeId']);
                                                        ?>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <div class="text-center text-muted small py-4">
                                                        <i class="far fa-folder-open fa-2x d-block mb-2"></i>
                                                        Nenhum item configurado para este cargo.
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="card-footer d-flex justify-content-between align-items-center py-2">
                                <a href="<?php echo base_url_adm('Candidatos/exibirDados/' . $dadosRecursos['idProcesso'] . '/' . $dadosRecursos['idCargo'] . '/' . $dadosRecursos['idCandidato']); ?>"
                                   class="btn btn-warning">
                                    <i class="fas fa-arrow-left mr-1"></i> Voltar
                                </a>
                                <button type="submit" class="btn btn-success px-4">
                                    <i class="fas fa-save mr-1"></i> Salvar Recurso
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<script <?= csp_script_nonce() ?>>
    // Alternar exibição do motivo do indeferimento
    document.querySelectorAll('.toggle-observacao').forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            var targetId = this.getAttribute('data-target');
            var targetDiv = document.getElementById(targetId);
            var item = this.closest('.recurso-item');
            var label = item.querySelector('.custom-control-label.text-danger, .custom-control-label.text-muted');

            if (this.checked) {
                targetDiv.classList.remove('d-none');
                targetDiv.classList.add('bg-white', 'border', 'rounded', 'p-2');
                item.classList.add('border-danger', 'border-left-danger', 'bg-light');
            } else {
                targetDiv.classList.add('d-none');
                targetDiv.classList.remove('bg-white', 'border', 'rounded', 'p-2');
                item.classList.remove('border-danger', 'border-left-danger', 'bg-light');
            }

            atualizarContadorIndeferimentos();
        });
    });

    // Atualiza contador de indeferimentos do card
    function atualizarContadorIndeferimentos() {
        var total = document.querySelectorAll('.toggle-observacao:checked').length;
        var badge = document.getElementById('js-cont-indeferidos');
        if (badge) {
            badge.textContent = total + ' indeferimento(s)';
            badge.style.display = (total > 0) ? 'inline-block' : 'none';
        }
    }

    atualizarContadorIndeferimentos();
</script>
