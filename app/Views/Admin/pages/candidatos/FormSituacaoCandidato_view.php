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
                        <li class="breadcrumb-item"><a href="<?php echo base_url_adm('Candidatos/' . $idProcesso . '/' . $idCargo) ?>">Candidatos</a></li>
                        <li class="breadcrumb-item active">Situação do Candidato</li>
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
                        <a href="<?php echo base_url_adm('Candidatos/' . $idProcesso . '/' . $idCargo); ?>"
                           class="btn btn-warning btn-sm">
                            <i class="fas fa-arrow-left mr-1"></i> Voltar
                        </a>
                    </div>

                    <!-- MENSAGENS -->
                    <?php if(session()->has('mensagemError')): ?>
                        <div class="alert alert-danger">
                            <?php echo esc(session('mensagemError')) ?>
                        </div>
                    <?php endif; ?>

                    <?php if(session()->has('mensagemSuccess')): ?>
                        <div class="alert alert-success">
                            <?php echo esc(session('mensagemSuccess')) ?>
                        </div>
                    <?php endif; ?>

                    <?php
                        $cand          = $candidatoDados;
                        $nomeCandidato = $cand->ds_nome ?? '';
                        $partesNome    = preg_split('/\s+/', trim($nomeCandidato));
                        $primeiroNome  = $partesNome[0] ?? '';
                        $ultimoNome    = $partesNome[count($partesNome) - 1] ?? '';
                        $iniciais      = strtoupper(mb_substr($primeiroNome, 0, 1) . mb_substr($ultimoNome, 0, 1));
                        if ($iniciais === '') {
                            $iniciais = 'NA';
                        }

                        $situacaoAtual   = (int) ($dadosSituacao->nm_id_situacao ?? 0);
                        $ehDesclassificado = $situacaoAtual === 3;
                    ?>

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

                    <!-- SITUAÇÃO DO CANDIDATO -->
                    <div class="card card-outline card-primary">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold mb-0">
                                <i class="fas fa-flag mr-2 text-primary"></i>Situação do Candidato
                            </h3>
                        </div>

                        <form id="formSituacaoCandidato" method="POST"
                              action="<?php echo base_url_adm('Candidatos/registrarSituacao') ?>">
                            <?php echo csrf_field() ?>
                            <input type="hidden" name="action" value="create">
                            <input type="hidden" name="id_candidato" value="<?php echo esc($idCandidato) ?>">
                            <input type="hidden" name="fk_id_cargo" value="<?php echo esc($idCargo) ?>">
                            <input type="hidden" name="fk_id_processo" value="<?php echo esc($idProcesso) ?>">

                            <div class="card-body">

                                <div class="alert alert-light border-info px-3 py-2 small text-muted mb-3">
                                    <i class="fas fa-info-circle text-info mr-1"></i>
                                    As situações de <span class="font-weight-bold">Convocado</span> e
                                    <span class="font-weight-bold">Contratado</span> são gerenciadas automaticamente
                                    pelas ferramentas de convocações e contratos e não podem ser definidas nesta tela.
                                    Aqui é possível apenas manter o candidato <span class="font-weight-bold">Aguardando</span>
                                    ou registrar sua <span class="font-weight-bold">desclassificação</span>.
                                </div>

                                <?php if (!empty($codigoOficial)): ?>
                                    <div class="alert alert-light border-warning px-3 py-2 small mb-3 d-flex justify-content-between align-items-center flex-wrap">
                                        <span class="font-weight-bold text-dark">
                                            <i class="fas fa-newspaper text-warning mr-1"></i>Publicação atual vinculada ao processo:
                                        </span>
                                        <a href="https://www.diariomunicipal.com.br/amm-mg/materia/<?php echo rawurlencode($codigoOficial) ?>"
                                           target="_blank" rel="noopener" class="font-weight-bold">
                                            <i class="fas fa-external-link-alt mr-1"></i>Código <?php echo esc($codigoOficial) ?>
                                        </a>
                                    </div>
                                <?php endif; ?>

                                <div class="border rounded p-3 mb-2 <?php echo $ehDesclassificado ? '' : 'border-info' ?>">
                                    <div class="custom-control custom-radio">
                                        <input type="radio" class="custom-control-input" id="situacaoAguardando"
                                               name="nm_id_situacao" value="0" <?php echo !$ehDesclassificado ? 'checked' : '' ?>>
                                        <label class="custom-control-label" for="situacaoAguardando">
                                            <span class="font-weight-bold text-dark">Aguardando</span>
                                            <span class="badge badge-secondary ml-1">situação padrão</span>
                                        </label>
                                    </div>
                                    <div class="small text-muted mt-2 pl-4">
                                        Candidato cadastrado e habilitado, no aguardo de alguma situação.
                                    </div>
                                </div>

                                <div class="border rounded p-3 <?php echo $ehDesclassificado ? 'border-danger' : '' ?>">
                                    <div class="custom-control custom-radio">
                                        <input type="radio" class="custom-control-input" id="situacaoDesclassificado"
                                               name="nm_id_situacao" value="3" <?php echo $ehDesclassificado ? 'checked' : '' ?>>
                                        <label class="custom-control-label" for="situacaoDesclassificado">
                                            <span class="font-weight-bold text-dark">Desclassificado</span>
                                        </label>
                                    </div>
                                    <div class="small text-muted mt-2 pl-4">
                                        Remove o candidato do processo, com publicação no Diário Oficial dos Municípios.
                                    </div>

                                    <div id="boxCodigoOficial" class="mt-3 pl-4 <?php echo $ehDesclassificado ? '' : 'd-none' ?>">
                                        <label class="font-weight-bold mb-1" for="dsCodigoOficial">
                                            <i class="fas fa-newspaper text-danger mr-1"></i>Código oficial da matéria
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" maxlength="128"
                                               class="form-control" id="dsCodigoOficial" name="ds_codigo_oficial"
                                               placeholder="Código da matéria publicada no Diário Oficial dos Municípios"
                                               value="<?php echo esc($codigoOficial ?? '') ?>"
                                               <?php echo $ehDesclassificado ? 'required' : '' ?>>
                                        <small class="form-text text-muted">
                                            A partir do código oficial, o candidato acessa a matéria
                                            <span class="font-weight-bold text-dark">https://www.diariomunicipal.com.br/amm-mg/materia/[código oficial]</span>
                                            e verifica a publicação de sua desclassificação.
                                            <a id="linkPublicacao" href="#" target="_blank" rel="noopener"
                                               class="d-none font-weight-bold">
                                                <i class="fas fa-external-link-alt mr-1"></i>Pré-visualizar publicação
                                            </a>
                                        </small>
                                    </div>
                                </div>

                            </div>

                            <div class="card-footer d-flex justify-content-between align-items-center py-2">
                                <a href="<?php echo base_url_adm('Candidatos/' . $idProcesso . '/' . $idCargo); ?>"
                                   class="btn btn-warning">
                                    <i class="fas fa-arrow-left mr-1"></i> Voltar
                                </a>
                                <button type="submit" class="btn btn-success px-4">
                                    <i class="fas fa-save mr-1"></i> Salvar Situação
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>

<script <?= csp_script_nonce() ?>>
    var radioAguardando     = document.getElementById('situacaoAguardando');
    var radioDesclassificado = document.getElementById('situacaoDesclassificado');
    var boxCodigo           = document.getElementById('boxCodigoOficial');
    var inputCodigo         = document.getElementById('dsCodigoOficial');
    var linkPublicacao      = document.getElementById('linkPublicacao');

    function atualizarLinkPublicacao() {
        var valor = inputCodigo.value.trim();
        if (valor !== '') {
            linkPublicacao.href = 'https://www.diariomunicipal.com.br/amm-mg/materia/' + encodeURIComponent(valor);
            linkPublicacao.classList.remove('d-none');
        } else {
            linkPublicacao.classList.add('d-none');
            linkPublicacao.href = '#';
        }
    }

    function atualizarBoxCodigo() {
        var visivel = radioDesclassificado.checked;
        boxCodigo.classList.toggle('d-none', !visivel);
        inputCodigo.required = visivel;
        atualizarLinkPublicacao();
    }

    radioAguardando.addEventListener('change', atualizarBoxCodigo);
    radioDesclassificado.addEventListener('change', atualizarBoxCodigo);
    inputCodigo.addEventListener('input', atualizarLinkPublicacao);
    atualizarBoxCodigo();
</script>
