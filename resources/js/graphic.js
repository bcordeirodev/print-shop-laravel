$(document).ready(function()
{
	/*
	 * Evento responsável por aprovar ou não o pedido feito pelo candidato.
	 */
	$('body').delegate('.js-send-print', 'click', function()
	{
		var btn = $(this);
		var id = btn.data('material-id');

		showConfirm('Enviar para <strong>Entrega</strong>', 'Deseja realmente enviar o arquivo para impressão?', 'Enviar', function(modal)
		{
            modal.modal('hide');
			btn.blockButton();

			$.get(resolveUrl('~/pedido/enviar-impressao/' + id), function(data)
			{
				btn.blockButton();
				Notify.show(data.message, data.type);

				if(data.success)
				{
					btn.addClass('disabled');
					btn.attr('disabled', 'disabled');
					btn.parent().parent().find('td').eq(6).empty().append('<span class="semi-bold bg-danger text-white p-r-10 p-l-10 p-t-5 p-b-5 b-r-5">Imprimindo...</span>');
				}
			}).fail(function()
			{
				btn.blockButton();
				Notify.show('Ocorreu um erro ao enviar o pedido para impressão', 'error');
			});
		}, 'btn-success');
	});

	/*
	 * Evento responsável por aprovar ou não o pedido feito pelo candidato.
	 */
	$('body').delegate('.js-finalize', 'click', function()
	{
		var btn = $(this);
		var id = btn.data('material-id');

		showConfirm('Finalizar <strong>Material</strong>', 'Deseja realmente finalizar o material selecionado?', 'Enviar', function(modal)
		{
            modal.modal('hide');
			btn.blockButton();

			$.get(resolveUrl('~/pedido/finalizar-material/' + id), function(data)
			{
				btn.blockButton();
				Notify.show(data.message, data.type);

				if(data.success)
				{
					btn.attr('disabled', 'disabled');
					btn.parent().parent().hide(500);
				}
			}).fail(function()
			{
				btn.blockButton();
				Notify.show('Ocorreu um erro ao finalizar o material, por favor atualize a página.', 'error');
			});
		}, 'btn-success');
	});

	/*
	 * Evento responsável por informar que o material chegou para expedição.
	 */
	$('body').delegate('.js-receive-expedition', 'click', function()
	{
		var btn = $(this);
		var id = btn.data('material-id');

		showConfirm('Disponibilizar <strong>Material</strong>', 'Deseja realmente informar que o material chegou a expedição?', 'Informar', function(modal)
		{
            modal.modal('hide');
			btn.blockButton();

			$.get(resolveUrl('~/pedido/disponibizar-material/' + id), function(data)
			{
				btn.blockButton();
				Notify.show(data.message, data.type);

				if(data.success)
				{
					btn.attr('disabled', 'disabled');
					btn.parent().parent().hide(500);
				}
			}).fail(function()
			{
				btn.blockButton()
				Notify.show('Ocorreu um erro ao disponibilizar o material, por favor atualize a página.', 'error');
			});
		}, 'btn-success');
	});

	/*
	 * Evento responsável por finalizar o pedido.
	 */
	$('body').delegate('.js-finalize-demand', 'click', function()
	{
		var btn = $(this);
		var id = btn.data('pedido-id');

		var modal = showConfirm('Finalizar <strong>Pedido</strong>', 'Ao finalizar este pedido, significa que alguem veio busca-lo, você confirma esta informação?', 'Finalizar', function(modal)
		{
            modal.modal('hide');
			btn.blockButton();

			$.get(resolveUrl('~/pedido/finalizar-pedido/' + id), function(data)
			{
				btn.blockButton();
				Notify.show(data.message, data.type);

				if(data.success)
				{
					btn.attr('disabled', 'disabled');
					btn.parent().parent().hide(500);
				}
			}).fail(function()
			{
				btn.blockButton();
				Notify.show('Ocorreu um erro ao finalizar o pedido, por favor atualize a página.', 'error');
			});
		}, 'btn-success');

          // Caso for necessário, adicionar um input via DOM por aqui.
//        modal.find('.modal-body').first().append('<h1> EAE</H1>');
	});
});
