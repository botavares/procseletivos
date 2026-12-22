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
						<li class="breadcrumb-item active">Processos Seletivos</li>
					</ol>
				</div>
			</div>
		</div>
	</section>

	<section class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<?php if (session()->has('mensagemError')): ?>
						<div class="alert alert-danger alert-dismissible fade show mb-3 py-2">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							<?= esc(session('mensagemError')) ?>
						</div>
					<?php endif; ?>
					<?php if (session()->has('mensagemSuccess')): ?>
						<div class="alert alert-success alert-dismissible fade show mb-3 py-2">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							<?= esc(session('mensagemSuccess')) ?>
						</div>
					<?php endif; ?>

					<div class="card card-outline card-primary">
						<div class="card-header d-flex justify-content-between align-items-center py-2">
							<div class="d-flex">
								<a href="<?php echo base_url_adm('Dashboard') ?>" class="btn btn-warning btn-sm mr-2">
									<i class="fas fa-arrow-left"></i> Voltar
								</a>
								<?php if ($podeCriar): ?>
									<a href="<?php echo base_url_adm('ProcessosSeletivos/formularioCadastro') ?>" class="btn btn-primary btn-sm">
										<i class="fas fa-plus"></i> Adicionar Processo Seletivo
									</a>
								<?php endif; ?>
							</div>
						</div>

						<div class="card-body p-2">
							<table id="tabela-paginada" class="table table-sm table-bordered table-striped table-hover minhaDataTable mb-0">
								<thead class="thead-light">
									<tr>
										<th class="text-center">Processo Seletivo</th>
										<th class="text-center">Situação</th>
										<th class="text-center">Início</th>
										<th class="text-center">Término</th>
										<th class="text-center" style="width: 100px;">Alterar</th>
										<th class="text-center" style="width: 100px;">Documentos</th>
										<th class="text-center" style="width: 100px;">Vincular Cargos</th>
										<th class="text-center" style="width: 70px;">Excluir</th>
									</tr>
									</thead>
									<tbody>
										<?php foreach ($processos as $proc): ?>
												<tr>
													<td class="text-center">
														<?= esc(formatarNumeroEdital(($proc->nm_numero_processo ?? '') . ($proc->nm_ano_processo ?? ''))) ?>
														<?php if (!empty($proc->alertas)): ?>
															<i class="fas fa-exclamation-triangle text-danger ml-1" title="<?= esc(implode(' | ', $proc->alertas)) ?>"></i>
														<?php endif; ?>
													</td>
													<td class="text-center"><?= esc($proc->situacao_label ?? $proc->nm_situacao) ?></td>
													<td class="text-center"><?= esc($proc->dt_inicio_inscricao ? date('d/m/Y', strtotime($proc->dt_inicio_inscricao)) : '-') ?></td>
													<td class="text-center"><?= esc($proc->dt_fim_inscricao ? date('d/m/Y', strtotime($proc->dt_fim_inscricao)) : '-') ?></td>

											<td class="text-center">
												<?php if ($podeAlterar): ?>
													<a class="btn btn-info btn-sm" href="<?php echo base_url_adm('ProcessosSeletivos/formularioAlteracao/' . $proc->pk_id_processo) ?>">
														<i class="fas fa-edit"></i>
													</a>
												<?php endif; ?>
											</td>
											
											<td class="text-center">
												<?php if ($podeDocumentos): ?>
													<a class="btn btn-primary btn-sm" href="<?php echo base_url_adm('ProcessosDocumentos/formularioCadastro/' . $proc->pk_id_processo) ?>" title="Documentos">
														<i class="fas fa-file-alt"></i>
													</a>
												<?php endif; ?>
											</td>

											<td class="text-center">
												<?php if ($podeVincularCargos): ?>
													<a class="btn btn-success btn-sm" href="<?php echo base_url_adm('ProcessosCargos/vincular/' . $proc->pk_id_processo . '/from/lista') ?>" title="Vincular cargos">
														<i class="fas fa-link"></i>
													</a>
												<?php endif; ?>
											</td>
											
											<td class="text-center">
												<?php if ($podeExcluir): ?>
													<button type="button" class="btn btn-danger btn-sm deleteItem"
															data-id="<?php echo $proc->pk_id_processo . '|' . formatarNumeroEdital(($proc->nm_numero_processo ?? '') . ($proc->nm_ano_processo ?? '')) ?>">
															<i class="fas fa-trash"></i>
														</button>
												<?php endif; ?>
											</td>
											</tr>
										<?php endforeach; ?>
									</tbody>
										</table>

										<?php if (!empty($processos)): ?>
											<?php
											$processosComAlertas = array_filter($processos, static fn ($p) => !empty($p->alertas));
											if (!empty($processosComAlertas)):
											?>
												<div class="alert alert-danger mt-2 mb-0 py-2">
													<i class="fas fa-exclamation-triangle"></i> <strong>Atenção:</strong> os processos abaixo não estão aptos para exibição pública:
													<ul class="mb-0 mt-1 pl-4">
														<?php foreach ($processosComAlertas as $proc): ?>
															<li>
																<strong><?= esc(formatarNumeroEdital(($proc->nm_numero_processo ?? '') . ($proc->nm_ano_processo ?? ''))) ?>:</strong>
																<?= esc(implode('; ', $proc->alertas)) ?>
															</li>
														<?php endforeach; ?>
													</ul>
												</div>
											<?php endif; ?>
										<?php endif; ?>
									</div>
								</div>
							</div>
						</div>
					</div>
				</section>
			</div>

<!-- Modal de Confirmação de Exclusão -->
<div class="modal fade" id="modalDeleteItens" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
	<div class="modal-dialog modal-sm modal-dialog-centered" role="document">
		<div class="modal-content">
			<form method="POST" action="<?php echo base_url_adm('ProcessosSeletivos/deletar') ?>">
				<div class="modal-header py-2">
					<h5 class="modal-title" id="modalLabel"><i class="fas fa-exclamation-triangle text-danger mr-2"></i>Excluir</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body py-3">
					<input id="chavePrimaria" type="hidden" name="chavePrimaria" />
					<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
					<p class="mb-0">Deseja realmente excluir <strong id="nomeItem"></strong>?</p>
				</div>
				<div class="modal-footer py-2">
					<button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancelar</button>
					<button type="submit" class="btn btn-danger btn-sm botao-refresh">Excluir</button>
				</div>
			</form>
		</div>
	</div>
</div>
