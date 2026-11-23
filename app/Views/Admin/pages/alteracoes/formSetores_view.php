<div class="content-wrapper">
	<section class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<div class="card">
						<div class="card-header">
							<h3 class="card-title">
							    <h1><?php echo $titulo?></h1>
								<?php if(session()->has('error')):?>
									<div class="porta-mensagem-fixa alert alert-danger col-md-12">
										<ul>
											<?php foreach(session()->getFlashdata('error') as $valueError): ?>
												<li class="text text-white text-center font22"><?php echo $valueError ?></li>
											<?php endforeach ?>
										</ul>
									</div>
								<?php endif ?>
                            </h3>
							
						</div>
						<div class="card-body">
							<form id="formSetores" class="formAdmin form-horizontal col-md-12 col-lg-12" method="POST" action="<?php echo base_url_adm()."/Setores/registrar"?>">

								<input type="hidden" name="action" value="update">
                                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
								<input type="hidden" name="pk_id_setor" value="<?= $dados->pk_id_setor ?>" />
                                
								<div class="form-group row">
									<label for="input-nome" class="col-form-label col-sm-2">Nome do Setor</label>
									<div class="col-sm-10">
                                    		<span class="text text-danger"><?php echo session()->getFlashdata('errors')['ds_nome_setor'] ?? ''?></span> 
                                        <input type="text" class="form-control" id="input-nome-setor" name="ds_nome_setor" value="<?php echo set_value('ds_nome_setor', $dados->ds_nome_setor);?>" required >
										<?php if(isset($error['ds_nome_setor'])):?>
											<span class="text text-danger"><?php echo $error['ds_nome_setor'] ?? ''?></span>
										<?php endif ?>
									</div>
								</div>

								<div class="form-group row">
									<label for="input-telefone" class="col-form-label col-sm-2">Telefone</label>
									<div class="col-sm-10">
                                    		<span class="text text-danger"><?php echo session()->getFlashdata('errors')['ds_telefone'] ?? ''?></span> 
                                        <input type="text" class="form-control input-telefone" id="input-telefone" name="ds_telefone" value="<?php echo set_value('ds_telefone', $dados->ds_telefone);?>" required >
										<?php if(isset($error['ds_telefone'])):?>
											<span class="text text-danger"><?php echo $error['ds_telefone'] ?? ''?></span>
										<?php endif ?>
									</div>
								</div>

								<div class="form-group row">
									<label for="input-email" class="col-form-label col-sm-2">E-mail</label>
									<div class="col-sm-10">
										<span class="text text-danger"><?php echo session()->getFlashdata('errors')['ds_email'] ?? ''?></span>
										<input type="email" class="form-control" id="input-email" name="ds_email" value="<?php echo set_value('ds_email', $dados->ds_email);?>" required>
									</div>
								</div>

								<div class="form-group row">
									<label for="input-secretaria" class="col-form-label col-sm-2">Secretaria</label>
									<div class="col-sm-10">
										<span class="text text-danger"><?php echo session()->getFlashdata('errors')['fk_id_secretaria'] ?? ''?></span>
										<select id="input-secretaria" class="form-control" name="pk_id_secretaria" required >
											<option value="">Selecione...</option>
											<?php foreach($secretarias as $secretaria): ?>
												<option value="<?php echo $secretaria->pk_id_secretaria?>" <?php if((old('pk_id_secretaria') ?: $dados->fk_id_secretaria) == $secretaria->pk_id_secretaria) echo('selected');?>><?php echo $secretaria->ds_nome_secretaria?></option>
											<?php endforeach ?>
										</select>
									</div>
								</div>

								<div class="form-group row">
									<label for="input-rua" class="col-form-label col-sm-2">Rua</label>
									<div class="col-sm-10">
										<span class="text text-danger"><?php echo session()->getFlashdata('errors')['ds_rua'] ?? ''?></span>
										<input type="text" class="form-control" id="input-rua" name="ds_rua" value="<?php echo set_value('ds_rua', $dados->ds_rua);?>" required>
									</div>
								</div>

								<div class="form-group row">
									<label for="input-numero" class="col-form-label col-sm-2">Número</label>
									<div class="col-sm-10">
										<span class="text text-danger"><?php echo session()->getFlashdata('errors')['ds_numero'] ?? ''?></span>
										<input type="text" class="form-control" id="input-numero" name="ds_numero" value="<?php echo set_value('ds_numero', $dados->ds_numero);?>" required>
									</div>
								</div>

								<div class="form-group row">
									<label for="input-complemento" class="col-form-label col-sm-2">Complemento</label>
									<div class="col-sm-10">
										<span class="text text-danger"><?php echo session()->getFlashdata('errors')['ds_complemento'] ?? ''?></span>
										<input type="text" class="form-control" id="input-complemento" name="ds_complemento" value="<?php echo set_value('ds_complemento', $dados->ds_complemento);?>">
									</div>
								</div>

								<div class="form-group row">
									<label for="input-bairro" class="col-form-label col-sm-2">Bairro</label>
									<div class="col-sm-10">
										<span class="text text-danger"><?php echo session()->getFlashdata('errors')['ds_bairro'] ?? ''?></span>
										<input type="text" class="form-control" id="input-bairro" name="ds_bairro" value="<?php echo set_value('ds_bairro', $dados->ds_bairro);?>" required>
									</div>
								</div>

								<div class="form-group row">
									<label for="input-texto-atendimento" class="col-form-label col-sm-2">Texto de Atendimento</label>
									<div class="col-sm-10">
										<span class="text text-danger"><?php echo session()->getFlashdata('errors')['ds_texto_atendimento'] ?? ''?></span>
										<textarea class="form-control" id="input-texto-atendimento" name="ds_texto_atendimento" rows="3"><?php echo set_value('ds_texto_atendimento', $dados->ds_texto_atendimento);?></textarea>
									</div>
								</div>
								
								<hr>

								<div class="card-footer">
									<div class="form-group">
										<div class="col-md-8 col-sm-8 col-xs-12 col-md-offset-1">
											<a href="<?php echo base_url_adm("Setores")?>" type="button" class="btn btn-warning" data-dismiss="modal">Voltar</a>
											<button type="reset" class="btn btn-primary">Limpar</button>
											<button type="submit" class="btn btn-success">Salvar</button>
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
