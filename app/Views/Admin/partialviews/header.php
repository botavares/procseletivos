

<!DOCTYPE html>
<html lang="pt-br">
    <!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]-->
    <!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8"> <![endif]-->
    <!--[if IE 8]>         <html class="no-js lt-ie9"> <![endif]-->
    <!--[if gt IE 8]><!--> <html class="no-js"> <!--<![endif]-->
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chorme=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <meta name="author" content="Prefeitura Municipal">
    <title>Processos Seletivos </title>
    <link rel="icon" href="<?php echo base_url("admin/external/img/favicon.ico"); ?>" />
	
		
		
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    

    <link rel="stylesheet" href="<?php echo base_url("admin/external/admlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css")?>">
    <link rel="stylesheet" href="<?php echo base_url("admin/external/admlte/plugins/datatables-responsive/css/responsive.bootstrap4.min.css")?>">
    <link rel="stylesheet" href="<?php echo base_url("admin/external/admlte/plugins/datatables-buttons/css/buttons.bootstrap4.min.css")?>">
    <link rel="stylesheet" href="<?php echo base_url("admin/external/admlte/dist/css/adminlte.min.css?v=3.2.0")?>">
    <link type="text/css"  href="<?php echo base_url("admin/external/admlte/plugins/overlayScrollbars/css/OverlayScrollbars.min.css")?>" rel="stylesheet">

    <link type="text/css"  href="<?php echo base_url("admin/external/css/includes.css")?>" rel="stylesheet">
	<link type="text/css"  href="<?php echo base_url("admin/external/css/padroes.css")?>" rel="stylesheet">
    <link type="text/css"  href="<?php echo base_url("admin/external/css/login.css")?>" rel="stylesheet">
   	<link type="text/css"  href="<?php echo base_url("admin/external/css/formularios.css")?>" rel="stylesheet">
	<link type="text/css"  href="<?php echo base_url("admin/external/css/modalmensagem.css")?>" rel="stylesheet">
	<link type="text/css"  href="<?php echo base_url("admin/external/css/dashboard.css")?>" rel="stylesheet">
   
    

	<script type="text/javascript" <?= csp_script_nonce() ?>>
   		var path = '<?php echo base_url_adm(); ?>'
		if (!path.endsWith('/')) { path += '/'; }
	</script>

	<!-- jQuery e Bootstrap carregados no header para permitir scripts inline nas views -->
	<script src="<?php echo base_url("admin/external/admlte/plugins/jquery/jquery.min.js")?>"></script>
	<script src="<?php echo base_url("admin/external/admlte/plugins/bootstrap/js/bootstrap.bundle.min.js")?>"></script>

	<!-- DataTables core (necessário para scripts inline nas views) -->
	<script src="<?php echo base_url("admin/external/admlte/plugins/datatables/jquery.dataTables.js")?>"></script>
	<script src="<?php echo base_url("admin/external/admlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js")?>"></script>
	<script src="<?php echo base_url("admin/external/admlte/plugins/datatables-responsive/js/dataTables.responsive.min.js")?>"></script>
	<script src="<?php echo base_url("admin/external/admlte/plugins/datatables-responsive/js/responsive.bootstrap4.min.js")?>"></script>
</head>
<body class="hold-transition sidebar-mini layout-fixed" data-panel-auto-height-mode="height">