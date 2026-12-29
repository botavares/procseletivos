<!-- ========================= footer start ========================= -->
<footer class="br-footer pt-100 pdd-35">
            <div class="container">
                <div class="row">
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="footer-widget mb-60 wow fadeInLeft" data-wow-delay=".2s">
                            <a href="index.html" class="logo mb-30"><img src="<?php echo base_url("public/publica/external/img/logo/logo_prefeitura_branco.png")?>" alt="logo"></a>
                            <p class="mb-15 footer-desc">Avenida Paraná, 2.601 - São José CEP: 35501-170 </p>
                            <p class="mb-15 footer-desc">Atendimento Geral da Prefeitura segunda a sexta, 08:00 às 18:00 horas.</p>
                            <p class="mb-30 footer-desc">(37) 3229-6500 ouvidoria@divinopolis.mg.gov.br</p>
                            
                             
                        </div>
                    </div>
                  
                    <div class="col-xl-2 offset-xl-1 col-lg-2 col-md-6">
                        <div class="footer-widget mb-60 wow fadeInUp" data-wow-delay=".4s">
                            <h4>Acesso Rápido</h4>
                            <ul class="footer-links">
                                <li>
                                    <a href="<?php echo 'https://www.divinopolis.mg.gov.br'?>" target="_blank">Portal Divinópolis</a>
                                </li>
                                

                            </ul>
                        </div>
                    </div>
                     
                <div class="copyright-area col-xl-12 border-white-top">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                             <div class="footer-social-links">
                                <ul class="d-flex">
                                    <li><a href="https://www.facebook.com/prefeituradedivinopolis" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="https://www.instagram.com/prefeituradivinopolis/"target="_blank" ><i class="fab fa-instagram"></i></a></li>
									
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <p>Produzido pela Equipe de Tecnologia da Prefeitura Municipal de Divinópolis </p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <!-- ========================= footer end ========================= -->


        <!-- ========================= scroll-top ========================= -->
        <a href="#" class="scroll-top font-20">
            <i class="fas fa-arrow-up"></i>
        </a>
        
		<!-- ========================= JS here ========================= -->
       
        <script src="<?php echo base_url("public/publica/external/js/jquery.js")?>"></script>
        <script src="<?php echo base_url("public/publica/external/js/count-up.min.js"); ?>"></script>
        <script src="<?php echo base_url("public/publica/external/js/wow.min.js"); ?>"></script>
        <script src="<?php echo base_url("public/publica/external/js/imagesloaded.min.js"); ?>"></script>
        <script src="<?php echo base_url("public/publica/external/js/jquery.inputmask.js"); ?>"></script>
        <script src="<?php echo base_url("public/publica/external/js/string-mask.js")?>"></script>
        <script src="<?php echo base_url("public/publica/external/js/contrast.class.js")?>"></script>
        
        <script src="<?php echo base_url("public/publica/external/js/formularios.js")?>"></script>
        <script src="<?php echo base_url("public/publica/external/core/core.min.js")?>"></script>
        <script src="<?php echo base_url("public/publica/external/core/core-init.min.js")?>"></script>


</script>

        

       
      
        <div class="vlibras-icon">
            <div vw class="enabled">
                <div vw-access-button class="active"></div>
                <div vw-plugin-wrapper>
                    <div class="vw-plugin-top-wrapper"></div>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/gh/spbgovbr-vlibras/vlibras-portal@v7.12.3/app/vlibras-plugin.js"></script>


<script <?= csp_script_nonce() ?>>
    new window.VLibras.Widget("https://vlibras.gov.br/app");
</script>
<script <?= csp_script_nonce() ?>>
    /*
document.addEventListener('DOMContentLoaded', function () {
  const tableList = []
  const paginationList = []
  for (const [index, brTable] of document.querySelectorAll('.br-table').entries()) {
    tableList.push(new core.BRTable('br-table', brTable, index))

    for (const brPagination of window.document.querySelectorAll('.br-pagination')) {
  paginationList.push(new core.BRPagination('br-pagination', brPagination))
}
  }
})*/
</script>
        


</body>
</html>

