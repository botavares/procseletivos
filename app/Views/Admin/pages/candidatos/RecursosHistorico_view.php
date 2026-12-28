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
                        <?php if (!empty($dadosCandidato)): ?>
                            <li class="breadcrumb-item">
                                <a href="<?php echo base_url_adm('Candidatos/' . $dadosCandidato['idProcesso'] . '/' . $dadosCandidato['idCargo']) ?>">Candidatos</a>
                            </li>
                        <?php endif; ?>
                        <li class="breadcrumb-item active">Histórico de Recursos</li>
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
                        <?php if (!empty($dadosCandidato)): ?>
                            <a href="<?php echo base_url_adm('Candidatos/' . $dadosCandidato['idProcesso'] . '/' . $dadosCandidato['idCargo']); ?>"
                               class="btn btn-warning btn-sm">
                                <i class="fas fa-arrow-left mr-1"></i> Voltar
                            </a>
                        <?php else: ?>
                            <a href="<?php echo base_url_adm('Dashboard'); ?>"
                               class="btn btn-warning btn-sm">
                                <i class="fas fa-arrow-left mr-1"></i> Voltar
                            </a>
                        <?php endif; ?>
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

                    <!-- HISTÓRICO DE RECURSOS -->
                    <div class="card card-outline card-primary shadow-sm">
                        <!-- HEADER -->
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title m-0">
                                <i class="fas fa-history mr-2"></i>
                                Histórico de Alterações
                            </h3>
                        </div>

                        <!-- FILTROS -->
                        <div class="card-body">
                            <form method="POST" action="<?php echo base_url_adm('Recursos/historico'); ?>">
                                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Protocolo</label>
                                            <input type="text" name="protocolo" class="form-control" value="<?= $filtros['protocolo'] ?? '' ?>" placeholder="Nº do Protocolo">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Candidato (Nome ou CPF)</label>
                                            <input type="text" name="candidato" class="form-control" value="<?= $filtros['candidato'] ?? '' ?>" placeholder="Nome ou CPF">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Data Início</label>
                                            <input type="date" name="data_inicio" class="form-control" value="<?= $filtros['data_inicio'] ?? '' ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Data Fim</label>
                                            <input type="date" name="data_fim" class="form-control" value="<?= $filtros['data_fim'] ?? '' ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <div class="form-group w-100">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="fas fa-search mr-1"></i> Filtrar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Processo Seletivo</label>
                                            <select name="processo" class="form-control">
                                                <option value="">Todos</option>
                                                <?php foreach($processos as $processo): ?>
                                                <option value="<?= $processo->pk_id_processo ?>" <?php echo (isset($filtros['processo']) && $filtros['processo'] == $processo->pk_id_processo) ? 'selected' : ''; ?>>
                                                    <?= esc(formatarNumeroEdital((int)$processo->nm_numero_processo * 10000 + (int)$processo->nm_ano_processo)) ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Cargo</label>
                                            <select name="cargo" class="form-control">
                                                <option value="">Todos</option>
                                                <?php foreach($cargos as $cargo): ?>
                                                    <option value="<?= $cargo->pk_id_cargo ?>" <?php echo (isset($filtros['cargo']) && $filtros['cargo'] == $cargo->pk_id_cargo) ? 'selected' : ''; ?>>
                                                        <?= esc($cargo->ds_nome_cargo) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <div class="form-group w-100">
                                            <a href="<?php echo base_url_adm('Recursos/historico'); ?>" class="btn btn-secondary w-100">
                                                <i class="fas fa-eraser mr-1"></i> Limpar
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            <hr>

                            <!-- RESULTADOS -->
                            <?php if (!empty($historico)): ?>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover table-sm">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th>Protocolo</th>
                                                <th class="text-nowrap">Candidato</th>
                                                <th>Edital</th>
                                                <th>Cargo</th>
                                                <th>Campo Alterado</th>
                                                <th>Tipo</th>
                                                <th>Valor Antigo</th>
                                                <th>Valor Novo</th>
                                                <th>Observação</th>
                                                <th>Responsável</th>
                                                <th class="text-center">Ações</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($historico as $item): ?>
                                                <?php
                                                    $tipoClass = [
                                                        'alterado'   => 'badge-warning',
                                                        'inserido'   => 'badge-success',
                                                        'removido'   => 'badge-danger',
                                                        'indeferido' => 'badge-dark'
                                                    ][$item->ds_tipo] ?? 'badge-secondary';

                                                    $tipoLabel = [
                                                        'alterado'   => 'Alterado',
                                                        'inserido'   => 'Inserido',
                                                        'removido'   => 'Removido',
                                                        'indeferido' => 'Indeferido'
                                                    ][$item->ds_tipo] ?? $item->ds_tipo;
                                                ?>
                                                <tr>
                                                    <td><?= esc($item->ds_numero_protocolo) ?></td>
                                                    <td class="text-nowrap"><?= esc($item->ds_nome_candidato ?? 'N/A') ?></td>
                                                    <td><?= esc(formatarNumeroEdital($item->ds_numero_edital ?? '')) ?></td>
                                                    <td><?= esc($item->ds_nome_cargo ?? 'N/A') ?></td>
                                                    <td><?= esc($item->ds_nome_campo ?? 'Campo não encontrado') ?></td>
                                                    <td><span class="badge <?= $tipoClass ?>"><?= $tipoLabel ?></span></td>
                                                    <td class="text-center"><?= $item->ds_valor_antigo ?? '-' ?></td>
                                                    <td class="text-center"><?= $item->ds_valor_novo ?? '-' ?></td>
                                                    <td>
                                                        <?php if ($item->ds_tipo === 'indeferido' && !empty($item->ds_observacoes)): ?>
                                                            <span class="text-danger small"><i class="fas fa-ban mr-1"></i><?= esc(substr($item->ds_observacoes, 0, 100) . (strlen($item->ds_observacoes) > 100 ? '...': '')) ?></span>
                                                        <?php else: ?>
                                                            -
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= esc($item->ds_usuario_responsavel) ?></td>
                                                    <td class="text-center">
                                                        <a href="<?php echo base_url_adm('Recursos/detalhes/' . $item->pk_id_historico); ?>" class="btn btn-info btn-sm" title="Ver Detalhes">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle mr-2"></i>
                                    Nenhum registro encontrado com os filtros aplicados.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
