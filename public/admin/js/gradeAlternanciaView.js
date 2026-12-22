/**
 * Alterna a visão de uma grade entre modos declarados via data-attributes.
 *
 * data-iniciar="alternancia-grade"            (obrigatório, no container dos botões)
 * data-painel-padrao="#idPainelPadrao"        (obrigatório)
 * data-painel-alternativo="#idPainelAlternativo" (obrigatório)
 * data-ajustar-tabela="#idTabelaAlternativo"  (opcional: ajusta colunas do DataTable ao alternar)
 *
 * Os gatilhos são os filhos do container: [data-modo-padrao] e [data-modo-alternativo].
 */
(function ($) {
    'use strict';

    function alternarGrade(container) {
        var $container = $(container);
        var $painelPadrao = $($container.data('painel-padrao'));
        var $painelAlternativo = $($container.data('painel-alternativo'));
        var $tabelaAjuste = $($container.data('ajustar-tabela') || '');

        $container.on('click', '[data-modo-padrao]', function (event) {
            event.preventDefault();
            $painelPadrao.show();
            $painelAlternativo.hide();
        });

        $container.on('click', '[data-modo-alternativo]', function (event) {
            event.preventDefault();
            $painelAlternativo.show();
            $painelPadrao.hide();

            if ($tabelaAjuste.length) {
                var tabela = $tabelaAjuste.DataTable();
                if (tabela) {
                    tabela.columns.adjust();
                }
            }
        });
    }

    $(function () {
        $('[data-iniciar="alternancia-grade"]').each(function () {
            alternarGrade(this);
        });
    });
})(jQuery);
