
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand -->
    <a href="<?php echo base_url_adm('Dashboard') ?>" class="brand-link d-flex align-items-center">
        <img src="<?php echo base_url('admin/external/img/logo/brasao.png') ?>" alt="Brasão" class="brand-image img-circle elevation-3">
        <span class="brand-text font-weight-light font14">Processos Seletivos</span>
    </a>

    <div class="sidebar">
        <!-- User panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <i class="fas fa-user-circle fa-2x text-white"></i>
            </div>
            <div class="info">
                <a href="#" class="d-block"><?php echo esc(session('nome') ?? 'Usuário') ?></a>
                <small class="text-muted"><?php echo esc(session('nick') ?? '') ?></small>
            </div>
        </div>

        <!-- Sidebar Search -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Pesquisar" aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
            </div>
        </div>
    </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <li class="nav-item">
                    <a href="<?php echo base_url_adm('Dashboard') ?>" class="nav-link">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Início</p>
                    </a>
                </li>

                <?php
                $temProcessos      = pode_acessar_area(App\Enums\Admin\ServicoEnum::Processos);
                $temCandidatos     = pode_acessar_area(App\Enums\Admin\ServicoEnum::Candidatos);
                $temClassificacao  = pode_acessar_area(App\Enums\Admin\ServicoEnum::Classificacao);
                $temConvocacao     = pode_acessar_area(App\Enums\Admin\ServicoEnum::Convocacao);
                $temContratos      = pode_acessar_area(App\Enums\Admin\ServicoEnum::Contratos);
                $ehAdministrador   = session('administrador') == '1';
                $temCargos         = pode_acessar_area(App\Enums\Admin\ServicoEnum::Cargos);
                $temExperiencias   = pode_acessar_area(App\Enums\Admin\ServicoEnum::Experiencias);
                $temEscolaridades  = pode_acessar_area(App\Enums\Admin\ServicoEnum::Escolaridades);
                $temCursos         = pode_acessar_area(App\Enums\Admin\ServicoEnum::Cursos);
                $temCriterios      = pode_acessar_area(App\Enums\Admin\ServicoEnum::Criterios);
                $temCadastroBasico = $temCargos || $temExperiencias || $temEscolaridades || $temCursos || $temCriterios;
                $temAlgumServico   = $temProcessos || $temCandidatos || $temClassificacao || $temConvocacao || $temContratos || $ehAdministrador || $temCadastroBasico;

                // Rota atual: auto-abertura do grupo e destaque do item ativo.
                $rotaUri    = service('uri')->getPath();
                $prefixoBase = rtrim((string) parse_url((string) base_url(), PHP_URL_PATH), '/');
                $pathAtual   = str_replace('//', '/', $prefixoBase . '/' . ltrim((string) $rotaUri, '/'));
                $estaNaRota  = static function (string $rota) use ($pathAtual): bool {
                    $rel = rtrim((string) parse_url((string) base_url_adm($rota), PHP_URL_PATH), '/');

                    return $rel !== '' && ($pathAtual === $rel || str_starts_with($pathAtual, $rel . '/'));
                };
                ?>

                <?php if ($temAlgumServico): ?>
                    <li class="nav-header text-uppercase">Serviços</li>
                <?php endif; ?>

                <?php
                $mostraProcessosMenu  = $temProcessos || $ehAdministrador;
                $mostraCandidatosMenu = $temCandidatos || $ehAdministrador;
                $grupoProcessoAberto  = $estaNaRota('ProcessosSeletivos') || $estaNaRota('Candidatos') || $estaNaRota('Recursos');
                $totalItensProcesso   = ($mostraProcessosMenu ? 1 : 0) + ($mostraCandidatosMenu ? 3 : 0);
                ?>

                <?php if ($totalItensProcesso === 1): ?>
                    <?php if ($mostraProcessosMenu): ?>
                        <li class="nav-item">
                            <a href="<?php echo base_url_adm('ProcessosSeletivos') ?>" class="nav-link<?= $estaNaRota('ProcessosSeletivos') ? ' active' : '' ?>">
                                <i class="nav-icon fas fa-bullhorn"></i>
                                <p>Processos Seletivos</p>
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a href="#" class="nav-link" data-toggle="modal" data-target="#escolhaProcessos">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Candidatos</p>
                            </a>
                        </li>
                    <?php endif; ?>
                <?php elseif ($totalItensProcesso >= 2): ?>
                    <li class="nav-item has-treeview<?= $grupoProcessoAberto ? ' menu-open' : '' ?>">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-bullhorn"></i>
                            <p>
                                Processos Seletivos
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <?php if ($mostraProcessosMenu): ?>
                                <li class="nav-item<?= $estaNaRota('ProcessosSeletivos') ? ' active' : '' ?>">
                                    <a href="<?php echo base_url_adm('ProcessosSeletivos') ?>" class="nav-link<?= $estaNaRota('ProcessosSeletivos') ? ' active' : '' ?>">
                                        <i class="nav-icon fas fa-tasks"></i>
                                        <p>Processos</p>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if ($mostraCandidatosMenu): ?>
                                <li class="nav-item">
                                    <a href="#" class="nav-link" data-toggle="modal" data-target="#escolhaProcessos">
                                        <i class="nav-icon fas fa-users"></i>
                                        <p>Candidatos</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="#" class="nav-link" data-toggle="modal" data-target="#escolhaRecursos">
                                        <i class="nav-icon fas fa-gavel"></i>
                                        <p>Recursos</p>
                                    </a>
                                </li>

                                <li class="nav-item<?= $estaNaRota('Recursos') ? ' active' : '' ?>">
                                    <a href="<?php echo base_url_adm('Recursos/historico') ?>" class="nav-link<?= $estaNaRota('Recursos') ? ' active' : '' ?>">
                                        <i class="nav-icon fas fa-history"></i>
                                        <p>Histórico de Recursos</p>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php
                $mostraClassificacaoMenu = (bool) session('logged_in');
                $mostraConvocacaoMenu    = $temConvocacao || $ehAdministrador;
                $grupoConvocaAberto      = $estaNaRota('Classificacoes') || $estaNaRota('Convocados');
                $totalItensConvoca       = ($mostraClassificacaoMenu ? 1 : 0) + ($mostraConvocacaoMenu ? 1 : 0);
                ?>

                <?php if ($totalItensConvoca === 1 && $mostraClassificacaoMenu): ?>
                    <li class="nav-item<?= $estaNaRota('Classificacoes') ? ' active' : '' ?>">
                        <a href="#" class="nav-link<?= $estaNaRota('Classificacoes') ? ' active' : '' ?>" data-toggle="modal" data-target="#escolhaRelatorioClassificacao">
                            <i class="nav-icon fas fa-trophy"></i>
                            <p>Classificação por Cargo</p>
                        </a>
                    </li>
                <?php elseif ($totalItensConvoca === 1 && $mostraConvocacaoMenu): ?>
                    <li class="nav-item">
                        <a href="#" class="nav-link" data-toggle="modal" data-target="#escolhaConvocacao">
                            <i class="nav-icon fas fa-bullhorn"></i>
                            <p>Convocação</p>
                        </a>
                    </li>
                <?php elseif ($totalItensConvoca >= 2): ?>
                    <li class="nav-item has-treeview<?= $grupoConvocaAberto ? ' menu-open' : '' ?>">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-envelope-open-text"></i>
                            <p>
                                Classificação e Convocação
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <?php if ($mostraClassificacaoMenu): ?>
                                <li class="nav-item<?= $estaNaRota('Classificacoes') ? ' active' : '' ?>">
                                    <a href="#" class="nav-link<?= $estaNaRota('Classificacoes') ? ' active' : '' ?>" data-toggle="modal" data-target="#escolhaRelatorioClassificacao">
                                        <i class="nav-icon fas fa-trophy"></i>
                                        <p>Classificação por Cargo</p>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if ($mostraConvocacaoMenu): ?>
                                <li class="nav-item">
                                    <a href="#" class="nav-link" data-toggle="modal" data-target="#escolhaConvocacao">
                                        <i class="nav-icon fas fa-user-plus"></i>
                                        <p>Convocação</p>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </li>
                <?php endif; ?>

                <?php if ($temContratos || $ehAdministrador): ?>
                    <li class="nav-item<?= $estaNaRota('Contratos') ? ' active' : '' ?>">
                        <a href="<?php echo base_url_adm('Contratos') ?>" class="nav-link<?= $estaNaRota('Contratos') ? ' active' : '' ?>">
                            <i class="nav-icon fas fa-file-contract"></i>
                            <p>Contratos</p>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if ($ehAdministrador || $temCadastroBasico): ?>

                    <li class="nav-item has-treeview<?= ($estaNaRota('Cargos') || $estaNaRota('Experiencias') || $estaNaRota('Escolaridades') || $estaNaRota('Aperfeicoamentos') || $estaNaRota('CriteriosAdicionais')) ? ' menu-open' : '' ?>">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-cogs"></i>
                            <p>
                                Painel de Controle
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <?php if ($ehAdministrador || $temCargos): ?>
                                <li class="nav-item<?= $estaNaRota('Cargos') ? ' active' : '' ?>">
                                    <a href="<?php echo base_url_adm('Cargos') ?>" class="nav-link<?= $estaNaRota('Cargos') ? ' active' : '' ?>">
                                        <i class="nav-icon fas fa-book"></i>
                                        <p>Cargos</p>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if ($ehAdministrador || $temExperiencias): ?>
                                <li class="nav-item<?= $estaNaRota('Experiencias') ? ' active' : '' ?>">
                                    <a href="<?php echo base_url_adm('Experiencias') ?>" class="nav-link<?= $estaNaRota('Experiencias') ? ' active' : '' ?>">
                                        <i class="nav-icon fas fa-briefcase"></i>
                                        <p>Experiências</p>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if ($ehAdministrador || $temEscolaridades): ?>
                                <li class="nav-item<?= $estaNaRota('Escolaridades') ? ' active' : '' ?>">
                                    <a href="<?php echo base_url_adm('Escolaridades') ?>" class="nav-link<?= $estaNaRota('Escolaridades') ? ' active' : '' ?>">
                                        <i class="nav-icon fas fa-graduation-cap"></i>
                                        <p>Escolaridades</p>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if ($ehAdministrador || $temCursos): ?>
                                <li class="nav-item<?= $estaNaRota('Aperfeicoamentos') ? ' active' : '' ?>">
                                    <a href="<?php echo base_url_adm('Aperfeicoamentos') ?>" class="nav-link<?= $estaNaRota('Aperfeicoamentos') ? ' active' : '' ?>">
                                        <i class="nav-icon fas fa-chalkboard-teacher"></i>
                                        <p>Cursos Aperf.</p>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <?php if ($ehAdministrador || $temCriterios): ?>
                                <li class="nav-item<?= $estaNaRota('CriteriosAdicionais') ? ' active' : '' ?>">
                                    <a href="<?php echo base_url_adm('CriteriosAdicionais') ?>" class="nav-link<?= $estaNaRota('CriteriosAdicionais') ? ' active' : '' ?>">
                                        <i class="nav-icon fas fa-clipboard-check"></i>
                                        <p>Critérios Adicionais</p>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </li>

                <?php endif; ?>

                <?php if ($ehAdministrador || session('eh_super_admin')): ?>

                    <?php
                    $grupoAdmAberto = $estaNaRota('Secretarias') || $estaNaRota('Setores') || $estaNaRota('UsuariosServicos');
                    ?>

                    <li class="nav-item has-treeview<?= $grupoAdmAberto ? ' menu-open' : '' ?>">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-users-cog"></i>
                            <p>
                                Administração
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <?php if ($ehAdministrador): ?>
                                <li class="nav-item<?= $estaNaRota('Secretarias') ? ' active' : '' ?>">
                                    <a href="<?php echo base_url_adm('Secretarias') ?>" class="nav-link<?= $estaNaRota('Secretarias') ? ' active' : '' ?>">
                                        <i class="nav-icon fas fa-building"></i>
                                        <p>Secretarias</p>
                                    </a>
                                </li>

                                <li class="nav-item<?= $estaNaRota('Setores') ? ' active' : '' ?>">
                                    <a href="<?php echo base_url_adm('Setores') ?>" class="nav-link<?= $estaNaRota('Setores') ? ' active' : '' ?>">
                                        <i class="nav-icon fas fa-sitemap"></i>
                                        <p>Setores</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="#" class="nav-link" data-toggle="modal" data-target="#relatorios">
                                        <i class="nav-icon fas fa-file-alt"></i>
                                        <p>Relatórios</p>
                                    </a>
                                </li>
                            <?php endif; ?>

                            <?php if (session('eh_super_admin')): ?>
                                <li class="nav-item<?= $estaNaRota('UsuariosServicos') ? ' active' : '' ?>">
                                    <a href="<?php echo base_url_adm('UsuariosServicos') ?>" class="nav-link<?= $estaNaRota('UsuariosServicos') ? ' active' : '' ?>">
                                        <i class="nav-icon fas fa-user-lock"></i>
                                        <p>Controle de Acesso</p>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </li>

                <?php endif; ?>

                <li class="nav-item">
                    <a href="<?php echo base_url_adm('Login/formAlterarSenha') ?>" class="nav-link">
                        <i class="nav-icon fas fa-key"></i>
                        <p>Altere sua senha</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>

<!-- MODAL RELATÓRIOS -->
<div class="modal fade" id="relatorios" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title d-flex align-items-center" id="modalLabel">
                    <i class="fas fa-file-text-o mr-2"></i> Relatórios
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-3 text-center">
                    Selecione o relatório que deseja emitir
                </p>
                <div class="list-group">
                    <div class="mb-2">
                        <a href="#"
                           data-toggle="modal"
                           data-target="#escolhaRelatorioClassificacao"
                           data-dismiss="modal"
                           class="list-group-item list-group-item-action d-flex align-items-center">
                            <i class="fas fa-trophy fa-lg text-warning mr-3"></i>
                            <div>
                                <strong>Classificação por Cargo</strong><br>
                                <small class="text-muted">Gerar classificação em PDF ou CSV</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">
                    <i class="fa fa-arrow-left"></i> Retornar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL CLASSIFICAÇÃO POR CARGO -->
<div class="modal fade" id="escolhaRelatorioClassificacao" tabindex="-1" role="dialog" aria-labelledby="modalClassLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg">
            <div class="modal-header bg-warning">
                <h5 class="modal-title d-flex align-items-center" id="modalClassLabel">
                    <i class="fas fa-trophy mr-2"></i> Classificação por Cargo
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="formRelatorioClassificacao">
                    <input type="hidden" id="csrf-classificacao" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                    <div class="form-group">
                        <label for="processo-classificacao">Processo Seletivo</label>
                        <select class="form-control" id="processo-classificacao" name="processo" required>
                            <option value="">Selecione um Processo Seletivo</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="cargo-class">Cargo</label>
                        <select class="form-control" id="cargo-class" name="cargo" required disabled>
                            <option value="">Selecione um cargo</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">
                    <i class="fa fa-arrow-left"></i> Retornar
                </button>
                <a href="#" id="btn-gerar-pdf" class="btn btn-danger disabled" target="_blank" onclick="return validarFormClass();">
                    <i class="fas fa-file-pdf"></i> PDF
                </a>
                <a href="#" id="btn-gerar-csv" class="btn btn-success disabled" target="_blank" onclick="return validarFormClass();">
                    <i class="fas fa-file-excel"></i> CSV
                </a>
            </div>
        </div>
    </div>
</div>
