/**
 * Altera o estado do botão para impedir que o usuário interaja com ele enquanto
 * uma ação é realizada.
 *
 * Para fazer com que apenas o ícone de processamento (loading) seja
 * apresentado, o botão deve conter a classe <code>js-icon-only</code>.
 * @param {String} action (opcional) Ação que deve ser realizada. Os valores
 * possíveis são:
 * <ul>
 * <li><code>enable</code>: habilita o botão para interação restaurando seu
 * conteúdo original;</li>
 * <li><code>disable</code>: desabilita o botão para interação exibindo uma
 * mensagem no lugar do conteúdo original;</li>
 * <li><code>toggle</code>: habilita ou desabilita o botão dependendo do estado
 * atual.</li>
 * </ul>
 * Se nenhum valor for informado será assumido <code>toggle</code> como padrão.
 * @param {String} disabledInfo (opcional) Mensagem exibida quando o botão é
 * desabilitado.
 * @returns {jQuery} Retorna o objeto jQuery original.
 */
jQuery.fn.blockButton = function(action, disabledInfo)
{
	var enable = function(btn){
		btn
			.attr('disabled', false)
			.html(btn.attr('old-html'))
			.removeClass('busy');
	};
	var disable = function(btn){
		btn
			.attr('disabled', true)
			.attr('old-html', btn.html())
			.addClass('busy');

		if(disabledInfo)
			btn.html(disabledInfo);
		else
			btn.html(btn.hasClass('js-icon-only') ? '<span class="inline-loader"><span class="loader"></span></span>' : '<span class="inline-loader m-r-10 pull-left"><span class="loader"></span></span> Aguarde...');
	};

	if(!action)
		action = 'toggle';

	return this.each(function(){
		var btn = $(this);

		switch(action)
		{
			case 'toggle':
				if(btn.hasClass('busy'))
					enable(btn);
				else
					disable(btn);
				break;
			case 'enable':
				enable(btn);
				break;
			case 'disable':
				disable(btn);
				break;
		}
	});
};