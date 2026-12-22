<div class="content-wrapper">
	<section class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<div class="card">
						<div class="card-header">
							<h3 class="card-title">
								<h1><?= esc($titulo) ?></h1>
							</h3>
						</div>

						<a href="<?= base_url_adm('UsuariosServicos') ?>" type="button" class="btn btn-warning col-md-2 mlef20 mtop10 chanfrado" data-dismiss="modal">Voltar</a>

						<?php if(session()->has('errors')): ?>
							<div class="alert alert-danger col-md-12">
								<ul>
									<?php foreach(session('errors') as $erro): ?>
										<li class="text text-white text-center font22"><?= esc($erro) ?></li>
									<?php endforeach; ?>
								</ul>
							</div>
						<?php endif; ?>

						<div class="card-body">
							<form id="formUsuariosServicos" class="formAdmin form-horizontal col-md-12 col-lg-12" method="POST" action="<?= base_url_adm('UsuariosServicos/registrar') ?>">
								<input type="hidden" name="action" value="<?= esc($acao) ?>">
								<input type="hidden" name="pk_id_user" value="<?= (int) ($dados->pk_id_user ?? 0) ?>" />
								<input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />

								<div class="form-group row">
									<label for="input-nome" class="col-form-label col-sm-2">Nome</label>
									<div class="col-sm-10">
										<input type="text" class="form-control" id="input-nome" name="ds_nome_user" value="<?= esc(old('ds_nome_user', $dados->ds_nome_user ?? '')) ?>" required>
									</div>
								</div>

								<div class="form-group row">
									<label for="input-nick" class="col-form-label col-sm-2">Usuário</label>
									<div class="col-sm-10">
										<input type="text" class="form-control" id="input-nick" name="ds_nick_user" value="<?= esc(old('ds_nick_user', $dados->ds_nick_user ?? '')) ?>" required>
									</div>
								</div>

								<div class="form-group row">
									<label for="input-email" class="col-form-label col-sm-2">E-mail</label>
									<div class="col-sm-10">
										<input type="email" class="form-control" id="input-email" name="ds_email_user" value="<?= esc(old('ds_email_user', $dados->ds_email_user ?? '')) ?>" required>
									</div>
								</div>

								<?php if($acao === 'create'): ?>
								<div class="form-group row">
									<label for="input-senha" class="col-form-label col-sm-2">Senha</label>
									<div class="col-sm-10">
										<input type="password" class="form-control" id="input-senha" name="ds_senha_user" required minlength="6">
									</div>
								</div>

								<div class="form-group row">
									<label for="input-confirma-senha" class="col-form-label col-sm-2">Confirme a Senha</label>
									<div class="col-sm-10">
										<input type="password" class="form-control" id="input-confirma-senha" name="ds_confirma_senha" required>
									</div>
								</div>
								<?php else: ?>
								<div class="form-group row">
									<label for="input-senha" class="col-form-label col-sm-2">Nova Senha</label>
									<div class="col-sm-10">
										<input type="password" class="form-control" id="input-senha" name="ds_senha_user" minlength="6">
										<small class="form-text text-muted">Deixe em branco para manter a senha atual.</small>
									</div>
								</div>

								<div class="form-group row">
									<label for="input-confirma-senha" class="col-form-label col-sm-2">Confirme a Nova Senha</label>
									<div class="col-sm-10">
										<input type="password" class="form-control" id="input-confirma-senha" name="ds_confirma_senha">
									</div>
								</div>
								<?php endif; ?>

								<div class="form-group row">
									<label for="input-status" class="col-form-label col-sm-2">Status</label>
									<div class="col-sm-10">
										<select id="input-status" class="form-control" name="ds_status_user" required>
											<option value="1" <?= old('ds_status_user', $dados->ds_status_user ?? '1') === '1' ? 'selected' : '' ?>>Ativo</option>
											<option value="0" <?= old('ds_status_user', $dados->ds_status_user ?? '1') === '0' ? 'selected' : '' ?>>Inativo</option>
										</select>
									</div>
								</div>

								<div class="form-group row">
									<label for="input-administrador" class="col-form-label col-sm-2">Administrador</label>
									<div class="col-sm-10">
										<select id="input-administrador" class="form-control" name="ds_administrador" required>
											<option value="0" <?= old('ds_administrador', $dados->ds_administrador ?? '0') === '0' ? 'selected' : '' ?>>Não</option>
											<option value="1" <?= old('ds_administrador', $dados->ds_administrador ?? '0') === '1' ? 'selected' : '' ?>>Sim</option>
										</select>
									</div>
								</div>

								<?php if (session('eh_super_admin')): ?>
								<div class="form-group row">
									<label for="input-super-admin" class="col-form-label col-sm-2">Super Admin</label>
									<div class="col-sm-10">
										<select id="input-super-admin" class="form-control" name="fl_super_admin" required>
											<option value="0" <?= old('fl_super_admin', $dados->fl_super_admin ?? '0') === '0' ? 'selected' : '' ?>>Não</option>
											<option value="1" <?= old('fl_super_admin', $dados->fl_super_admin ?? '0') === '1' ? 'selected' : '' ?>>Sim</option>
										</select>
										<small class="form-text text-muted">Super admins ignoram permissões de serviço e acessam todas as secretarias.</small>
									</div>
								</div>
								<?php else: ?>
									<input type="hidden" name="fl_super_admin" value="<?= esc($dados->fl_super_admin ?? '0') ?>">
								<?php endif; ?>

								<input type="hidden" name="ds_perfil_user" value="0">

								<div class="form-group row">
									<label class="col-form-label col-sm-2">Permissões por Serviço</label>
									<div class="col-sm-10">
										<?php
										$ehAdmin = (($dados->ds_administrador ?? '0') === '1');
										$nomeServico = [];
										foreach ($servicos as $servico) {
											$nomeServico[(string) $servico->ds_codigo_servico] = $servico->ds_nome_servico;
										}
										?>
										<?php foreach($permissoesPorServico as $codigoServico => $permissoes): ?>
											<div class="card mb-2">
												<div class="card-header py-2">
													<strong><?= esc($nomeServico[$codigoServico] ?? ucfirst($codigoServico)) ?></strong>
													<?php if(isset($nomeServico[$codigoServico]) && $codigoServico): ?>
														<small class="text-muted">(<?= esc($codigoServico) ?>)</small>
													<?php endif; ?>
												</div>
												<div class="card-body py-2">
													<?php foreach($permissoes as $permissao): ?>
														<div class="form-check form-check-inline col-md-5 col-lg-4">
															<input class="form-check-input" type="checkbox" name="permissoes[]" id="permissao-<?= esc($permissao['value']) ?>" value="<?= esc($permissao['value']) ?>"
																<?= ($ehAdmin || in_array($permissao['value'], $permissoesUsuario, true)) ? 'checked' : '' ?>
																<?= $ehAdmin ? 'disabled' : '' ?>>
															<label class="form-check-label" for="permissao-<?= esc($permissao['value']) ?>">
																<?= esc($permissao['label']) ?>
															</label>
														</div>
													<?php endforeach; ?>
												</div>
											</div>
										<?php endforeach; ?>
										<?php if($ehAdmin): ?>
											<small class="form-text text-muted">Administradores possuem acesso a todas as permissões automaticamente.</small>
											<?php foreach($permissoesPorServico as $permissoes): ?>
												<?php foreach($permissoes as $permissao): ?>
													<input type="hidden" name="permissoes[]" value="<?= esc($permissao['value']) ?>">
												<?php endforeach; ?>
											<?php endforeach; ?>
										<?php endif; ?>
									</div>
								</div>

								<div class="card-footer">
									<div class="form-group">
										<div class="col-md-8 col-sm-8 col-xs-12 col-md-offset-1">
											<button type="submit" class="btn btn-success col-md-2">Salvar</button>
										</div>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>
