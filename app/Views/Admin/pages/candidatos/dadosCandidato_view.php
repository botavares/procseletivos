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
                        <li class="breadcrumb-item"><a href="<?php echo base_url_adm('Candidatos/' . $dadosCandidato['idProcesso'] . '/' . $dadosCandidato['idCargo']) ?>">Candidatos</a></li>
                        <li class="breadcrumb-item active">Dados do Candidato</li>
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
                        <a href="<?php echo base_url_adm('Candidatos/' . $dadosCandidato['idProcesso'] . '/' . $dadosCandidato['idCargo']); ?>"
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

                    <?php
                        $cand          = $dadosCandidato['candidato'];
                        $nomeCandidato = $cand->ds_nome ?? '';
                        $partesNome    = preg_split('/\s+/', trim($nomeCandidato));
                        $primeiroNome  = $partesNome[0] ?? '';
                        $ultimoNome    = $partesNome[count($partesNome) - 1] ?? '';
                        $iniciais      = strtoupper(mb_substr($primeiroNome, 0, 1) . mb_substr($ultimoNome, 0, 1));
                        if ($iniciais === '') {
                            $iniciais = 'NA';
                        }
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

                    <!-- ENDEREÇO -->
                    <div class="card card-outline card-info mb-3">
                        <div class="card-body py-3">
                            <div class="small text-muted mb-1">
                                <i class="fas fa-map-marker-alt text-info mr-1"></i>Endereço
                            </div>
                            <div class="font-weight-bold">
                                <?php echo strtoupper(
                                    esc($cand->ds_rua . ', ' . $cand->ds_numero . ' - ' .
                                        $cand->ds_nome_bairro . ' - ' .
                                        $cand->ds_cidade . ' - ' .
                                        $cand->ds_uf)
                                ); ?>
                            </div>
                        </div>
                    </div>

                    <!-- PONTUAÇÕES CLASSIFICATÓRIAS -->
                    <div class="card card-outline card-primary">
                        <div class="card-header">
                            <h3 class="card-title font-weight-bold mb-0">
                                <i class="fas fa-star mr-2 text-primary"></i>Pontuações Classificatórias
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-light border-info px-3 py-2 small text-muted mb-3">
                                <i class="fas fa-info-circle text-info mr-1"></i>
                                Pontuações declaradas pelo candidato neste processo.
                                Para revisar ou alterar os valores, utilize o botão <span class="font-weight-bold">Aplicar Recurso</span> ao final da página.
                            </div>

                            <div class="row">
                                <?php
                                    $secoesPontuacao = [
                                        ['key' => 'experiencias',     'label' => 'Experiências',              'icon' => 'fas fa-briefcase',      'campoNome' => 'ds_nome_experiencia',  'badge' => 'badge-primary'],
                                        ['key' => 'escolaridades',    'label' => 'Escolaridade',              'icon' => 'fas fa-graduation-cap', 'campoNome' => 'ds_nome_escolaridade', 'badge' => 'badge-info'],
                                        ['key' => 'aperfeicoamentos', 'label' => 'Cursos de Aperfeiçoamento', 'icon' => 'fas fa-user-graduate',  'campoNome' => 'ds_nome_curso',        'badge' => 'badge-success'],
                                        ['key' => 'criterios',        'label' => 'Critérios Adicionais',      'icon' => 'fas fa-plus-circle',    'campoNome' => 'ds_nome_criterio',     'badge' => 'badge-warning'],
                                    ];
                                ?>
                                <?php foreach ($secoesPontuacao as $secao): ?>
                                    <?php $listaCampos = $dadosCandidato[$secao['key']] ?? []; ?>
                                    <div class="col-md-6 mb-3">
                                        <!-- CABEÇALHO DA SEÇÃO -->
                                        <div class="bg-light border rounded-top px-3 py-2 d-flex justify-content-between align-items-center">
                                            <span class="font-weight-bold text-primary">
                                                <i class="<?= $secao['icon'] ?> mr-1"></i><?php echo esc($secao['label']) ?>
                                            </span>
                                            <span class="badge badge-secondary"><?php echo count($listaCampos) ?></span>
                                        </div>
                                        <!-- ITENS -->
                                        <div class="border border-top-0 rounded-bottom p-2">
                                            <?php if (!empty($listaCampos)): ?>
                                                <?php foreach($listaCampos as $item): ?>
                                                    <div class="d-flex justify-content-between align-items-center border border-left-secondary border-left-4 rounded px-3 py-2 mb-2">
                                                        <span class="small"><?php echo esc($item->{$secao['campoNome']}); ?></span>
                                                        <span class="badge <?php echo $secao['badge'] ?>"><?php echo (int)$item->ds_quantidade; ?></span>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <div class="text-center text-muted small py-4">
                                                    <i class="far fa-folder-open fa-2x d-block mb-2"></i>
                                                    Nenhum item cadastrado.
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="card-footer d-flex justify-content-between align-items-center py-2">
                            <a href="<?php echo base_url_adm('Candidatos/' . $dadosCandidato['idProcesso'] . '/' . $dadosCandidato['idCargo']); ?>"
                               class="btn btn-warning">
                                <i class="fas fa-arrow-left mr-1"></i> Voltar
                            </a>
                            <a href="<?php echo base_url_adm('Recursos/' . $dadosCandidato['idProcesso'] . '/' . $dadosCandidato['idCargo'] . '/' . $dadosCandidato['idCandidato']); ?>"
                               class="btn btn-primary px-4">
                                <i class="fas fa-edit mr-1"></i> Aplicar Recurso
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
