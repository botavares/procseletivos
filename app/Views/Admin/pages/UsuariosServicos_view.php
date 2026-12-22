<div class="content-wrapper">
	<section class="content-header">
		<div class="container-fluid">
			<div class="row mb-2">
				<div class="col-sm-6">
					<h1><?= esc($titulo) ?></h1>
				</div>
				<div class="col-sm-6">
					<ol class="breadcrumb float-sm-right">
						<li class="breadcrumb-item"><a href="<?= base_url_adm("Dashboard") ?>">Home</a></li>
						<li class="breadcrumb-item active">Serviços</li>
					</ol>
				</div>
			</div>
		</div>
	</section>

	<section class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<div class="card">
						<div class="card-header">
							<?php if(session()->has('mensagemError')): ?>
								<div class="porta-mensagem alert alert-danger col-md-12 font20 ta-center">
									<?= esc(session('mensagemError')) ?>
								</div>
							<?php endif; ?>
							<?php if(session()->has('mensagemSuccess')): ?>
								<div class="porta-mensagem alert alert-success col-md-12 font20 ta-center">
									<?= esc(session('mensagemSuccess')) ?>
								</div>
							<?php endif; ?>
						</div>

						<div class="card-body">
							<div class="row mb-3">
								<div class="col-12 text-right">
									<a href="<?= base_url_adm('UsuariosServicos/formularioCadastro') ?>" class="btn btn-success"><i class="fas fa-plus"></i> Novo Usuário</a>
								</div>
							</div>
							<table id="tabela-paginada" class="minhaDataTable table table-bordered table-striped">
								<thead>
									<tr>
										<?php for($i = 0, $j = count($titulosTabela); $i < $j; $i++): ?>
											<th align="center"><?= esc($titulosTabela[$i]) ?></th>
										<?php endfor; ?>
										<th>Alterar</th>
									</tr>
								</thead>
								<tbody>
									<?php foreach($usuarios as $usuario): ?>
										<tr>
											<td align="left"><?= esc($usuario->ds_nome_user) ?></td>
											<td align="left"><?= esc($usuario->ds_nick_user) ?></td>
											<td align="left"><?= esc($usuario->ds_email_user) ?></td>
											<td align="left"><?= ($usuario->ds_administrador === '1' ? 'Sim' : 'Não') ?></td>
											<td align="left"><?= ($usuario->ds_status_user === '1' ? 'Ativo' : 'Inativo') ?></td>
											<td align="center">
												<a href="<?= base_url_adm('UsuariosServicos/formularioAlteracao/' . $usuario->pk_id_user) ?>">
													<i class="fas fa-edit"></i>
												</a>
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
