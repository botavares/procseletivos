   <nav class="br-breadcrumb" aria-label="Breadcrumbs">
        <ol class="crumb-list" role="list">
            <li class="crumb home"><a class="br-button circle" href="<?php echo base_url("Home")?>"><span class="sr-only">Página inicial</span><i class="fas fa-home"></i></a></li>
            <li class="crumb" data-active="active"><i class="icon fas fa-chevron-right"></i><span tabindex="0" aria-current="page">Lista de Cadastrados (Página Atual)</span>
        </ol>
    </nav>
<?php $candidatos = $dados ?? [];
 $pag = $paginacao ?? [];
  $currentPage = $pag['paginaAtual'] ?? 1;
  $totalPages = $pag['totalPaginas'] ?? 1;
  $start = $pag['inicio'] ?? 1;
  $end = $pag['fim'] ?? 1;
  $filtros = $filtros ?? [];
  $queryBase = [ 'search' => $filtros['search'] ?? '',
  'per_page' => $filtros['per_page'] ?? ($pag['porPagina'] ?? 10), ];
   ?>

<div class="br-input">
  <label>Selecione o processo seletivo</label>
  <select id="filtro-processo">
    <option value="">Processos Seletivos</option>
    <?php foreach ($processos as $processo): ?>
      <option value="<?= esc($processo->pk_id_processo) ?>">
        <?= esc(formatarNumeroEdital(($processo->nm_numero_processo ?? '') . ($processo->nm_ano_processo ?? ''))) ?>
        <?= !empty($processo->ds_nome_secretaria) ? ' - ' . esc($processo->ds_nome_secretaria) : '' ?>
      </option>
    <?php endforeach ?>
  </select>
</div>
<div class="br-input">
  <label>Selecione o Cargo</label>
  <select id="filtro-cargo">
    <option value="">Selecione um Cargo</option>
  </select>
</div>
<div class="br-input">
  <label for="busca-transparencia">Buscar candidato</label>
  <input id="busca-transparencia"
         type="text"
         placeholder="Digite o nome do candidato">
</div>
<div class="br-input">
  <label for="filtro-pcd">Filtrar candidatos</label>
  <select id="filtro-pcd">
    <option value="">Ampla Concorrência</option>
    <option value="1">Candidatos PCD</option>
  </select>
</div>
<div id="tabela-container">
  <div class="text-center mt-3"><p>Selecione o processo seletivo e o cargo</p></div>
</div>


<script <?= csp_script_nonce() ?>>
window.transparenciaUrls = {
    carregarTabela: '<?= site_url("transparencia/carregarTabela") ?>',
    carregarCargos: '<?= site_url("transparencia/carregarCargosPorProcesso") ?>',
};
</script>
<script src="<?= base_url('publica/js/transparencia.js') ?>"></script>


