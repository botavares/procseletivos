<?php
$erros = session('errors') ?? [];
?>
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
						<li class="breadcrumb-item active"><?php echo esc($acao === 'create' ? 'Novo' : 'Alterar') ?></li>
					</ol>
				</div>
			</div>
		</div>
	</section>

	<section class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-md-12">
					<?php if (!empty($erros['erro'])): ?>
						<div class="alert alert-danger"><?= esc($erros['erro']) ?></div>
					<?php endif; ?>

					<div class="card card-outline card-primary">
						<div class="card-header">
							<h3 class="card-title">Dados do Contrato</h3>
						</div>
						<form method="POST" action="<?php echo base_url_adm($acao === 'create' ? 'Contratos/registrar' : 'Contratos/alterar') ?>" id="formContrato">
							<div class="card-body">
								<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
								<input type="hidden" name="pk_id_contrato" value="<?php echo old('pk_id_contrato', $contrato->pk_id_contrato ?? '') ?>" />

								<div class="row">
									<div class="col-md-2">
										<div class="form-group">
											<label>Número</label>
											<input type="number" name="nm_numero_contrato" class="form-control" value="<?php echo old('nm_numero_contrato', $numeroContrato ?? '') ?>" required />
										</div>
									</div>
									<div class="col-md-2">
										<div class="form-group">
											<label>Ano</label>
											<input type="number" name="nm_ano_contrato" class="form-control" value="<?php echo old('nm_ano_contrato', $anoContrato ?? date('Y')) ?>" required />
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<label>Processo Seletivo</label>
											<select name="fk_id_processo" class="form-control select2" required>
												<option value="">Selecione</option>
												<?php foreach ($processos as $p): ?>
													<option value="<?php echo $p->pk_id_processo ?>" <?php echo old('fk_id_processo', $contrato->fk_id_processo ?? '') == $p->pk_id_processo ? 'selected' : '' ?>>
														<?php echo esc(($p->nm_numero_processo ?? '') . '/' . ($p->nm_ano_processo ?? '')) ?>
													</option>
												<?php endforeach; ?>
											</select>
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<label>Cargo</label>
											<select name="fk_id_cargo" class="form-control select2" required>
												<option value="">Selecione</option>
													<?php foreach ($cargos as $c): ?>
														<option value="<?php echo $c->fk_id_cargo ?>" <?php echo old('fk_id_cargo', $contrato->fk_id_cargo ?? '') == $c->fk_id_cargo ? 'selected' : '' ?>>
															<?php echo esc($c->ds_nome_cargo ?? $c->fk_id_cargo) ?>
														</option>
													<?php endforeach; ?>
											</select>
										</div>
									</div>
								</div>

								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label>Código do Diário Oficial <span class="text-danger">*</span></label>
											<input type="text" name="ds_codigo_oficial" class="form-control" value="<?php echo old('ds_codigo_oficial', $contrato->ds_codigo_oficial ?? '') ?>" required />
										</div>
									</div>
								</div>

								<div class="row">
									<div class="col-md-6">
										<div class="form-group">
											<label>Candidato</label>
											<select name="fk_id_candidato" class="form-control select2" required>
												<option value="">Selecione</option>
													<?php if (!empty($candidato)): ?>
														<option value="<?php echo $candidato->pk_id_cadastrado ?>" selected>
															<?php echo esc(($candidato->ds_nome ?? $candidato->pk_id_cadastrado) . ' - CPF: ' . ($candidato->ds_cpf ?? '')) ?>
														</option>
													<?php endif; ?>
											</select>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-group">
											<label>Setor de Lotação</label>
											<select name="fk_id_setor" class="form-control select2" required>
												<option value="">Selecione</option>
												<?php foreach ($setores as $s): ?>
															<option value="<?php echo $s->pk_id_setor ?>" <?php echo old('fk_id_setor', $contrato->fk_id_setor ?? '') == $s->pk_id_setor ? 'selected' : '' ?>>
																<?php echo esc($s->ds_nome_setor ?? $s->pk_id_setor) ?>
															</option>
												<?php endforeach; ?>
											</select>
										</div>
									</div>
								</div>

								<div class="row">
									<div class="col-md-3">
										<div class="form-group">
											<label>Início</label>
											<input type="date" name="dt_data_inicio" class="form-control" value="<?php echo old('dt_data_inicio', $contrato->dt_data_inicio ?? '') ?>" required />
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<label>Término</label>
											<input type="date" name="dt_data_termino" class="form-control" value="<?php echo old('dt_data_termino', $contrato->dt_data_termino ?? '') ?>" />
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<label>Situação</label>
											<select name="ds_situacao" class="form-control" required>
													<?php foreach (\App\Enums\Admin\ContratoStatusEnum::options() as $opcao): ?>
														<option value="<?php echo $opcao['value'] ?>" <?php echo old('ds_situacao', $contrato->ds_situacao ?? '') == $opcao['value'] ? 'selected' : '' ?>>
															<?php echo esc($opcao['label']) ?>
														</option>
													<?php endforeach; ?>
											</select>
										</div>
									</div>
								</div>
							</div>

							<div class="card-footer">
								<a href="<?php echo base_url_adm('Contratos') ?>" class="btn btn-warning">
									<i class="fas fa-arrow-left"></i> Voltar
								</a>
								<button type="submit" class="btn btn-primary botao-refresh">
									<i class="fas fa-save"></i> Salvar
								</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>
