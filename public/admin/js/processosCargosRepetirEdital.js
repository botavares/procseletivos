$(function () {
    /**
     * Obtém o token CSRF a partir do formulário de exclusão existente na página.
     * O input hidden injetado pelo CI4 não possui ID fixo, então procuramos
     * pelo nome que contenha "csrf" (ex.: csrf_test_name).
     */
    function obterCsrf() {
        const $inputToken = $('input[type="hidden"]').filter(function () {
            const name = $(this).attr('name') || '';
            return name.toLowerCase().indexOf('csrf') !== -1;
        }).first();

        if ($inputToken.length) {
            return { name: $inputToken.attr('name'), value: $inputToken.val() };
        }

        return { name: '', value: '' };
    }

    function executarRepeticao(botao, mensagemConfirmacao, textoSucesso) {
        const $botao = $(botao);
        const url = $botao.data('url');
        const processo = $botao.data('processo');
        const cargo = $botao.data('cargo');

        if (!url || !processo || !cargo) {
            alert('Dados insuficientes para repetir o edital anterior.');
            return;
        }

        if (!confirm(mensagemConfirmacao)) {
            return;
        }

        const csrf = obterCsrf();
        const dados = {};
        if (csrf.name && csrf.value) {
            dados[csrf.name] = csrf.value;
        }

        const iconeOriginal = $botao.html();
        $botao.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Aguarde...');

        $.ajax({
            url: url,
            type: 'POST',
            data: dados,
            dataType: 'json',
            success: function (response) {
                if (response && response.status === 'success') {
                    alert(response.message || textoSucesso);
                    setTimeout(function () {
                        window.location.reload();
                    }, 1000);
                } else {
                    $botao.prop('disabled', false).html(iconeOriginal);
                    alert(response && response.message ? response.message : 'Erro inesperado.');
                }
            },
            error: function (xhr) {
                $botao.prop('disabled', false).html(iconeOriginal);
                let mensagem = 'Erro ao replicar dados do edital anterior.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    mensagem = xhr.responseJSON.message;
                }
                alert(mensagem);
            }
        });
    }

    $(document).on('click', '.btn-repetir-classificatorios', function () {
        executarRepeticao(
            this,
            'Deseja replicar os dados classificatórios do edital anterior mais próximo para este cargo?',
            'Dados classificatórios replicados com sucesso.'
        );
    });

    $(document).on('click', '.btn-repetir-desempate', function () {
        executarRepeticao(
            this,
            'Deseja replicar os critérios de desempate do edital anterior mais próximo para este cargo?',
            'Critérios de desempate replicados com sucesso.'
        );
    });
});
