$(document).ready(function()
{
    console.log('Financeiro load.');

    $('.js-declare-demands').click(function()
    {
        if(!$('.js-declare-demand:checked').length)
            return false;

        var btn = $(this);

        var postData = {
            _token  : $('meta[name="csrf-token"]').attr('content'),
            pedidos : makeInputArray($('.js-declare-demand:checked'))
        };

        btn.blockButton();

        $.ajax({
            type : "POST",
            url : resolveUrl('~/contabilidade/declarar'),
            data : postData,
            success : function(data)
            {
                btn.blockButton();
                $('#valor-a-declarar').empty('R$ 00.00');

                if(data.message)
                    Notify.show(data.message, data.type);

                $('.js-declare-demand:checked').each(function(){
                    $(this).closest('tr').hide(300);
                });
            },
            error : function()
            {
                btn.blockButton();
                Notify.show('Ocorreu um erro ao declarar o pedido', 'error');
            }
        });
    });

    /*
     * Evento responsável por calcular o valor a declarar dos pedidos
     * selecionados.
     */
    $('.js-declare-demand').click(function(){
        var total = 0;
        var inputs = $('.js-declare-demand:checked');

        inputs.each(function(){
            total +=  parseFloat($(this).data('total'));
        });

        setTimeout(function(){
            $('#valor-a-declarar').empty().append(`
                <h3><strong>R$ ${total.toFixed(2)}</h3></strong>
            `);
        }, 100);
    });
});
