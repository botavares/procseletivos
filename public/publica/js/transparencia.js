/**
 * Script da página pública de transparência/classificação.
 * Centraliza carregamento AJAX da tabela, do filtro de cargo e da paginação.
 * v2026-12-28-001 - data-attributes
 */
(function () {
    'use strict';

    console.log('[transparencia.js] v2026-12-28-001 carregado');
    console.log('[transparencia.js] configElement:', document.getElementById('transparencia-config'));

    const containerTabela = document.getElementById('tabela-container');
    const filtroProcesso = document.getElementById('filtro-processo');
    const filtroCargo = document.getElementById('filtro-cargo');
    const buscaTransparencia = document.getElementById('busca-transparencia');
    const filtroPcd = document.getElementById('filtro-pcd');
    const configElement = document.getElementById('transparencia-config');

    function urlTabela() {
        return configElement?.dataset.urlTabela || '';
    }

    function urlCargos() {
        return configElement?.dataset.urlCargos || '';
    }

    /**
     * Carrega a tabela via AJAX com base nos filtros selecionados.
     * @param {number} page Página a ser carregada (padrão: 1)
     */
    function carregarTabela(page = 1) {
        const processo = filtroProcesso?.value || '';
        const cargo = filtroCargo?.value || '';
        const busca = buscaTransparencia?.value || '';
        const pcd = filtroPcd?.value || '';
        const perPage = 10;

        if (!processo || !cargo) {
            if (containerTabela) {
                containerTabela.innerHTML = '<div class="text-center mt-3"><p>Selecione o processo seletivo e o cargo</p></div>';
            }
            return;
        }

        const url = new URL(urlTabela());

        url.searchParams.set('page', page);
        url.searchParams.set('processo', processo);
        url.searchParams.set('cargo', cargo);
        url.searchParams.set('search', busca);
        url.searchParams.set('per_page', perPage);
        url.searchParams.set('pcd', pcd);

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(resposta => resposta.text())
            .then(html => {
                if (containerTabela) {
                    containerTabela.innerHTML = html;
                }
                bindPaginacaoAjax();
            })
            .catch(erro => {
                if (containerTabela) {
                    containerTabela.innerHTML = '<div class="text-center mt-3 text-danger"><p>Erro ao carregar a tabela. Tente novamente.</p></div>';
                }
                console.error('Erro ao carregar tabela de transparência:', erro);
            });
    }

    /**
     * Carrega a lista de cargos vinculados a um processo seletivo.
     * @param {string|number} processoId
     */
    function carregarCargosPorProcesso(processoId) {
        const url = new URL(urlCargos());
        url.searchParams.set('processo', processoId);

        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(resposta => resposta.json())
            .then(cargos => {
                if (!filtroCargo) {
                    return;
                }

                filtroCargo.innerHTML = '';

                if (!cargos || cargos.length === 0) {
                    filtroCargo.innerHTML = '<option value="">Nenhum cargo disponível</option>';
                    return;
                }

                const optTodos = document.createElement('option');
                optTodos.value = '';
                optTodos.textContent = 'Todos';
                filtroCargo.appendChild(optTodos);

                cargos.forEach(cargo => {
                    const opt = document.createElement('option');
                    opt.value = cargo.pk_id_cargo;
                    opt.textContent = cargo.ds_nome_cargo;
                    filtroCargo.appendChild(opt);
                });
            })
            .catch(erro => console.error('Erro ao carregar cargos do processo:', erro));
    }

    /**
     * Vincula eventos de clique aos links de paginação da tabela recém-carregada.
     */
    function bindPaginacaoAjax() {
        document.querySelectorAll('.br-pagination a').forEach(link => {
            link.addEventListener('click', evento => {
                evento.preventDefault();
                const page = new URL(link.href).searchParams.get('page') || 1;
                carregarTabela(page);
            });
        });
    }

    /**
     * Inicializa os eventos dos filtros.
     */
    function inicializar() {
        filtroProcesso?.addEventListener('change', function () {
            const processoId = this.value;

            if (processoId && filtroCargo) {
                carregarCargosPorProcesso(processoId);
            } else if (filtroCargo) {
                filtroCargo.innerHTML = '<option value="">Selecione um processo seletivo</option>';
            }

            carregarTabela(1);
        });

        filtroCargo?.addEventListener('change', () => carregarTabela(1));
        filtroPcd?.addEventListener('change', () => carregarTabela(1));

        let timerBusca;
        buscaTransparencia?.addEventListener('input', () => {
            clearTimeout(timerBusca);
            timerBusca = setTimeout(() => carregarTabela(1), 400);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', inicializar);
    } else {
        inicializar();
    }
})();
