	/**
 * Grava a exceção no log.
 * @param {Exception} e Exceção.
 */
window.error = function(e)
{
	console.log(e);
}

/**
 * Grava uma mensagem no log informando a falta de um plugin necessário.
 * @param {String} plugin Nome do plugin.
 */
window.missingPlugin = function(plugin)
{
	console.log('Plugin ' + plugin + ' não carregado');
}

/**
 * Traduz uma URL relativa para uma URL real.
 * @param {String} url A URL relativa deve iniciar com "~/". Exemplo: ~/caminho.
 * Neste caso a URL será traduzida para /base/caminho. Se a URL não iniciar com
 * "~/" nada será feito e a URL original será retornada.
 * @returns {String} URL traduzida.
 */
window.resolveUrl = function(url)
{
	var regex = /^~\/?/;
	return regex.test(url) ? url.replace(regex, APP_URL) : APP_URL + url;
}

/**
 * Bloqueia a UI para que o usuário não interaja enquanto uma ação é
 * realizada pelo sistema.
 * @param {Object} e Elemento que será bloqueado.
 */
window.blockUI = function(e)
{
	$(e).block({
		message : '<div class="loading-animator"></div>',
		css : {
			border : 'none',
			padding : '2px',
			backgroundColor : 'none'
		},
		overlayCSS : {
			backgroundColor : '#fff',
			opacity : 0.3,
			cursor : 'wait',
			'z-index' : 966
		}
	});
}

/**
 * Desbloqueia a UI de um elemento previamente bloqueado.
 * @param {Object} e Elemento que será desbloqueado.
 */
window.unblockUI = function(e)
{
	$(e).unblock();
}

/**
 * Exibe uma caixa de confirmação modal. A caixa é feita utilizando o Bootstrap.
 * @param {String} title Título da caixa.
 * @param {String} message Mensagem de ação.
 * @param {String} positiveLabel Texto do botão de confirmação.
 * @param {Function} positiveCallback Função que será chamada quando o usuário
 * pressionar o botão de confirmação. Recebe como parâmetro a instância da
 * janela modal. O valor this faz referência a instância DOM do botão de
 * confirmação.
 * @param {String} positiveBtnClass (opcional) Classe CSS do botão de
 * confirmação. O padrão é btn-danger.
 * @param {Boolean} preventClose (opcional) Se for <code>true</code> impede que
 * a janela seja fechada da forma padrão.
 * @return {jQuery} Retorna a instância da própria janela modal.
 */
window.showConfirm = function(title, message, positiveLabel, positiveCallback, positiveBtnClass, preventClose)
{
	positiveBtnClass = positiveBtnClass || 'btn-danger';

	var modal = $(
		'<div class="modal">\
			<div class="modal-dialog" role="document">\
				<div class="modal-content">\
					<div class="modal-header">\
						<h5 class="modal-title m-t-0">' + title + '</h5>\
						' + (!preventClose ? '<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Fechar</span></button>' : '') + '\
					</div>\
					<div class="modal-body">\
						' + message + '\
					</div>\
					<div class="modal-footer">\
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>\
						<button type="button" class="btn ' + positiveBtnClass + '">' + positiveLabel + '</button>\
					</div>\
				</div>\
			</div>\
		</div>'
	).appendTo('body');

	modal.modal({
//		backdrop : preventClose ? 'static' : true
	});

	modal.find('.' + positiveBtnClass).click(function(){
		positiveCallback.call(this, modal);
	});

	setTimeout(function(){
		modal.find('.' + positiveBtnClass).focus();
	}, 300);

	return modal;
}

/**
 * Exibe uma janela modal. A janela é feita utilizando o Bootstrap.
 * @param {String} title Título da janela.
 * @param {String} content Conteúdo da janela.
 * @param {String} footer (opcional) Conteúdo do rodapé da janela, geralmente
 * usado para colocar botões. Se não for informado, a janela não terá rodapé.
 * @return {jQuery} Retorna o objeto jQuery da janela.
 */
window.showModal = function(title, content, footer)
{
	footer = !!footer ? '<div class="modal-footer">' + footer + '</div>' : '';

	var modal = $(
		'<div class="modal fade">\
			<div class="modal-dialog">\
				<div class="modal-content">\
					<div class="modal-header">\
						<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Fechar</span></button>\
						<h4 class="modal-title">' + title + '</h4>\
					</div>\
					<div class="modal-body">\
						' + content + '\
					</div>\
					' + footer + '\
				</div>\
			</div>\
		</div>'
	).appendTo('body');
	modal.css('overflow', 'auto').modal();

	return modal;
}

/**
 * Transforma o select passado pelo parâmetro 'e' em um select melhorado usando
 * o plugin Select2 do jQuery.
 * @param {jQuery} e Expressão jQuery.
 * @param {Object} opts (opcional) Configurações do plugin Select2.
 */
window.prettySelect = function(e, opts)
{
	$(e).each(function(){
		var input = $(this);
		var isSelectElement = this.nodeName.toLowerCase() == 'select';
		var defaultOpts = {
			minimumResultsForSearch : -1,
			placeholder : 'Selecione um valor',
			triggerChange : true,
			dropdownAutoWidth : false,
			width : 'off',
			formatSearching : function(){
				return '<span class="inline-loader p-t-10 m-t-5 m-r-10"><span class="loader"></span></span> Buscando';
			},
			nextSearchTerm : function(selectedObject, currentSearchTerm){
				return currentSearchTerm;
			}
		};

		if(input.data('html'))
		{
			var format = function(object){
				var element = $(object.element[0]);
				return element.data('html') || object.text;
			};

			defaultOpts.formatSelection = format;
			defaultOpts.formatResult = format;
			defaultOpts.escapeMarkup = function(m){
				return m;
			};
		}

		if(!!input.data('source'))
		{
			defaultOpts.minimumResultsForSearch = 5;
			defaultOpts.maximumSelectionSize = 10;
			defaultOpts.ajax = {
				url : resolveUrl(input.data('source')),
				dataType : 'json',
				quietMillis : 250,
				data : function (term, page){
					var e = $(this);
					return {
						q : term,
						second : !!e.data('second') ? $(e.data('second')).val() : ''
					};
				},
				results : function (data, page){
					return {
						results : data.items
					};
				},
				cache : true
			};
		}

		if(input.hasClass('js-select'))
		{
			defaultOpts.initSelection = function(element, callback){
				if(!!element.val())
				{
					var data = JSON.parse(element.val());
					callback(data);
					element.val(data.id);
				}
			};
		}

		if(input.data('search') || input.hasClass('js-select'))
		{
			defaultOpts.minimumResultsForSearch = null;
			defaultOpts.formatInputTooShort = '';
			defaultOpts.createSearchChoicePosition = 'bottom';

			if(input.hasClass('js-select'))
			{
//				opts.minimumInputLength = 1;
				defaultOpts.createSearchChoice = function(term){
					return {
						id : 0,
						text : input.data('clear-placeholder') || defaultOpts.placeholder
					};
				};
			}

			if(isMobile())
			{
				input.on('select2-opening', function(){
					fixMobileBlur = true;
				}).on('select2-close', function(){
					setTimeout(function(){
						document.activeElement.blur();
					}, 30);
				});
			}
		}

		if(input.data('select2-data'))
			defaultOpts.data = input.data('select2-data');

		if(input.attr('multiple') && !isSelectElement)
		{
			defaultOpts.tokenSeparators = [',', ' '];
			defaultOpts.tags = [];

			if(input.hasClass('js-select') && input.children().found())
			{
				input.children().each(function(){
					defaultOpts.tags.push($(this).text());
				});
			}
		}

		try
		{
			var finalOpts = $.extend({}, defaultOpts, opts);
			input.select2(finalOpts);
		}
		catch(ex)
		{
			console.log('prettySelect:', ex);
		}
	});
}

/**
 * Destrói a instância do plugin Select2 dos elementos informados.
 * @param {jQuery} e Expressão jQuery.
 */
window.uglySelect = function(e)
{
	e.select2('destroy');
	e.prev('.select2-container').remove();
}

/**
 * Exibe um erro no campo de formulário especificado.
 * @param {jQuery} input Campo do formulário ou expressão CSS correspondente.
 * @param {String} error Mensagem de erro.
 */
window.setInputError = function(input, error)
{
	input = $(input);

	var target = input;
	var isSelect2 = input.hasClass('js-select') || (input[0].nodeName.toLowerCase() == 'select');
	var isSlider = input.hasClass('slider-element');
	var isHidden = input.is('[type="hidden"]');

	if(!input.hasClass('select2-focusser'))
	{
		var tooltipOptions = {
			placement : 'bottom',
			trigger : 'hover focus',
			container : 'body'
		};

		if(isSelect2)
		{
			target = input.closest('.form-group');

			if(!target.found())
				target = input.prev();
		}
		else if(isSlider)
		{
			input = input.closest('.slider.primary');
			target = input.closest('.form-group');

			if(!target.found())
				target = input.parent();
		}
		else if(isHidden)
		{
			if(input.parent().hasClass('js-timepicker'))
				target = input = input.next();
			else
				target = input = input.parent();
		}

		input.parent().addClass('error-control');
		target.attr('title', error).tooltip(tooltipOptions);

		if(isSelect2)
		{
			input.change(function(){
				if(!!this.value)
				{
					removeInputError(input);
					input.unbind('change', arguments.callee);
				}
			});
		}
	}
}

/**
 * Remove a mensagem e a formatação de erro de um campo do formulário.
 * @param {jQuery} input Campo do formulário ou expressão CSS correspondente.
 */
window.removeInputError = function(input)
{
	input = $(input);

	var target = input;
	var isSelect2 = input.hasClass('js-select') || (input[0].nodeName.toLowerCase() == 'select');
	var isSlider = input.hasClass('slider-element');
	var isHidden = input.is('[type="hidden"]');

	if(isSelect2)
	{
		target = input.closest('.form-group');

		if(!target.found())
			target = input.prev();
	}
	else if(isSlider)
	{
		input = input.closest('.slider.primary');
		target = input.closest('.form-group');

		if(!target.found())
			target = input.parent();
	}
	else if(isHidden)
	{
		if(input.parent().hasClass('js-timepicker'))
			input = input.next();
		else
			target = input = input.parent();
	}

	input.removeClass('error').parent().removeClass('error-control');
	target.tooltip('disable');
}

/**
 * Rola a tela para o topo.
 */
window.scrollToTop = function()
{
	$('html,body').animate({scrollTop : 0}, 700);
}

/**
 * Rola a tela para o topo.
 * @param {Mixed} e Elemento usado como referência para a rolagem da tela.
 * @param {Boolean} centerOnMiddle Se for true, o elemento será centralizado no
 * centro da tela. Se for false, o elemento será posicionado no topo da tela.
 */
window.scrollToElement = function(e, centerOnMiddle)
{
	e = $(e);

	if(e.found())
	{
		var offset = centerOnMiddle ? (e.height() / 2) : 0;
		$('html,body').animate({scrollTop : e.offset().top - offset - 250}, 700);
	}
}

/**
 * Formata um número no padrão 0.000,00.
 * @param {Number} n Número inteiro ou decimal.
 * @param {Number} digits Quantidade de dígitos após a vírgula. O padrão são 2
 * dígitos.
 * @returns {String} Número formatado.
 */
window.formatNumber = function(n, digits)
{
	return n.toFixed(digits || 2)
		.replace('.', ',')
		.replace(/(\d)(\d{3})(\D)/g, '$1.$2$3')
		.replace(/(\d)(\d{3})(\D)/g, '$1.$2$3');
}

/**
 * Checa se o UA atual é um dispositivo mobile.
 *
 * A checagem é feita por meio do cabeçalho User-Agent e por meio de CSS media
 * query.
 * @returns {Boolean}
 */
window.isMobile = function()
{
	var testUserAgent = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
	var testMediaQuery = matchMedia('(max-device-width: 480px) and (orientation: portrait)').matches
						|| matchMedia('(max-device-width: 1024px) and (orientation: landscape)').matches;

	return testUserAgent || testMediaQuery;
}

/**
 * Atualiza a altura do conteúdo principal da página.
 */
window.handleSidebarAndContentHeight = function ()
{
	var content = $('.page-content');
	var sidebar = $('.page-sidebar,.page-menu');

	if(!content.attr('data-height'))
		content.attr('data-height', content.height());

	if(sidebar.height() > content.height())
		content.css('min-height', sidebar.height() + 120);
	else
		content.css('min-height', content.attr('data-height'));
}

/**
 * Configura o menu da navegação primária.
 */
window.setupMenu = function ()
{

	$('.show-menu').click(function()
	{
		$('.main-menu').toggleClass('active');
		$(window).resize();
	});

	/*
	 * Configurações gerais do menu principal e da página.
	 */
	$('.main-menu li > a').on('click', function(e)
	{
		var link = $(this);
		var parent = link.parent().parent();
		var sub = link.next();

		if(sub.hasClass('sub-menu') == false)
			return;

		parent.children('li.open').children('a').children('.arrow').removeClass('open');
		parent.children('li.open').children('.sub-menu').slideUp(200);
		parent.children('li.open').removeClass('open');

		if(sub.is(':visible'))
		{
			link.find('.arrow').removeClass('open');
			link.parent().removeClass('open');
			sub.slideUp(200, function()
			{
				handleSidebarAndContentHeight();
			});
		}
		else
		{
			link.find('.arrow').addClass('open');
			link.parent().addClass('open');
			sub.slideDown(200, function()
			{
				handleSidebarAndContentHeight();
			});
		}

		e.preventDefault();
	});

	/*
	 * Fecha a aba do menu automaticamente quando a largura da janela é
	 * menor que 1000px.
	 */
	$(window).resize(function()
	{
		var width = $(window).width();
		var menu = $('.menu .open ul.sub-menu');

		if((width < 1050) && menu.length)
		{
			menu.css('display', 'none');
			menu.parent().removeClass('open');
		}
	});
}

/**
 * Exibe os erros nos seus devidos campos, configurando as tooltips e
 * adicionando as classes de erro.
 * @param {Object} errorsList Lista de erros no formato name = value.
 * @param {jQuery} container Objeto jQuery contendo o elemento (formulário) com
 * os campos.
 */
window.displayResultErrors = function (errorsList, container)
{
	var input = null;
	var hasFocus = false;

	for(var name in errorsList)
	{
		if(errorsList.hasOwnProperty(name))
		{
			input = container.find('[name=' + name + ']');

			if(!input.length)
				input = container.find('#' + name);

			if(!input.length)
				input = container.find(name);

			if(input.length)
			{
				input
					.parent()
						.removeClass('success-control')
						.addClass('error-control');

				setInputError(input, errorsList[name]);

				if(!hasFocus)
				{
					var isSelect2 = input.hasClass('js-select') || (input[0].nodeName.toLowerCase() == 'select');
					var isHidden = input.is(':hidden');
					hasFocus = true;

					if(isSelect2)
						scrollToElement(input.prev(), true);
					else if(isHidden)
						scrollToElement(input.closest('.controls'), true);
					else
						scrollToElement(input, true);

					setTimeout(function(){
						if(isSelect2)
							input.select2('open');
						else if(isHidden && input.parent().hasClass('js-timepicker'))
							input.next().focus();
						else
							input.focus();
					}, 50);
				}
			}
		}
	}
}

/**
 * Coloca os elementos passados em evidência.
 * @param {jQuery|Array} elements Se mais de um elemento precisar entrar em
 * evidência, deve ser passado um array com os elementos jQuery na ordem em que
 * devem aparecer. Se for apenas um elemento, basta passá-lo encapsulado com o
 * jQuery.
 * @param {Object|Array} opts (opcional) Configurações para o Popover. Se for
 * passada uma lista no parâmetro elements, deve ser passada uma lista aqui
 * também com o mesmo número de itens. As configurações são passadas como
 * objeto.
 * @param {Number} index (opcional) Índice da lista para o elemento que será
 * colocado em evidência.
 */
window.spotElement = function (elements, opts, index)
{
	var currentOpts = null;

	if(!index)
		index = 0;

	if(Array.isArray(opts))
		currentOpts = opts[index];
	else
		currentOpts = opts;

	if(!currentOpts)
		currentOpts = {};

	var hideAll = function(){
		element.removeClass('overall-element').popover('destroy');

		if(++index == elements.length)
			$('.overall').fadeOut('slow');
		else
			spotElement(elements, opts, index);
	};
	var setPopover = function(element){
		element.popover({
			html : true,
			trigger : 'manual',
			placement : currentOpts.placement || element.data('placement'),
			title : function(){
				return currentOpts.title || $(this).attr('title');
			},
			content : function(){
				var content = $(
					'<div>' +
						(currentOpts.content || $(this).data('content')) +
					'<div>' +
					'<div class="text-right m-t-10">' +
						'<button class="btn btn-success btn-small all-caps">' + (index == (elements.length - 1) ? 'OK, entendi' : 'Próxima dica <i class="fa fa-angle-right m-l-5"></i>') + '</button>' +
					'</div>'
				);
				content.find('button.btn-success').click(function(){
					hideAll();
				});
				return content;
			}
		}).popover('show');
	};
	var element = Array.isArray(elements) ? elements[index] : elements;

	if(!/absolute|relative|fixed/.test(element.css('position')))
		element.css('position', 'relative');

	element.addClass('overall-element');

	if($('.overall').size() == 0)
	{
		$('<div class="overall"></div>').appendTo('body')
			.click(function(){
				hideAll();
			})
			.fadeIn('slow', function(){
				setPopover(element);
			});
	}
	else
	{
		setPopover(element);
	}
}

/**
 * Formata os campos passados como seleção de hora.
 * @param {Mixed} e Seletor CSS, objeto DOM ou objeto jQuery com os campos que
 * deverão ser formatados como hora.
 */
window.setInputTime = function(e)
{
	var timeToSeconds = function(time, inputTime)
	{
		var maxSeconds = (23 * 3600) + (59 * 60) + 59;
		var seconds = getTimeToSeconds(time);

		if(seconds > maxSeconds)
			inputTime.timepicker('setTime', '23:59:59');

		return seconds;
	};

	$(e).each(function(){
		var container = $(this);
		var inputTime = container.find('.timepicker');
		var inputValue = inputTime.prev();

		inputTime.mask('00:00:00', {
			placeholder : '00:00:00',
			autoclear : false,
			onKeyPress : function(time){
				var seconds = timeToSeconds(time, inputTime);
				inputValue.val(seconds);
			}
		});

		inputTime.timepicker({
			template : false,
			defaultTime : '00:00:15',
			showSeconds : true,
			showMeridian : false,
			explicitMode : true,
			minuteStep : 1,
			secondStep : 5
		}).on('changeTime.timepicker', function(evt){
			var seconds = timeToSeconds(evt.time.value, inputTime);
			inputValue.val(seconds);
		});

		setTimepickerValue(inputValue.val(), inputTime);
	});
}

/**
 * Exibe um tempo em segundos formatado como mm:ss no campo de seleção de tempo.
 * @param {Number} seconds Tempo em segundos.
 * @param {jQuery} inputTime Campo do formulário usado como seletor de tempo.
 */
window.setTimepickerValue = function(seconds, inputTime)
{
//	console.log(seconds, getSecondsToTime(seconds));
	inputTime.timepicker('setTime', getSecondsToTime(seconds));
}

/**
 * Converte um número de segundos para uma expressão de tempo no formato
 * hh:mm:ss.
 * @param {Number} seconds Número de segundos.
 * @returns {String} Expressão no formato hh:mm:ss.
 */
window.getSecondsToTime = function(seconds)
{
	var time = '';
	var h = 0, m = 0, s = 0;
	var pad = function(n){
		return (n <= 9 ? '0' : '') + n;
	};

	if(seconds > 59)
	{
		var hours = seconds / 3600;
		h = parseInt(hours);

		var mins = (hours - h) * 60;
		m = parseInt(mins);

		var secs = (mins - m) * 60;
		s = Math.round(secs);
	}
	else
	{
		s = seconds;
	}

	time = pad(h) + ':' + pad(m) + ':' + pad(s);

	return time;
}

/**
 * Transforma uma expressão de tempo no formato hh:mm:ss em um número inteiro de
 * segundos.
 * @param {String} time Expressão no formato mm:ss.
 * @returns {Number} Número de segundos correspondente ao tempo passado.
 */
window.getTimeToSeconds = function(time)
{
	var parts = time.split(':');
	return (parseInt(parts[0]) * 3600) + (parseInt(parts[1]) * 60) + parseInt(parts[2]);
}

/**
 * Habilita o comportamento de filtro para um campo de formulário. A medida que
 * o usuário digita, uma função é chamada para fazer o filtro.
 * @param {jQuery} input Campo que será usado como filtro.
 * @param {Function} fn Função que será chamada para fazer o filtro. O campo
 * input será passado como primeiro parâmetro.
 */
window.filterInput = function(input, fn)
{
	if(input.data('isFilteringInput') === undefined)
	{
		input
			.data('delayFilterID', 0)
			.data('isFilteringInput', false)
			.keyup(function(evt){
				var key = evt.keyCode;
				var doSearch = !/^(9|1[36-8]|2[07]|3[3-9]|4[04-5]|9[13]|11[2-9]|12[0-3])$/.test(key);

				if(doSearch)
				{
					clearTimeout(input.data('delayFilterID'));
					input.data('delayFilterID', setTimeout(function(){
						if(!input.data('isFilteringInput'))
						{
							input
								.data('isFilteringInput', true)
								.prop('disabled', true);
							fn(input);
						}
					}, 400));
				}
			});
	}
}

/**
 * Habilita o comportamento de remoção para um determinado botão.
 *
 * Ao clicar no botão, uma janela de confirmação é apresentada, e ao confirmar,
 * o registro é removido via requisição Ajax.
 * @param {String|DOMElement|jQuery} btn Pode ser um seletor CSS, um elemento
 * DOM ou um objeto jQuery.
 * @param {String} title (opcional) Título da janela de confirmação. Se não for
 * informado, o título padrão será usado.
 * @param {String} description (opcional) Texto da janela de confirmação. Se não
 * for informado, o texto padrão será usado.
 */
window.removeRecord = function(btn, title, description)
{
	$(btn).click(function(e){
		e.preventDefault();
		var link = $(this);
		var btnConfirmHtml = 'Sim, continuar';

		showConfirm(title || 'Remover registro', description || 'Deseja mesmo executar esta ação?', btnConfirmHtml, function(modal){
			var restore = function()
			{
				unblockNavigation();
				modal.modal('hide');
				modal
					.find('button').prop('disabled', false)
						.filter('.btn-danger').blockButton();
			};

			blockNavigation();
			Notify.dismiss();
			modal
				.find('button').prop('disabled', true)
					.filter('.btn-danger').blockButton();

			$.get(link.attr('href')).success(function(data){
				restore();
				Notify.show(data.message, data.type);

				if(!!data.url)
				{
					setTimeout(function(){
						window.location.href = data.url;
					}, 3000);
				}
			}).fail(function(){
				restore();
				var data = getAjaxError(arguments);
				Notify.show(data.message || 'Que coisa! Ocorreu um erro inesperado. Tente novamente.', data.type || Notify.ERROR);
			});
		});
	});
}

/**
 * Remove um registro de uma tabela de listagem.
 *
 * Ao clicar no botão, uma janela de confirmação é apresentada, e ao confirmar,
 * o registro é removido via requisição Ajax.
 * @param {String|DOMElement|jQuery} btn Pode ser um seletor CSS, um elemento
 * DOM ou um objeto jQuery.
 * @param {String} title (opcional) Título da janela de confirmação. Se não for
 * informado, o título padrão será usado.
 * @param {String} description (opcional) Texto da janela de confirmação. Se não
 * for informado, o texto padrão será usado.
 */
window.removeRecordFromList = function(btn, title, description)
{
	btn = $(btn);
	var row = btn.closest('tr[role=row]');

	showConfirm(title || 'Confirmar remoção', description || 'Deseja mesmo remover?', 'Sim, remover', function(modal){
		row.css('opacity', .4).find('a, button').addClass('disabled');
		modal.modal('hide');
		blockNavigation();

		$.get(btn.attr('href'), function(data){
			if(data.success)
			{
				row.hide();

				if(!!data.callback)
					Callbacks[data.callback](data);
			}
			else
			{
				row.css('opacity', 1).find('a, button').removeClass('disabled');
			}

			unblockNavigation();
			Notify.show(data.message, data.type);
		}).fail(function(){
			var data = getAjaxError(arguments);
			Notify.show(data.message || 'Que coisa! Ocorreu um erro inesperado. Tente novamente.', data.type || Notify.ERROR);
			row.css('opacity', 1).find('a, button').removeClass('disabled');
			unblockNavigation();
		});
	});

	Notify.dismiss();
}

/**
 * Formata os campos passados como data atribuindo a eles uma máscara e um mini
 * calendário.
 * @param {Mixed} e Seletor CSS, objeto DOM ou objeto jQuery com os campos que
 * deverão ser formatados como data.
 * @param {Object} opts (opcional) Opções para o plugin Datepicker.
 */
window.setInputDate = function(e, opts)
{
	var finalOpts = $.extend({}, {
		format : 'dd/mm/yyyy',
		autoclose: true,
		language : 'pt-BR',
		clearBtn : true
	}, opts);

	$(e).each(function()
    {
		var input = $(this);
		if(!input.attr('disabled'))
		{
			input.mask('00/00/0000');
			input.attr('type', 'date');
//			input.next('.input-group-addon').css('cursor', 'pointer').click(function(){
//				input.datepicker('show');
//			});
		}
	});
}

/**
 * Formata os campos passados como um relógio para seleção de horas.
 * @param {Mixed} e Seletor CSS, objeto DOM ou objeto jQuery com os campos que
 * deverão ser formatados como relógio.
 * @param {Object} opts (opcional) Opções para o plugin ClockPicker.
 */
window.setInputClock = function(e, opts)
{
	var finalOpts = $.extend({}, {
		autoclose : true,
		donetext : 'Pronto',
		'default': 'now'
	}, opts);

	$(e).each(function(){
		var input = $(this);
		input.mask('00:00');
		input.clockpicker(finalOpts);
		input.next('.input-group-addon').click(function(){
			input.clockpicker('show');
		});
	});
}

/**
 * Exibe uma mensagem animada em forma de círculo no centro da tela. A mensagem
 * fica sobreposta sobre todos os elementos da página.
 * @param {String} icon Identificador CSS do ícone que deverá ser exibido.
 * @param {String} title Título da mensagem. Pode conter HTML.
 * @param {String} msg Conteúdo da mensagem. Pode conter HTML.
 * @param {Number} speed (opcional) Velocidade da animação. O padrão é 300.
 * @param {Object} animateIconSettings (opcional) Configurações para a animação
 * do ícone. O objeto pode conter seguintes os parâmetros:
 * <ul>
 * <li>animate: liga/desliga a animação do ícone (ligado por padrão).</li>
 * <li>loop: define se a animação deve rodar em loop (padrão false).</li>
 * <li>delay: intervalo de tempo para a animação se o loop estiver ligado
 * (padrão 0).</li>
 * <li>animation: animação CSS do ícone (padrão é tada).</li>
 * </ul>
 */
window.showFancyMessage = function(icon, title, msg, speed, animateIconSettings)
{
	var size = 300;
	var animateIcon = function()
	{
		var animation = animateIconSettings.animation;
		var icon = e.find('.js-icon').addClass('animated');
		var delay = 0;

		if(icon.hasClass(animation))
		{
			icon.removeClass(animation);
			delay = 50;

			setTimeout(function(){
				icon.addClass(animation);
			}, delay);
		}
		else
		{
			icon.addClass(animation);
		}

		clearTimeout(e.data('iconAnimationTimeout'));
		e.data('iconAnimationTimeout', setTimeout(function(){
			icon.removeClass(animation);

			if(animateIconSettings.loop)
				setTimeout(animateIcon, animateIconSettings.delay);
		}, 1000 + delay));
	};
	var e = $(
		'<div class="overall js-fancy-message">'
			+ '<div class="overall-element">'
				+ '<div><i class="mdi mdi-' + icon + ' font-72 text-muted m-b-30 js-icon"></i>' + title + msg + '</div>'
			+ '</div>'
		+ '</div>'
	);

	if(speed === undefined)
		speed = 600;

	animateIconSettings = $.extend({}, {
		animate : true,
		loop : false,
		delay : 0,
		animation : 'tada'
	}, animateIconSettings);

	if(animateIconSettings.animate)
		e.find('.js-icon').css('will-change', 'transform');

	e.css({
		opacity : 0,
		position : 'fixed',
		top : 0,
		right : 0,
		bottom : 0,
		left : 0,
		margin : 'auto',
		background : 'rgba(0, 0, 0, .5)'
	});

	e.find('.overall-element')
		.css({
			opacity : 0,
			width : 900,
			height : 900,
			position : 'absolute',
			top : 0,
			right : 0,
			bottom : 0,
			left : 0,
			margin : 'auto',
			borderRadius : '50%',
			background : '#fff'
		})
		.children()
			.css({
				width : size,
				height : size / 2,
				position : 'absolute',
				top : 100,
				margin : 'auto',
				textAlign : 'center',
				opacity : 0
			});

	e.appendTo('body').animate({
		opacity : 1
	}, speed, function(){
		e.find('.overall-element')
			.animate({
				opacity : 1,
				width : size,
				height : size
			}, speed, 'easeOutExpo', function(){
				e.find('.overall-element > div')
					.animate({
						opacity : 1,
						top : 70
					}, 600, 'easeOutExpo')
					.find('.js-icon')
						.css({
							display : 'block',
							marginBottom : 50
						})
						.animate({
							marginBottom : 0
						}, 600, 'easeOutExpo', function(){
							var dismissBtn = e.find('.btn[data-dismiss="true"]');

							if(dismissBtn.found())
								dismissBtn.click(hideFancyMessage).focus();
							else
								e.click();

							if(animateIconSettings.animate)
								animateIcon();
						});
			});
	});
}

/**
 * Esconde a mensagem circular criada através de <code>showFancyMessage()</code>
 * através de uma animação suave.
 */
window.hideFancyMessage = function()
{
	var speed = 200;

	$('.js-fancy-message').each(function(){
		var e = $(this);

		e.find('.overall-element').children().fadeOut(speed, function(){
			e.find('.overall-element').animate({
				opacity : 1,
				width : 0,
				height : 0
			}, speed, function(){
				e.fadeOut(speed, function(){
					e.remove();
				});
			});
		});
	});
}

/**
 * Marca uma linha da tabela como selecinada.
 * @param {jQuery} row Linha que será marcada.
 * @param {Boolean} checked (opcional) Indica se a linha está selecionada ou
 * não. Se não for informado, a linha será atualizada automaticamente.
 */
window.checkItem = function(row, checked)
{
   if(checked === undefined)
	   checked = !row.hasClass('row_selected');

   row.find('td:first :checkbox').prop('checked', checked);

   if(checked)
	   row.addClass('row_selected');
   else
	   row.removeClass('row_selected');

   var table = row.closest('table');
   table.find('thead .dropdown-toggle')[table.find('.row_selected').size() == 0 ? 'addClass' : 'removeClass']('disabled');
}

/**
 * Tenta recuperar a resposta JSON da chamada Ajax. Quando a chamada retorna,
 * erro o conteúdo da resposta é passada como string no primeiro parâmetro da
 * função de callback error(). Assim é possível recuperá-lo e transformá-lo em
 * um objeto JSON.
 * @param {Array} errorArguments Os argumentos recebidos pela função error() do
 * jQuery.
 * @returns {Object} Retorna o objeto JSON em caso de sucesso na recuperação, ou
 * um objeto vazio em caso de falhas.
 */
window.getAjaxError = function(errorArguments)
{
	var data = {};

	try
	{
		data = JSON.parse(errorArguments[0].responseText);
	}
	catch(e)
	{
		data = {};
	}

	return data;
}

/**
 * Retorna um número aleatório entre min e max.
 * @param {Number} min Número mínimo.
 * @param {Number} max Número máximo.
 * @returns {Number} Número aleatório.
 */
window.rand = function(min, max)
{
	return Math.floor((Math.random() * (max - min + 1)) + min);
}

/**
 * Realiza uma consulta de CEP. Caso o endereço seja localizado, os campos
 * de endereço são preenchidos. A consulta é feita via Ajax.
 * @param {String} cep CEP para consulta (com ou sem máscara).
 */
window.searchCep = function(cep)
{
	var grid = $('#cep').blur().closest('.grid');
	blockUI(grid);

	$.get('~/procurar-cep/' + cep, function(data){
		unblockUI(grid);

		if(data.success)
		{
			$('#logradouro').val(data.street).focus();
			$('#bairro').val(data.neighbor);
			$('#cidade').val(data.city);
			$('#uf').select2('val', data.uf);
		}
		else
		{
			$('#cep').focus();
			Notify.show(data.message, data.type);
		}
	}).fail(function(){
		var data = getAjaxError(arguments);
		unblockUI(grid);
		Notify.show(data.message || 'Ops! Não conseguimos consultar seu CEP agora. Você pode tentar novamente se quiser.', data.type || 'error');
	});
}

/**
 * Configura o vídeo da mídia para reprodução.
 * @param {HTMLVideo} video Referência do elemento de vídeo.
 * @returns {videojs} Retorna uma instância do videojs.
 */
window.setVideo = function(video)
{
	var vjs = videojs(video);

	[
		'playToggle', 'currentTimeDisplay', 'timeDivider',
		'volumeControl', 'volumeMenuButton', 'durationDisplay',
		'progressControl', 'remainingTimeDisplay',
		'fullscreenToggle'
	].forEach(function(component){
		vjs.controlBar.removeChild(vjs.controlBar.getChild(component));
	});

	vjs.controlBar.addChild('playToggle');
	vjs.controlBar.addChild('progressControl');
	vjs.controlBar.addChild('currentTimeDisplay');
	vjs.controlBar.addChild('timeDivider');
	vjs.controlBar.addChild('durationDisplay');
	vjs.controlBar.addChild('fullscreenToggle');

	$(video).bind('contextmenu', function(){
		return false;
	});

	return vjs;
}

/**
 * Retorna o HTML de uma barra de progresso.
 * @param {Number} progress Número relativo de 0 a 100. Este número será
 * processado para definir a cor da barra.
 * @returns {String} HTML da barra de progresso.
 */
window.getProgressBar = function(progress)
{
	var barType = getProgressBarColor(progress);
	return '<div class="progress-bar progress-bar-' + barType + ' animate-progress-bar" style="width: ' + progress + '%"></div>';
}

/**
 * Retorna a classe CSS que define a cor de uma barra de progresso.
 * @param {Number} progress Número relativo de 0 a 100.
 * @returns {String} Classe CSS para a cor da barra de progresso.
 */
window.getProgressBarColor = function(progress)
{
	var barType = '';

	if(progress < 60)
		barType = 'success';
	else if(progress < 80)
		barType = 'warning';
	else
		barType = 'danger';

	return barType;
}

/**
 * Configura o plugin affix do Bootstrap para os elementos informados por
 * <code>e</code>.
 * @param {jQuery} e Coleção de elementos que serão configurados.
 * @param {Number} triggerOffset Distância utilizada como trigger para fixar o
 * elemento.
 * @param {Number} offsetTop (opcional) Margem superior que será aplicada ao
 * elemento quando ele estiver fixado. O padrão é <code>90</code>.
 * @param {Boolean} autoUpdateHeight (opcional) Indica se altura do elemento
 * fixado deve ser atualizada automaticamente. O padrão é <code>true</code>.
 */
window.setupAffix = function(e, triggerOffset, offsetTop, autoUpdateHeight)
{
	if(offsetTop === undefined)
		offsetTop = 90;

	if(autoUpdateHeight === undefined)
		autoUpdateHeight = true;

	e.data('width', e.width()).data('height', e.height());

	e.affix({
		offset : {
			top : triggerOffset
		}
	}).on('affix.bs.affix', function(){
		e.data('width', e.width()).data('height', e.height());
	}).on('affixed.bs.affix', function(){
		var css = {
			width : e.data('width'),
			top : offsetTop
		};

		if(autoUpdateHeight)
			css.height = e.data('height');

		e.css(css);
	}).on('affixed-top.bs.affix', function(){
		var css = {
			width : '',
			top : ''
		};

		if(autoUpdateHeight)
			css.height = '';

		e.css(css);
	});

	if(window.scrollY >= triggerOffset)
		e.trigger('affixed.bs.affix');
}

/**
 * Exibe um alerta para impedir que o usuário deixe a página durante o
 * processamento de uma tarefa importante.
 * @param {String} msg (opcional) Mensagem a ser exibida para o usuário. Não é
 * suportado por todos os browsers.
 */
window.blockNavigation = function(msg)
{
	window.onbeforeunload = function(){
		return msg || 'Operação em andamento, aguarde';
	};
}

/**
 * Libera o bloqueio definido com <code>blockNavigation()</code>, permitindo com
 * que o usuário deixe a página normalmente.
 */
window.unblockNavigation = function()
{
	window.onbeforeunload = null;
}

/**
 * Configura o gerador automático de senha.
 */
window.setupPasswordGenerator = function()
{
	$('#js-generate-pwd').click(function(){
		var pwd = '';
		var size = $('#js-pwd-size').val();
		var chrs = ['abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', '0123456789', '!@#$%&*()_-+=[]{}<>~^:;/?,.|'];
		var chr = chrs.join('');
		var i = -1, a, x = -1;

		while(++i < size)
			pwd += chr.charAt(rand(0, chr.length));

		x = -1;

		while(++x < chrs.length)
		{
			a = chrs[x];

			if(x == chrs.length - 1)
				a = a.replace(/(.)/g, '\\$1');

			if(!pwd.match('[' + a + ']'))
			{
				console.log('No match ' + pwd + ' for ' + a);
				arguments.callee();
				return;
			}
		}

		$('.js-pwd').val(pwd).last().click();
		$('.js-pwd').first().trigger('keyup');
	});

	$('.js-pwd:last').click(function(){
		this.select();
	});

	$('.js-pwd:first').keyup(function(){
		var s = 0;
		var v = this.value;
		var p = $('.progress-bar');

		if(v.match('[a-z]'))
			s += 2;

		if(v.match('[A-Z]'))
			s += 2;

		if(v.match('[0-9]'))
			s += 2;

		if(v.match('[\\-\\!\\@\\#\\$\\%\\&\\*\\(\\)\\_\\+\\=\\[\\]\\{\\}\\~\\^\\:\\;\\/\\?\\,\\.\\|\\<\\>]'))
			s += 2;

		if(v.length >= 8)
			s += 1;

		if(v.length >= 14)
			s += 1;

		if(s < 6)
			p.attr('class', 'progress-bar-danger');
		else if((s >= 6) && (s <= 8))
			p.attr('class', 'progress-bar-warning');
		else
			p.attr('class', 'progress-bar-primary');

		s *= 10;
		p.addClass('progress-bar animate-progress-bar').css('width', s + '%');
	});
}

/**
 * Configura um campo com o plugin de copiar texto.
 * @param {Mixed} input Seletor CSS, objeto DOM ou objeto jQuery.
 */
window.copyOnFocus = function(input)
{
	try
	{
		var clipboard = new Clipboard('[data-clipboard-target]');
		input = $(input);

		clipboard.on('success', function(evt){
			evt.clearSelection();
			input.parent().tooltip('show');

			setTimeout(function(){
				input.parent().tooltip('hide');
			}, 1000);
		});

		clipboard.on('error', function(evt){
			console.log(evt);
		});

		input.on('click focus', function(evt){
			this.select();
		}).parent().tooltip({
			placement : 'top',
			trigger : 'manual',
			title : 'Copiado'
		});
	}
	catch(e)
	{
		console.log('Plugin Clipboard.js não carregado');
	}
}

/**
 * Copia o texto de um campo para outro ao digitar.
 *
 * A cópia é interrompida se o usuário modificar o valor do campo de destino.
 * A cópia também não é realizada caso o campo de destino esteja desabilitado.
 * @param {jQuery} source Campo de origem.
 * @param {jQuery} target Campo de destino.
 */
window.copyOnType = function(source, target)
{
	source.keyup(function(evt){
		if(!target.prop('disabled') && !target.data('isEdited'))
		{
			// dispara um evento dummy apenas para notificar o campo de destino
			// que o texto foi alterado
			var dummyEvent = jQuery.Event('keyup');
			dummyEvent.keyCode = 16; // SHIFT
			target.val(this.value).trigger(dummyEvent);
		}
	});

	target.keyup(function(evt){
		var key = evt.keyCode;
		var isNavigationKey = /^(9|1[36-8]|2[07]|3[3-9]|4[04-5]|9[13]|11[2-9]|12[0-3])$/.test(key);

		if(!isNavigationKey && !target.data('isEdited'))
			target.data('isEdited', true);
	});

	target.data('isEdited', source.val() != target.val());
}

/**
 * Chama a função callback dependendo da visibilidade da página.
 * @param {Boolean} isVisible Se for true, o callback será chamado
 * apenas quando a página estiver visível. Se for false, o callback será
 * chamado apenas quando a página estiver escondida (quando o usuário
 * navega para outra aba no navegador por exemplo).
 * @param {Function} callback Função que será chamada quando a
 * visibilidade for alcançada.
 */
window.pageOnVisible = function(isVisible, callback)
{
	var hidden = Modernizr.prefixed('hidden', document, false);
	var prefix = hidden.toLowerCase().replace('hidden', '');
	var event = prefix + 'visibilitychange';

	document.addEventListener(event, function(){
		if(isVisible ? !document[hidden] : document[hidden])
			callback();
	}, false);
}

/**
 * Atualiza a posição do Popover atrelado ao elemento informado.
 * @param {jQuery} e Elemento onde o Popover foi configurado.
 */
window.updatePopoverPosition = function(e)
{
	var popover = e.data('bs.popover');

	if(!!popover)
	{
		var placement = popover.options.placement;
		var position = popover.getPosition();
		var tip = popover.tip();
		var calculatedOffset = popover.getCalculatedOffset(placement, position, tip[0].offsetWidth, tip[0].offsetHeight);
		popover.applyPlacement(calculatedOffset, placement);
	}
}

/**
 * Atualiza a posição do Tooltip atrelado ao elemento informado.
 * @param {jQuery} e Elemento onde o Tooltip foi configurado.
 */
window.updateTooltipPosition = function(e)
{
	var tooltip = e.data('bs.tooltip');

	if(!!tooltip)
	{
		var placement = tooltip.options.placement;
		var position = tooltip.getPosition();
		var tip = tooltip.tip();
		var calculatedOffset = tooltip.getCalculatedOffset(placement, position, tip[0].offsetWidth, tip[0].offsetHeight);
		tooltip.applyPlacement(calculatedOffset, placement);
	}
}

/**
 * Adiciona suporte para múltiplas janelas modais abertas simultaneamente.
 */
window.supportMultipleModals = function()
{
	$(document).on('show.bs.modal', '.modal', function(){
		var zIndex = 1040 + (10 * $('.modal:visible').length);

		$(this).css('z-index', zIndex);

		setTimeout(function(){
			$('.modal-backdrop').not('.modal-stack').css('z-index', zIndex - 1).addClass('modal-stack');
		}, 0);
	});
}

/**
 * Trunca a string e substitui o final da string por três pontos.
 *
 * @param {string} str String que terá seu final substituido.
 * @param {string} size Valor informando a partir de qual ponto a string será
 * substituida.
 * @returns {string}
 */
window.decreaseText = function(str, size)
{
    if (str == undefined || str == 'undefined' || str == '' || size == undefined || size == 'undefined' || size == '')
        return str;

    var shortText = str;

    if(str.length >= size+3)
        shortText = str.substring(0, size).concat('...');

    return shortText;
}

/**
 * Recupera os valores de todos os inputs do seletor e retorna um único
 * array com os mesmos.
 *
 * @param {jQuery} selector Seletor que terá os valores recuperados.
 * @returns {Array}
 */
window.makeInputArray = function(selector)
{
	return $.makeArray(selector.map(function(){
		return this.value;
	}));
}