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
						<li class="breadcrumb-item active">Escolaridades</li>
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
								<a href="<?php echo base_url_adm('/Escolaridades/formularioCadastro') ?>" class="btn btn-primary btn-sm">
									<i class="fas fa-plus"></i> Adicionar Escolaridade
								</a>
							</div>
						</div>

						<div class="card-body p-2">
							<div class="d-flex align-items-center mb-2 px-1">
								<span class="text-muted mr-2"><i class="fas fa-filter"></i> Visualizar:</span>
							<div class="btn-group-toggle" data-toggle="buttons"
								data-iniciar="alternancia-grade"
								data-painel-padrao="#gridPorEscolaridade"
								data-painel-alternativo="#gridPorCargo"
								data-ajustar-tabela="#tabela-paginada-cargo">
								<label class="btn btn-outline-primary btn-sm active" data-modo-padrao>
									<input type="radio" name="modoGridEscolaridade" checked> Por Escolaridade
								</label>
								<label class="btn btn-outline-primary btn-sm" data-modo-alternativo>
									<input type="radio" name="modoGridEscolaridade"> Por Cargo
								</label>
							</div>
							</div>

							<div id="gridPorEscolaridade">
							<table id="tabela-paginada" class="table table-sm table-bordered table-striped table-hover minhaDataTable mb-0">
								<thead class="thead-light">
									<tr>
										<?php foreach ($titulosTabela as $tituloColuna): ?>
											<th class="text-center"><?php echo esc($tituloColuna) ?></th>
										<?php endforeach; ?>
										<th class="text-center" style="width: 70px;">Alterar</th>
										<th class="text-center" style="width: 70px;">Excluir</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($escolaridades as $item): ?>
										<tr>
											<td><?php echo esc($item->ds_nome_escolaridade) ?></td>
											<td><?php echo esc($item->ds_instrucao) ?></td>
											<td class="text-center"><?php echo esc($item->ds_nivel ?? '—') ?></td>
											<td>
												<?php $nomesCargos = array_values(array_filter(array_map('trim', explode(',', (string) ($item->ds_nome_cargo ?? ''))))); ?>
												<?php if ($nomesCargos === []): ?>
													<span class="badge badge-secondary">—</span>
												<?php else: ?>
													<?php foreach ($nomesCargos as $nomeCargo): ?>
														<span class="badge badge-light border shadow-sm mr-1 mb-1"><?php echo esc($nomeCargo) ?></span>
													<?php endforeach; ?>
												<?php endif; ?>
											</td>
											<td class="text-center">
												<a class="btn btn-info btn-sm" href="<?php echo base_url_adm('/Escolaridades/formularioAlteracao/' . $item->pk_id_escolaridade) ?>">
													<i class="fas fa-edit"></i>
												</a>
											</td>
											<td class="text-center">
												<button type="button" class="btn btn-danger btn-sm deleteItem" data-id="<?php echo $item->pk_id_escolaridade . '|' . $item->ds_nome_escolaridade ?>">
													<i class="fas fa-trash"></i>
												</button>
											</td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
							</div>

							<div id="gridPorCargo" style="display: none;">
								<table id="tabela-paginada-cargo" class="table table-sm table-bordered table-striped table-hover minhaDataTable mb-0">
									<thead class="thead-light">
										<tr>
											<?php foreach ($titulosTabelaCargo as $tituloColuna): ?>
												<th class="text-center"><?php echo esc($tituloColuna) ?></th>
											<?php endforeach; ?>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($escolaridadesPorCargo as $linha): ?>
											<tr>
												<td><?php echo esc($linha->ds_nome_cargo) ?></td>
												<td>
													<?php $nomesEscolaridades = array_values(array_filter(array_map('trim', explode(',', (string) ($linha->ds_escolaridades ?? ''))))); ?>
													<?php if ($nomesEscolaridades === []): ?>
														<span class="badge badge-secondary">Sem elegibilidade</span>
													<?php else: ?>
														<?php foreach ($nomesEscolaridades as $nomeEscolaridade): ?>
															<span class="badge badge-light border shadow-sm mr-1 mb-1"><?php echo esc($nomeEscolaridade) ?></span>
														<?php endforeach; ?>
													<?php endif; ?>
												</td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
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
			<form method="POST" action="<?php echo base_url_adm('Escolaridades/deletar') ?>">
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

<script src="<?= base_url('admin/js/gradeAlternanciaView.js') ?>"></script>
