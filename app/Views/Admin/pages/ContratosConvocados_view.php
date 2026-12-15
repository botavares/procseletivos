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
						<li class="breadcrumb-item"><a href="<?php echo base_url_adm('Contratos') ?>">Contratos</a></li>
						<li class="breadcrumb-item active">Candidatos Convocados</li>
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
								<a href="<?php echo base_url_adm('Contratos') ?>" class="btn btn-warning btn-sm mr-2">
									<i class="fas fa-arrow-left"></i> Voltar
								</a>
							</div>
						</div>

							<div class="card-body p-2">
							<?php if (empty($convocados)): ?>
								<div class="alert alert-info mb-0">
									<i class="fas fa-info-circle"></i> Nenhum candidato convocado disponível para registro de contrato no momento.
								</div>
							<?php else: ?>
								<table id="tabela-paginada" class="table table-sm table-bordered table-striped table-hover minhaDataTable mb-0">
									<thead class="thead-light">
										<tr>
										<?php foreach ($titulosTabela as $tituloColuna): ?>
											<th class="text-center"><?php echo esc($tituloColuna) ?></th>
										<?php endforeach; ?>
										</tr>
									</thead>
									<tbody>
										<?php foreach ($convocados as $c): ?>
											<tr>
												<td><?php echo esc($c->ds_nome) ?></td>
												<td class="text-center"><?php echo esc($c->edital_convocacao) ?></td>
												<td class="text-center"><?php echo esc($c->ds_nome_cargo) ?></td>
												<td class="text-center">
													<a class="btn btn-success btn-sm" href="<?php echo base_url_adm("Contratos/formContratar/{$c->fk_id_candidato}?processo={$c->fk_id_processo}&cargo={$c->fk_id_cargo}") ?>">
														<i class="fas fa-file-signature"></i> Registrar Contrato
													</a>
												</td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>
