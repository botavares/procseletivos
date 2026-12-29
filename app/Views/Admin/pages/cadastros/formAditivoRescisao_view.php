<?php
$erros = session('errors') ?? [];
$isAditivo = ($acao ?? 'aditivo') === 'aditivo';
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
						<li class="breadcrumb-item active"><?php echo esc($isAditivo ? 'Aditivo' : 'Rescisão') ?></li>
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
							<h3 class="card-title">Contrato: <?php echo esc(($contrato->nm_numero_contrato ?? '') . '/' . ($contrato->nm_ano_contrato ?? '')) ?> - <?php echo esc($contrato->candidato ?? '') ?></h3>
						</div>
						<form method="POST" action="<?php echo base_url_adm('Contratos/aditivarRescindir') ?>" id="formAditivoRescisao">
							<div class="card-body">
								<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
								<input type="hidden" name="pk_id_contrato" value="<?php echo old('pk_id_contrato', $contrato->pk_id_contrato ?? '') ?>" />
								<input type="hidden" name="acao" value="<?php echo esc($acao) ?>" />

							<?php if ($isAditivo): ?>
								<div class="row">
									<div class="col-md-4">
										<div class="form-group">
											<label>Código do Diário Oficial <span class="text-danger">*</span></label>
											<input type="text" name="ds_codigo_oficial" class="form-control" value="<?php echo old('ds_codigo_oficial') ?>" required />
										</div>
									</div>
									<div class="col-md-4">
										<div class="form-group">
											<label>Tipo de Aditivo <span class="text-danger">*</span></label>
											<select name="nm_tipo" class="form-control" required id="nm_tipo">
													<option value="">Selecione</option>
													<option value="1" <?php echo old('nm_tipo') == '1' ? 'selected' : '' ?>>Adição de tempo</option>
													<option value="2" <?php echo old('nm_tipo') == '2' ? 'selected' : '' ?>>Alteração de lotação</option>
												</select>
											</div>
										</div>
									</div>

									<div class="row" id="campos-tempo">
										<div class="col-md-3">
											<div class="form-group">
												<label>Nova data de início <span class="text-danger">*</span></label>
												<input type="date" name="dt_data_inicio" class="form-control" value="<?php echo old('dt_data_inicio', $contrato->dt_data_inicio ?? '') ?>" />
											</div>
										</div>
										<div class="col-md-3">
											<div class="form-group">
												<label>Novo término <span class="text-danger">*</span></label>
												<input type="date" name="ds_data_termino" class="form-control" value="<?php echo old('ds_data_termino', $contrato->dt_data_termino ?? '') ?>" />
											</div>
										</div>
									</div>

									<div class="row" id="campos-lotacao" style="display: none;">
										<div class="col-md-6">
											<div class="form-group">
												<label>Novo setor de lotação <span class="text-danger">*</span></label>
												<select name="fk_id_setor" class="form-control select2">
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
							<?php else: ?>
								<div class="row">
									<div class="col-md-4">
										<div class="form-group">
											<label>Código do Diário Oficial <span class="text-danger">*</span></label>
											<input type="text" name="ds_codigo_oficial" class="form-control" value="<?php echo old('ds_codigo_oficial') ?>" required />
										</div>
									</div>
									<div class="col-md-3">
										<div class="form-group">
											<label>Data da rescisão <span class="text-danger">*</span></label>
											<input type="date" name="dt_data_rescisao" class="form-control" value="<?php echo old('dt_data_rescisao') ?>" required />
										</div>
									</div>
								</div>
							<?php endif; ?>

									<div class="row">
										<div class="col-md-12">
											<div class="form-group">
												<label>Observação</label>
												<textarea name="ds_observacao" class="form-control" rows="3"><?php echo old('ds_observacao') ?></textarea>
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
		</div>
	</section>
</div>

<script <?= csp_script_nonce() ?>>
	document.addEventListener('DOMContentLoaded', function () {
		var tipo = document.getElementById('nm_tipo');
		if (!tipo) return;

		function toggleCampos() {
			var tempo = document.getElementById('campos-tempo');
			var lotacao = document.getElementById('campos-lotacao');
			if (tipo.value === '1') {
				tempo.style.display = 'flex';
				lotacao.style.display = 'none';
			} else if (tipo.value === '2') {
				tempo.style.display = 'none';
				lotacao.style.display = 'flex';
			} else {
				tempo.style.display = 'none';
				lotacao.style.display = 'none';
			}
		}

		tipo.addEventListener('change', toggleCampos);
		toggleCampos();
	});
</script>
