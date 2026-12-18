    <legend class="font-18 bold mrg-0">Escolaridade</legend>
    <hr>
    <div class="mrg-bottom-30">
        <fieldset class="experiencia">
            <div class="br-input mb-4 mt-4col-sm-10 col-lg-12">
                <label class="text-normal">Escolaridades mencionadas no edital: </label>

                <?php foreach($escolaridadesClassificatorias as $escolaridade):

                    $campoEscolaridade = "escolaridade".$escolaridade->fk_id_escolaridade;
                    $idEscolaridade = $escolaridade->fk_id_escolaridade;


                    // quantidade já cadastrada
                    $quantidade = $dadosEscolaridadeIndexado[$idEscolaridade] ?? 0;
                    if($quantidade > 0){
                        $checked = 'checked';
                    }else{
                        $checked = '';
                    }
                ?>

                    <!-- CHECKBOX -->
                    <?php if($escolaridade->ds_tipo_campo == "CHECK"): ?>
                        <div class="br-checkbox mt-3">
                            <input
                                type="checkbox"
                                id="checkbox-escolaridade<?= $idEscolaridade ?>"
                                name= "<?= $campoEscolaridade ?>"
                                value="1"
                                <?= $checked ?>
                            >
                            <label for="checkbox-escolaridade<?= $idEscolaridade ?>">
                                <?= $escolaridade->ds_nome_escolaridade ?><?php if($escolaridade->ds_instrucao): ?><i class = "fas fa-info-circle" aria-hidden="true" title="<?= $escolaridade->ds_instrucao ?>"></i><?php endif; ?>
                            </label>
                        </div>
                    <?php endif; ?>

                    <!-- INPUT NUMÉRICO -->
                    <?php if($escolaridade->ds_tipo_campo == "INPUT"): ?>
                        <div class="mt-3">
                            <label for="input-escolaridade<?= $idEscolaridade ?>" class="text-normal">
                                <?= $escolaridade->ds_nome_escolaridade ?>
                            </label><?php if($escolaridade->ds_instrucao): ?><i class = "fas fa-info-circle" aria-hidden="true" title="<?= $escolaridade->ds_instrucao ?>"></i><?php endif; ?>
                            <input
                                type="number"
                                min="0"
                                placeholder ="Total de cursos"
                                id="input-escolaridade<?= $idEscolaridade ?>"
                                name="escolaridade<?= $idEscolaridade ?>"
                                value="<?= old("escolaridade".$idEscolaridade, $quantidade) ?>"
                                class="form-control mt-2 col-sm-12 col-lg-4"
                            >
                        </div>
                        <span class="br-message info pdd-10"><div class="icon"><i class="fas fa-info-circle fa-lg" aria-hidden="true"></i></div>Será observada a pontuação máxima para cada escolaridade de acordo com o edital.</span>
                    <?php endif; ?>

                    <!-- SELECT (DROPDOWN) -->
                    <?php if($escolaridade->ds_tipo_campo == "SELECT"):
                        $minimoEscolaridade = (float) ($escolaridade->ds_pontuacao_minima ?: 1);
                        $maximoEscolaridade = (float) ($escolaridade->ds_pontuacao_maxima ?? 0);
                        $totalDeOpcoesEscolaridade = $minimoEscolaridade > 0 ? floor($maximoEscolaridade / $minimoEscolaridade) : 0;
                        $valorSelecionadoEscolaridade = old("escolaridade".$idEscolaridade, $quantidade);
                    ?>
                        <div class="br-input mt-3">
                            <label for="select-escolaridade<?= $idEscolaridade ?>" class="text-normal">
                                <?= $escolaridade->ds_nome_escolaridade ?><?php if($escolaridade->ds_instrucao): ?><i class = "fas fa-info-circle" aria-hidden="true" title="<?= $escolaridade->ds_instrucao ?>"></i><?php endif; ?>
                            </label>
                            <br>
                            <select
                                id="select-escolaridade<?= $idEscolaridade ?>"
                                name="escolaridade<?= $idEscolaridade ?>"
                                class="select-escolaridade form-control mt-2 col-sm-12 col-lg-4"
                            >
                                <option value="0" <?= (string)$valorSelecionadoEscolaridade === '0' ? 'selected' : '' ?>>Não possui</option>
                                <?php for($i = 1; $i <= $totalDeOpcoesEscolaridade; $i++): ?>
                                    <option value="<?= $i ?>" <?= (string)$valorSelecionadoEscolaridade === (string)$i ? 'selected' : '' ?>><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <span class="br-message info pdd-10"><div class="icon"><i class="fas fa-info-circle fa-lg" aria-hidden="true"></i></div>Selecione a quantidade conforme a pontuação máxima prevista no edital.</span>
                    <?php endif; ?>

                <?php endforeach; ?>

            </div>
        </fieldset>
    </div>
