// Scripts do site (jQuery)
$(function () {

    // Botão "voltar ao topo": criado aqui e exibido ao rolar a página
    var $voltarTopo = $('<button id="voltarTopo" class="btn btn-primary rounded-circle" title="Voltar ao topo">' +
        '<i class="bi bi-arrow-up"></i></button>');
    $('body').append($voltarTopo);

    $(window).on('scroll', function () {
        if ($(this).scrollTop() > 300) {
            $voltarTopo.fadeIn();
        } else {
            $voltarTopo.fadeOut();
        }
    });

    $voltarTopo.on('click', function () {
        $('html, body').animate({ scrollTop: 0 }, 400);
    });

    // Fecha o menu no celular ao clicar em um link
    $('.navbar-nav .nav-link').on('click', function () {
        $('.navbar-collapse').collapse('hide');
    });

    // Formulário de contato: validação e envio via AJAX
    $('#formContato').on('submit', function (evento) {
        evento.preventDefault();
        var $form = $(this);
        var $botao = $form.find('button[type="submit"]');
        var $retorno = $('#retornoContato');

        // Validação do Bootstrap
        if (!this.checkValidity()) {
            $form.addClass('was-validated');
            return;
        }

        $botao.prop('disabled', true).text('Enviando...');

        $.post('enviar_contato.php', $form.serialize(), null, 'json')
            .done(function (resposta) {
                var classe = resposta.sucesso ? 'alert-success' : 'alert-danger';
                $retorno.html('<div class="alert ' + classe + '">' + $('<span>').text(resposta.mensagem).html() + '</div>');
                if (resposta.sucesso) {
                    $form[0].reset();
                    $form.removeClass('was-validated');
                }
            })
            .fail(function () {
                $retorno.html('<div class="alert alert-danger">Não foi possível enviar agora. Tente pelo WhatsApp.</div>');
            })
            .always(function () {
                $botao.prop('disabled', false).text('Enviar mensagem');
            });
    });
});
