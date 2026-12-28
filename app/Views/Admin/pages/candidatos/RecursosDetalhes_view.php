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
                        <li class="breadcrumb-item"><a href="<?php echo base_url_adm('Recursos/historico') ?>">Histórico de Recursos</a></li>
                        <li class="breadcrumb-item active">Detalhes do Recurso</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content pb-4">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-md-12">

                    <?php
                        $urlVoltar = base_url_adm('Recursos/historico');
                        if (!empty($recurso->fk_id_processo) && !empty($recurso->fk_id_cargo) && !empty($recurso->ds_cpf)) {
                            $urlVoltar = base_url_adm(
                                'Recursos/historico?processo=' . (int)$recurso->fk_id_processo
                                . '&cargo=' . (int)$recurso->fk_id_cargo
                                . '&candidato=' . esc($recurso->ds_cpf)
                            );
                        }
                    ?>

                    <!-- VOLTAR -->
                    <div class="mb-2">
                        <a href="<?php echo $urlVoltar; ?>" class="btn btn-warning btn-sm">
                            <i class="fas fa-arrow-left mr-1"></i> Voltar ao Histórico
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
                            <i class="fas fa-check-circle mr-1"></i>
                            <?php echo esc(session()->getFlashdata('success')); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($dadosCandidato)): ?>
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
                    <?php endif; ?>

                    <!-- DETALHES DO RECURSO -->
                    <div class="card card-outline card-info shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title m-0">
                                <i class="fas fa-info-circle mr-2"></i>
                                Informações do Recurso
                            </h3>
                        </div>

                        <div class="card-body">
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label>Protocolo</label>
                                    <div class="form-control-plaintext border rounded px-3 py-2 bg-light font-weight-bold">
                                        <?php echo esc($recurso->ds_numero_protocolo); ?>
                                    </div>
                                </div>
                                <div class="form-group col-md-4">
                                    <label>Data/Hora da Alteração</label>
                                    <div class="form-control-plaintext border rounded px-3 py-2 bg-light font-weight-bold">
                                        <?php echo date('d/m/Y', strtotime($recurso->ds_data_alteracao)) . ' ' . $recurso->ds_hora_alteracao; ?>
                                    </div>
                                </div>
                                <div class="form-group col-md-4">
                                    <label>Responsável pela análise</label>
                                    <div class="form-control-plaintext border rounded px-3 py-2 bg-light font-weight-bold">
                                        <?php echo esc($recurso->ds_usuario_responsavel); ?>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <h5 class="mb-3 text-info">
                                <i class="fas fa-exchange-alt mr-1"></i>
                                Detalhes da Alteração
                            </h5>

                            <div class="form-row">
                                <div class="form-group col-md-3">
                                    <label>Campo Questionado</label>
                                    <div class="form-control-plaintext border rounded px-3 py-2 bg-light font-weight-bold">
                                        <?php echo esc(ucfirst($recurso->ds_campo_alterado)); ?>
                                    </div>
                                </div>
                                <div class="form-group col-md-3">
                                    <label>Nome do Campo</label>
                                    <div class="form-control-plaintext border rounded px-3 py-2 bg-light font-weight-bold">
                                        <?= esc($recurso->ds_nome_campo ?? 'Campo não encontrado') ?>
                                    </div>
                                </div>
                                <div class="form-group col-md-2">
                                    <label>Tipo</label>
                                    <div class="form-control-plaintext border rounded px-3 py-2 bg-light font-weight-bold">
                                        <?php
                                            $tipoClass = [
                                                'alterado'   => 'text-warning',
                                                'inserido'   => 'text-success',
                                                'removido'   => 'text-danger',
                                                'indeferido' => 'text-dark'
                                            ][$recurso->ds_tipo] ?? 'text-secondary';

                                            $tipoLabel = [
                                                'alterado'   => 'Alterado',
                                                'inserido'   => 'Inserido',
                                                'removido'   => 'Removido',
                                                'indeferido' => 'Indeferido'
                                            ][$recurso->ds_tipo] ?? $recurso->ds_tipo;
                                        ?>
                                        <span class="<?= $tipoClass ?> font-weight-bold"><?= $tipoLabel ?></span>
                                    </div>
                                </div>
                                <div class="form-group col-md-2">
                                    <label>Valor Antigo</label>
                                    <div class="form-control-plaintext border rounded px-3 py-2 bg-light font-weight-bold text-center">
                                        <?php echo $recurso->ds_valor_antigo ?? '-'; ?>
                                    </div>
                                </div>
                                <div class="form-group col-md-2">
                                    <label>Valor Novo</label>
                                    <div class="form-control-plaintext border rounded px-3 py-2 bg-light font-weight-bold text-center">
                                        <?php echo $recurso->ds_valor_novo ?? '-'; ?>
                                    </div>
                                </div>
                            </div>

                            <?php if ($recurso->ds_tipo === 'indeferido' && !empty($recurso->ds_observacoes)): ?>
                                <div class="form-row">
                                    <div class="form-group col-md-12">
                                        <label class="text-danger"><i class="fas fa-ban mr-1"></i>Motivo do Indeferimento</label>
                                        <div class="form-control-plaintext border rounded px-3 py-2 bg-light text-danger font-weight-bold">
                                            <?php echo esc($recurso->ds_observacoes); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($registrosProtocolo) && count($registrosProtocolo) > 1): ?>
                                <hr>

                                <h5 class="mb-3 text-info">
                                    <i class="fas fa-list mr-1"></i>
                                    Outras Alterações no Mesmo Protocolo (<?= count($registrosProtocolo) - 1; ?>)
                                </h5>

                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover table-sm">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Campo Alterado</th>
                                                <th>Tipo</th>
                                                <th>Valor Antigo</th>
                                                <th>Valor Novo</th>
                                                <th>Observação</th>
                                                <th>Data/Hora</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($registrosProtocolo as $item): ?>
                                                <?php if ($item->pk_id_historico == $recurso->pk_id_historico) continue; ?>
                                                <?php
                                                    $tipoClassItem = [
                                                        'alterado'   => 'badge-warning',
                                                        'inserido'   => 'badge-success',
                                                        'removido'   => 'badge-danger',
                                                        'indeferido' => 'badge-dark'
                                                    ][$item->ds_tipo] ?? 'badge-secondary';

                                                    $tipoLabelItem = [
                                                        'alterado'   => 'Alterado',
                                                        'inserido'   => 'Inserido',
                                                        'removido'   => 'Removido',
                                                        'indeferido' => 'Indeferido'
                                                    ][$item->ds_tipo] ?? $item->ds_tipo;
                                                ?>
                                                <tr>
                                                    <td><?= esc($item->ds_nome_campo ?? 'Campo não encontrado') ?></td>
                                                    <td><span class="badge <?= $tipoClassItem ?>"><?= $tipoLabelItem ?></span></td>
                                                    <td class="text-center"><?= $item->ds_valor_antigo ?? '-' ?></td>
                                                    <td class="text-center"><?= $item->ds_valor_novo ?? '-' ?></td>
                                                    <td>
                                                        <?php if ($item->ds_tipo === 'indeferido' && !empty($item->ds_observacoes)): ?>
                                                            <span class="text-danger small"><i class="fas fa-ban mr-1"></i><?= esc($item->ds_observacoes) ?></span>
                                                        <?php else: ?>
                                                            -
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= date('d/m/Y', strtotime($item->ds_data_alteracao)) ?> <?= $item->ds_hora_alteracao ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>

                            <div class="text-right mt-4">
                                <a href="<?php echo $urlVoltar; ?>" class="btn btn-warning">
                                    <i class="fas fa-arrow-left mr-1"></i> Voltar ao Histórico
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
