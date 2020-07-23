/**
 * Transforma os elementos selecionados em instâncias de seletores de período.
 *
 * Quando o valor do select é alterado, é feita uma requisição Ajax para a URL
 * indicada. Quando a resposta é recebida, o callback é chamado.
 * @param {String} url URL URL chamada quando o valor do select é alterado.
 * @param {Function} callback Função chamada quando a resposta da requisição
 * Ajax é recebida. Só é chamada em casos de sucesso (HTTP 200).
 * @returns {jQuery} Retorna o objeto jQuery original.
 */
jQuery.fn.dateRange = function(url, callback)
{
	return this.filter(':input').each(function(){
		var input = $(this);
		var loader = input.next().children().last();

		if(!input.attr('disabled'))
		{
			input.next().click(function(){
				if(loader.hasClass('hide'))
					input.change();
			});

			input.change(function(){
				loader.removeClass('hide').prev().hide();
				input.select2('disable');

				$.get(url + '/' + input.select2('val'), function(data){
					callback.call(input, data);
				}).fail(function(){
					var data = getAjaxError(arguments);
					Notify.show(data.message || '', data.error || 'error');
				}).complete(function(){
					loader.addClass('hide').prev().show();
					input.select2('enable');
				});
			});
		}
	});
};