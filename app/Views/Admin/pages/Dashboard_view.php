<div class="content-wrapper">
    <!-- Content Header -->
    <section class="content-header">
        <div class="container dash-container">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark font-weight-bold">Gerenciamento de Processos Seletivos</h1>
                    <small><?php echo esc($nomeSecretaria ?? ''); ?></small>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?php echo base_url_adm('Dashboard') ?>">Início</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid dash-container">

            <!-- Alertas -->
            <div class="dash-alert-wrapper">
                <?php if(session()->has('mensagemError')): ?>
                    <div class="alert dash-alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo esc(session()->getFlashdata('mensagemError')) ?></span>
                    </div>
                <?php endif; ?>

                <?php if(session()->has('mensagemSuccess')): ?>
                    <div class="alert dash-alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo esc(session()->getFlashdata('mensagemSuccess')) ?></span>
                    </div>
                <?php endif; ?>

                <?php if(session()->has('error')): ?>
                    <div class="alert dash-alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span><?php echo esc(session()->getFlashdata('error')) ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Acesso Rápido -->
            <?php
            $dashProcessos      = pode_acessar_area(App\Enums\Admin\ServicoEnum::Processos);
            $dashCandidatos     = pode_acessar_area(App\Enums\Admin\ServicoEnum::Candidatos);
            $dashClassificacao  = pode_acessar_area(App\Enums\Admin\ServicoEnum::Classificacao);
            $dashConvocacao     = pode_acessar_area(App\Enums\Admin\ServicoEnum::Convocacao);
            $dashContratos      = pode_acessar_area(App\Enums\Admin\ServicoEnum::Contratos);
            $dashAdministrador  = ($administrador == 1);
            $dashAlgumServico   = $dashProcessos || $dashCandidatos || $dashClassificacao || $dashConvocacao || $dashContratos || $dashAdministrador;
            ?>
            <?php if($dashAlgumServico): ?>
                <div class="dash-section-title mb-2">
                    <i class="fas fa-th-large"></i> Área de Acesso Rápido
                </div>

                <div class="row mb-3">
                    <!--
                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-4 col-6 mb-2">
                        <a href="<?php echo base_url_adm('Cargos') ?>" class="dash-quick-card">
                            <div class="dash-quick-icon dash-quick-icon--cadastros1"><i class="fas fa-user"></i></div>
                            <h6>Cargos</h6>
                            <small>Gerenciar cargos</small>
                        </a>
                    </div>
                    -->
                    <?php if($dashProcessos || $dashAdministrador): ?>
                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-4 col-6 mb-2">
                        <a href="<?php echo base_url_adm('ProcessosSeletivos') ?>" class="dash-quick-card">
                            <div class="dash-quick-icon dash-quick-icon--cadastros2"><i class="fas fa-bullhorn"></i></div>
                            <h6>Processos Seletivos</h6>
                            <small>Gerenciar Processos Seletivos</small>
                        </a>
                    </div>
                    <?php endif; ?>

                    <?php if($dashCandidatos || $dashAdministrador): ?>
                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-4 col-6 mb-2">
                        <a href="#" data-toggle="modal" data-target="#escolhaProcessos" class="dash-quick-card">
                            <div class="dash-quick-icon dash-quick-icon--cadastros3"><i class="fas fa-users"></i></div>
                            <h6>Candidatos</h6>
                            <small>Gerenciar candidatos</small>
                        </a>
                    </div>
                    <?php endif; ?>

                    <?php if($dashAdministrador): ?>
                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-4 col-6 mb-2">
                        <a href="#" data-toggle="modal" data-target="#disparoClassificacao" class="dash-quick-card">
                            <div class="dash-quick-icon dash-quick-icon--cadastros4"><i class="fas fa-play-circle"></i></div>
                            <h6>Disparar Classificação</h6>
                            <small>Preliminar / Homologação</small>
                        </a>
                    </div>
                    <?php endif; ?>

                    <?php if($dashClassificacao || $dashAdministrador || session('logged_in')): ?>
                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-4 col-6 mb-2">
                        <a href="#" data-toggle="modal" data-target="#escolhaClassificacoes" class="dash-quick-card">
                            <div class="dash-quick-icon dash-quick-icon--consultas3"><i class="fas fa-trophy"></i></div>
                            <h6>Classificação</h6>
                            <small>Consultar classificações</small>
                        </a>
                    </div>
                    <?php endif; ?>

                    <?php if($dashCandidatos || $dashAdministrador): ?>
                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-4 col-6 mb-2">
                        <a href="#" data-toggle="modal" data-target="#escolhaRecursos" class="dash-quick-card">
                            <div class="dash-quick-icon dash-quick-icon--consultas2"><i class="fas fa-gavel"></i></div>
                            <h6>Recursos</h6>
                            <small>Aplicar recursos</small>
                        </a>
                    </div>
                    <?php endif; ?>

                    <?php if($dashConvocacao || $dashAdministrador): ?>
                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-4 col-6 mb-2">
                        <a href="#" data-toggle="modal" data-target="#escolhaConvocacao" class="dash-quick-card">
                            <div class="dash-quick-icon dash-quick-icon--consultas1"><i class="fas fa-bullhorn"></i></div>
                            <h6>Convocação</h6>
                            <small>Listar candidatos inscritos</small>
                        </a>
                    </div>
                    <?php endif; ?>

                    <?php if($dashContratos || $dashAdministrador): ?>
                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-4 col-6 mb-2">
                        <a href="<?php echo base_url_adm('Contratos') ?>" class="dash-quick-card">
                            <div class="dash-quick-icon dash-quick-icon--cadastros5"><i class="fas fa-file-contract"></i></div>
                            <h6>Contratos</h6>
                            <small>Gerenciar contratos</small>
                        </a>
                    </div>
                    <?php endif; ?>

                    <?php if($dashAdministrador): ?>
                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-4 col-6 mb-2">
                        <a href="#" data-toggle="modal" data-target="#relatorios" class="dash-quick-card">
                            <div class="dash-quick-icon dash-quick-icon--relatorios1"><i class="fas fa-file-alt"></i></div>
                            <h6>Relatórios</h6>
                            <small>Emissão de relatórios</small>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Cards de Estatísticas -->
            <div class="dash-section-title mb-2">
                <i class="fas fa-chart-pie"></i> Indicadores e Estatísticas
            </div>
            <div class="row mb-3">
                <!-- Card 1: Total de Processos Ativos -->
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 mb-2">
                    <div class="card dash-stat-card">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div class="dash-stat-icon dash-stat-icon--primary mr-3">
                                    <i class="fas fa-bullhorn"></i>
                                </div>
                                <div>
                                    <div id="dash-stat-totalProcessos" class="dash-stat-value"><?php echo number_format(count($processos ?? []), 0, ',', '.') ?></div>
                                    <div class="dash-stat-label">Processos Ativos</div>
                                </div>
                            </div>
                            <div class="dash-stat-trend text-success mt-1">
                                <i class="fas fa-check-circle"></i> Em andamento
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Cargos com total de candidatos -->
                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 mb-2">
                    <div class="card dash-stat-card h-100">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center mb-2">
                                <div class="dash-stat-icon dash-stat-icon--info mr-3">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div>
                                    <div class="dash-stat-value">Inscrições por Cargo</div>
                                    <div class="dash-stat-label">Processos Ativos</div>
                                </div>
                            </div>
                            <div class="dash-stat-trend text-info mt-1 dash-stat-scroll">
                                <?php if (!empty($cargosContagem)): ?>
                                    <ul class="list-unstyled mb-0 small">
                                        <?php foreach ($cargosContagem as $item): ?>
                                            <li class="py-1 border-bottom">
                                                <strong>Processo <?php echo formatarNumeroEdital($item->ds_numero_processo) ?></strong> - <?php echo esc($item->ds_nome_cargo) ?>: 
                                                <span class="badge badge-info"><?php echo number_format($item->total_candidatos, 0, ',', '.') ?> candidatos</span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php else: ?>
                                    <div class="text-muted small">Nenhum processo ativo com inscrições.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Invisível -->
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 mb-2 d-none">
                    <div class="card dash-stat-card">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div class="dash-stat-icon dash-stat-icon--success mr-3">
                                    <i class="fas fa-user-check"></i>
                                </div>
                                <div>
                                    <div id="dash-stat-totalCandidatos" class="dash-stat-value">-</div>
                                    <div class="dash-stat-label">Candidatos</div>
                                </div>
                            </div>
                            <div class="dash-stat-trend text-success mt-1">
                                <i class="fas fa-chart-line"></i> Inscritos
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Invisível -->
                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-6 mb-2 d-none">
                    <div class="card dash-stat-card">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-center">
                                <div class="dash-stat-icon dash-stat-icon--warning mr-3">
                                    <i class="fas fa-building"></i>
                                </div>
                                <div>
                                    <div id="dash-stat-totalSecretarias" class="dash-stat-value">-</div>
                                    <div class="dash-stat-label">Secretarias</div>
                                </div>
                            </div>
                            <div class="dash-stat-trend text-warning mt-1">
                                <i class="fas fa-exclamation-triangle"></i> Vinculadas
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<!-- Espacamento para o footer fixo do AdminLTE (57px): evita que os cards
     do fim do conteudo fiquem por baixo do copyright -->
<div class="dash-spacer"></div>

<!-- ================================================================
     MODAL: Escolha Processos Seletivos (Candidatos)
=============================================================== -->
<?php if($dashCandidatos || $dashAdministrador): ?>
<div class="modal fade dashboard-modal" id="escolhaProcessos" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-users"></i> Escolha o Processo e o Cargo</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
            <span aria-hidden="true"><i class="fas fa-times"></i></span>
        </button>
      </div>
      <div class="modal-body">
        <form method="post" action="<?= base_url_adm('Candidatos/salvarEscolha') ?>">
            <input type="hidden" id="csrf" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
            <div class="form-group">
                <label for="processo">Processo Seletivo</label>
                <select class="form-control select-processo" data-target="#select-cargo" name="processo" required>
                    <option value="">Selecione um Processo Seletivo</option>
                    <?php foreach ($todosProcessos as $processo): ?>
                        <option value="<?= $processo->pk_id_processo; ?>">
                            <?= formatarNumeroEdital(($processo->nm_numero_processo ?? '') . ($processo->nm_ano_processo ?? '')) ?: "Processo #{$processo->pk_id_processo} (número não informado)" ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="cargo">Selecione o Cargo</label>
                <select class="form-control select-cargo" id="select-cargo" name="cargo" required>
                    <option value="">Selecione um cargo</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
            <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Sair</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- ================================================================
     MODAL: Escolha Classificações
     ================================================================ -->
<?php if($dashClassificacao || $dashAdministrador || session('logged_in')): ?>
<div class="modal fade dashboard-modal" id="escolhaClassificacoes" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-trophy"></i> Escolha o Processo e o Cargo</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
            <span aria-hidden="true"><i class="fas fa-times"></i></span>
        </button>
      </div>
      <div class="modal-body">
        <form method="post" action="<?= base_url_adm('Classificacoes/salvarEscolha') ?>">
            <input type="hidden" id="csrf" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
            <div class="form-group">
                <label for="processo">Processos Seletivos</label>
                <select class="form-control select-processo" data-target="#select-cargo-classificacoes" name="processo" required>
                    <option value="">Selecione um Processo Seletivo</option>
                    <?php foreach ($todosProcessos as $processo): ?>
                        <option value="<?= $processo->pk_id_processo; ?>">
                            <?= formatarNumeroEdital(($processo->nm_numero_processo ?? '') . ($processo->nm_ano_processo ?? '')) ?: "Processo #{$processo->pk_id_processo} (número não informado)" ?>
                            <?= ($processo->nm_situacao == 1) ? ' (Ativo)' : ' (Inativo)' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="cargo">Selecione o Cargo</label>
                <select class="form-control select-cargo" id="select-cargo-classificacoes" name="cargo" required>
                    <option value="">Selecione um cargo</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
            <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Sair</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- ================================================================
     MODAL: Escolha Recursos
     ================================================================ -->
<?php if($dashCandidatos || $dashAdministrador): ?>
<div class="modal fade dashboard-modal" id="escolhaRecursos" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-gavel"></i> Escolha o Processo e o Cargo</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
            <span aria-hidden="true"><i class="fas fa-times"></i></span>
        </button>
      </div>
      <div class="modal-body">
        <form method="post" action="<?= base_url_adm('Recursos/salvarEscolha') ?>">
            <input type="hidden" id="csrf" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
            <div class="form-group">
                <label for="processo">Processo Seletivo</label>
                <select class="form-control select-processo" data-target="#select-cargo-recursos" name="processo" required>
                    <option value="">Selecione um Processo</option>
                    <?php foreach ($todosProcessos as $processo): ?>
                        <option value="<?= $processo->pk_id_processo; ?>">
                            <?= formatarNumeroEdital(($processo->nm_numero_processo ?? '') . ($processo->nm_ano_processo ?? '')) ?: "Processo #{$processo->pk_id_processo} (número não informado)" ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="cargo">Selecione o Cargo</label>
                <select class="form-control select-cargo" id="select-cargo-recursos" name="cargo" required>
                    <option value="">Selecione um cargo</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
            <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Sair</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- ================================================================
     MODAL: Disparo de Classificação
     ================================================================ -->
<?php if($dashAdministrador): ?>
<div class="modal fade dashboard-modal" id="disparoClassificacao" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="fas fa-play-circle"></i> Disparar Classificação</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
            <span aria-hidden="true"><i class="fas fa-times"></i></span>
        </button>
      </div>
      <div class="modal-body">
        <form method="post" action="<?= base_url_adm('Classificacoes/disparar') ?>">
            <input type="hidden" id="csrf-disparo" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
            <div class="form-group">
                <label for="processo-disparo">Processo Seletivo</label>
                <select class="form-control select-processo" id="processo-disparo" data-target="#cargo-disparo" name="processo" required>
                    <option value="">Selecione um Processo Seletivo</option>
                    <?php foreach ($todosProcessos as $processo): ?>
                        <option value="<?= $processo->pk_id_processo; ?>">
                            <?= formatarNumeroEdital(($processo->nm_numero_processo ?? '') . ($processo->nm_ano_processo ?? '')) ?: "Processo #{$processo->pk_id_processo} (número não informado)" ?>
                            <?= ($processo->nm_situacao == 1) ? ' (Ativo)' : ' (Inativo)' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="cargo-disparo">Selecione o Cargo</label>
                <select class="form-control select-cargo" id="cargo-disparo" name="cargo" required>
                    <option value="">Selecione um cargo</option>
                </select>
            </div>
            <div class="form-group">
                <label>Tipo de Classificação</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="tipo_classificacao" id="tipo-preliminar" value="preliminar" checked>
                    <label class="form-check-label" for="tipo-preliminar">
                        Preliminar <small class="text-muted">(situação: Resultado Publicado)</small>
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="tipo_classificacao" id="tipo-homologacao" value="homologacao">
                    <label class="form-check-label" for="tipo-homologacao">
                        Homologação <small class="text-muted">(situação: Vigente)</small>
                    </label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-play"></i> Classificar</button>
            <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Sair</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- ================================================================
     MODAL: Escolha Convocação
     ================================================================ -->
<?php if($dashConvocacao || $dashAdministrador): ?>
<div class="modal fade dashboard-modal" id="escolhaConvocacao" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-bullhorn"></i> Escolha o Processo e o Edital de Convocação</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
            <span aria-hidden="true"><i class="fas fa-times"></i></span>
        </button>
      </div>
      <div class="modal-body">
        <form method="post" action="<?= base_url_adm('Convocados/salvarEscolha') ?>">
            <input type="hidden" id="csrf-convocacao" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
            <div class="form-group">
                <label for="processo-convocacao">Processo Seletivo</label>
                <select class="form-control select-convocacao-processo" data-target="#select-convocacao" id="processo-convocacao" name="processo" required>
                    <option value="">Selecione um Processo Seletivo</option>
                    <?php foreach ($todosProcessos as $processo): ?>
                        <option value="<?= $processo->pk_id_processo; ?>">
                            <?= formatarNumeroEdital(($processo->nm_numero_processo ?? '') . ($processo->nm_ano_processo ?? '')) ?: "Processo #{$processo->pk_id_processo} (número não informado)" ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="select-convocacao">Edital de Convocação</label>
                <select class="form-control select-convocacao" id="select-convocacao" name="convocacao" required>
                    <option value="">Selecione um edital de convocação</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Enviar</button>
            <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Sair</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- ================================================================
     MODAL: Erros Genérico
     ================================================================ -->
<div class="modal fade dashboard-modal" id="modalErros" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="nome-erro" class="modal-title text-danger"></h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span aria-hidden="true"><i class="fas fa-times"></i></span>
                </button>
            </div>
            <div class="modal-body">
                <p id="descricao-erro"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-dismiss="modal"><strong>Retornar</strong></button>
            </div>
        </div>
    </div>
</div>

<script <?= csp_script_nonce() ?>>
$(document).ready(function() {
    $('.select-convocacao-processo').on('change', function () {
        var idProcesso = $(this).val();
        var targetSelect = $(this).data('target');
        var csrfElement = $(this).closest('form').find('input[type="hidden"]');
        var csrfName = csrfElement.attr('name');
        var csrfHash = csrfElement.val();

        if (idProcesso === '') {
            $(targetSelect).html('<option value="">Selecione um edital de convocação</option>');
            return;
        }

        $.ajax({
            url: path + 'Convocados/getConvocacoesByProcesso',
            dataType: 'json',
            type: 'POST',
            data: {
                [csrfName]: csrfHash,
                idProcesso: idProcesso
            },
            success: function (response) {
                if (response[csrfName] !== undefined) {
                    $('[name="' + csrfName + '"]').val(response[csrfName]);
                }

                var options = '<option value="">Selecione um edital de convocação</option>';
                if (response.convocacoes && response.convocacoes.length) {
                    for (var i = 0; i < response.convocacoes.length; i++) {
                        options += '<option value="' + response.convocacoes[i].pk_id_convocacao + '"\u003e' +
                                'Ed. Convocação ' + response.convocacoes[i].nm_numero_convocacao + '/' + response.convocacoes[i].nm_ano_convocacao +
                                ' - ' + response.convocacoes[i].ds_nome_cargo +
                                '</option>';
                    }
                }
                $(targetSelect).html(options);
            },
            error: function (xhr) {
                console.error('Erro ao buscar convocações:', xhr.status, xhr.responseText);
                alert('Erro ao buscar convocações. Verifique o console (F12) para mais detalhes.');
            }
        });
    });
});
</script>

<!-- ================================================================
     Footer
     ================================================================ -->
<footer class="main-footer dash-main-footer">
    <strong>Copyright &copy; <?php echo date('Y')?> <a href="https://www.divinopolis.mg.gov.br">Prefeitura Municipal de Divinópolis</a></strong>.
</footer>

<aside class="control-sidebar control-sidebar-dark"></aside>
</div>
