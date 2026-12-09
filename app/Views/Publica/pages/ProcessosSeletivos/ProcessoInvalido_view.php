<?php
/**
 * View exibida quando o processo seletivo solicitado nao existe,
 * foi removido ou esta com situacao invalida.
 */
?>
<div class="pagina-processos">
    <nav aria-label="Breadcrumb" class="pagina-crumb">
        <a href="<?= base_url('/') ?>">Início</a> <span>›</span>
        <a href="<?= base_url('Editais') ?>">Editais (Processos Seletivos)</a> <span>›</span>
        <span aria-current="page">Processo inválido</span>
    </nav>

    <div class="container py-5 text-center">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="alert alert-warning" role="alert">
                    <h1 class="h4 mb-3">Processo inválido ou cancelado</h1>
                    <p class="mb-4">
                        O processo seletivo que você tentou acessar não está disponível.
                        Ele pode ter sido removido, cancelado ou o link está incorreto.
                    </p>
                    <a href="<?= base_url('Editais') ?>" class="btn btn-primary">
                        Voltar para os editais
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
