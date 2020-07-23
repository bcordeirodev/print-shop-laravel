/*
 * The MIT License
 *
 * Copyright 2016 Interativa Tecnologia <www.interativatecnologia.com.br>.
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in
 * all copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
 * THE SOFTWARE.
 */

/**
 * @name jQuery.filtersExport
 * @fileOverview Este arquivo define um plugin jQuery.
 * @author Diego Andrade <diego.andrade@interativatecnologia.com.br>
 */

(function(){
	'use strict';

	/**
	 * Forma uma query string de acordo com os filtros selecionados.
	 * @param {jQuery} filters Coleção de filtros.
	 * @returns {String} Query string resultante.
	 */
	function getFiltersQueryString(filters)
	{
		var params = '?';

		filters.each(function(){
			var filter = $(this);
			var val = filter.find(':input[name^=valor]');
			val = val.data('value') !== undefined ? val.data('value') : (val[0].nodeName.toLowerCase() == 'select' ? val.select2('val') : val.val());

			params += (params == '?' ? '' : '&')
					+ 'campo[]=' + filter.find(':input[name^=campo]').select2('val')
					+ '&condicao[]=' + filter.find(':input[name^=condicao]').select2('val')
					+ '&valor[]=' + val
					+ '&operador[]=' + filter.find(':input[name^=operador]').select2('val');
		});

		return params;
	}

	/**
	 * Filtra a tabela de acordo com os filtros selecionados.
	 * @param {jQuery} table Instância da tabela.
	 */
	function doFilterTable(table)
	{
		var filters = table.data('filterContainer').find('.js-filter');
		var requiredFilters = filters.find('.js-col-value [required="required"]');
		var btn = table.data('filterContainer').find('.js-filter-table');
		var isValid = true;

		if(requiredFilters.found())
		{
			requiredFilters.each(function(){
				var input = $(this);

				if(input.val() == '')
				{
					isValid = false;
					setInputError(input, 'Filtro obrigatório');
				}
				else
				{
					removeInputError(input);
				}
			});
		}

		if(isValid)
		{
			if(!btn.hasClass('busy'))
			{
				var params = getFiltersQueryString(filters);
				var oldCallback = Callbacks.tableLoaded;

				if(/\?/.test(table.data('source')))
					params = '&' + params.slice(1);

				Callbacks.tableLoaded = function(table, data){
					btn
						.blockButton()
						.prev().attr('disabled', false);

					oldCallback(table, data);
					Callbacks.tableLoaded = oldCallback;
				};

				btn
					.blockButton()
					.prev().attr('disabled', true);

				table.data('filterContainer').data('filtering', true);
				table.dataTable().api().ajax.url(resolveUrl(table.data('source')) + params).load();
			}
		}
		else
		{
			Notify.show('Existem filtros obrigatórios não preenchidos', Notify.WARNING);
		}
	}

	/**
	 * Carrega os valores de um filtro.
	 * @param {jQuery} input Campo do filtro.
	 * @param {Boolean} reset Indica se o campo de condição deve ser reiniciado.
	 * @param {Function} callback (opcional) Função executada no término do
	 * carregamento do filtro. Só é chamada se o carregamento for bem sucedido.
	 */
	function loadFilter(input, reset, callback)
	{
		$.get(APP_URL + input.data('controller') + '/carregar-filtro?column=' + input.select2('val'), function(data){

			if(data.success)
			{
				if(!data.input.html)
					data.input.html = '<input type="text" name="valor[]" class="form-control w-100-p" placeholder="Insira um valor">';
//				else if(data.input.isSelect)
//					data.input.html = '<select name="valor[]" class="w-r-100 no-padding" data-search="true">' + data.input.html + '</select>';

				var newInputValue = $(data.input.html);
				var parent = input.closest('.js-filter').find('.js-col-value div');
				var conditionInput = input.closest('.js-filter').find('.js-col-condition select');
				var conditionValue = reset ? '' : conditionInput.select2('val');
				var isDefaultType = !data.filterType || (data.filterType == 'default');
				var required = data.input.isSelect || data.required;

				parent.find('select,.js-select').select2('destroy');
				parent.empty().replaceWith('<div class="controls w-100-p"></div>');
				input.closest('.js-filter').find('.js-col-value div').append(newInputValue);

				if(data.input.isSelect)
				{
					setTimeout(function(){
						newInputValue.select2('val', newInputValue.find('option').first().attr('value'));
					}, 300);
				}

				if(!isDefaultType)
				{
					conditionInput.find('option').addClass('hide');
					conditionInput.find('option[data-type~=' + data.filterType + ']').removeClass('hide');

					switch(data.filterType)
					{
						case 'date':
							setInputDate(newInputValue);
							newInputValue.attr('placeholder', 'dd/mm/aaaa');
							required = true;
							break;
						case 'money':
							newInputValue.maskMoney({
								allowNegative : true,
								allowZero : true,
								thousands : '.',
								decimal : ','
							});
							break;
					}
				}
				else
				{
					conditionInput.find('option').removeClass('hide');
				}

				if(data.input.isSelect)
					prettySelect(newInputValue);
				else if(!!data.input.mask)
					newInputValue.mask(data.input.mask).attr('placeholder', data.input.mask);

				if(conditionValue === '')
					conditionValue = conditionInput.find('option:not(.hide)').first().attr('value');

				newInputValue.attr('required', required);
				conditionInput.select2('val', conditionValue);

				if(!!callback)
					callback(data);
			}
			else
			{
				Notify.show(data.message, data.type);
			}
		}).fail(function(jqXHR){
			if(jqXHR.status > 0)
				Notify.show('Ops! Não foi possível carregar o filtro. Tente novamente por favor.', Notify.ERROR);
		});
	}

	/**
	 * Configura o comportamento dos filtros presentes na página.
	 * @param {jQuery} filterContainer Componente pai dos filtros.
	 * @param {jQuery} table Instância da tabela relacionada aos filtros.
	 */
	function setupFilters(filterContainer, table)
	{
		/**
		 * Adiciona um novo filtro.
		 */
		var addFilter = function(reference){
			var clone = templateFilter.clone();

//			clone.find('.tip').tooltip('destroy');
			clone.find('.tooltip').remove();
			clone.find('input').val('');
			clone.find('select').select2('destroy');
			clone.find('select').prev().remove();

			if(clone.find('.js-remove-filter').hasClass('hide'))
				clone.find('.js-remove-filter').removeClass('hide');

			clone.find('select').each(function(){
				var select = $(this);
				select.val(select.children().first().val());
			});

			prettySelect(clone.find('select'));

			clone.hide();
			$(reference).closest('.js-filter').after(clone);
			loadFilter(clone.find(':input.js-select-filter'), true, function(){
				clone.slideDown('fast', function(){
					clone.css('overflow', '');
				});
			});
		};

		/**
		 * Template dos campos de filtro, usado para adicionar novos campos
		 * dinamicamente.
		 * @type {jQuery}
		 */
		var templateFilter = filterContainer.find('.js-filter:first').clone();
		templateFilter.find('[name^=valor]').removeAttr('data-value');
		filterContainer.find('.js-filter').find('.tip');

		/*
		 * Adiciona um campo de filtro.
		 */
		filterContainer.delegate('.js-add-filter', 'click', function(){
			addFilter(this);
		});

		/*
		 * Remove um campo de filtro.
		 */
		filterContainer.delegate('.js-remove-filter', 'click', function(){
			$(this)
//				.tooltip('destroy')
				.closest('.js-filter').slideUp('fast', function(){
					if(filterContainer.find('.js-filter').length == 1)
						addFilter(this);

					$(this).remove();
				});
		});

		/*
		 * Reseta todos os campos de filtro.
		 */
		filterContainer.delegate('.js-reset-filters', 'click', function(){
			var btn = $(this);

			if(!btn.attr('disabled'))
			{
				resetFilters(filterContainer);

				if(!!table)
				{
					table.closest('.dataTables_wrapper').find('.filter-toggle-btn.filtering').removeClass('filtering');
					table.dataTable().api().ajax.url(resolveUrl(table.data('source'))).load();
				}
			}
		});

		/*
		 * Aplica os filtros selecionados à tabela de registros.
		 */
		if(!!table)
		{
			filterContainer.delegate('.js-filter-table', 'click', function(){
				doFilterTable(table);
			});

			filterContainer.delegate('.js-filters :input', 'keyup', function(evt){
				if(evt.keyCode == 13)
					doFilterTable(table);
			});
		}

		/*
		 * Carrega um campo de filtro quando o usuário seleciona o campo que deseja
		 * usar.
		 */
		filterContainer.delegate('.js-select-filter', 'change', function(){
			loadFilter($(this), true);
		});

		if(!!table)
		{
			/*
			 * Exporta os registros da tabela de acordo com os filtros selecionados.
			 */
			filterContainer.delegate('.js-export-table', 'click', function()
			{
				var loader = $('<em class="js-loader m-l-20 text-muted"><span class="inline-loader m-r-5"><span class="loader"></span></span> Aguarde, esta operação pode levar alguns minutos</em>');
				var filters = filterContainer.find('.js-filter');
				var params = getFiltersQueryString(filters);
				var url = resolveUrl(table.data('source'));

				if(url.indexOf('?') > -1)
					url += '&' + params.substring(1);
				else
					url += params;

				url += '&exportar=1&tipo=' + $(this).data('type');

				$(this).closest('.btn-group').after(loader);
				blockUI(loader.closest('.grid'));

				$.get(url, function(data)
				{
					unblockUI(loader.closest('.grid'));
					loader.remove();

					if(data.success)
						window.location.href = data.url;
					else if(!!data.message)
						Notify.show(data.message, data.type);

				}).fail(function()
				{
					Notify.show('Ops! Não foi possível exportar os dados. Tente novamente por favor.', Notify.ERROR);
					unblockUI(loader.closest('.grid'));
					loader.remove();
				}).complete(function()
				{
					unblockUI(loader.closest('.grid'));
					loader.fadeOut('fast', function(){
						loader.remove();
					});
				});
			});

			/*
			 * Gera um relatório de acordo com os filtros selecionados.
			 */
			filterContainer.delegate('.js-report', 'click', function(){
				var filters = filterContainer.find('.js-filter');
				var params = getFiltersQueryString(filters);
				var url = APP_URL + filters.first().find('select.js-select-filter').data('controller') + '/relatorio/' + $(this).data('type') + params;

				window.location.href = url;
			});
		}
	}

	/**
	 * Reinicia o componente de filtros para o seu estado inicial.
	 * @param {jQuery} filterContainer Componente pai dos filtros.
	 */
	function resetFilters(filterContainer)
	{
		filterContainer.data('filtering', false);
		filterContainer.find('.js-filter').not(':first').slideUp('fast', function(){
			$(this).remove();
		});
		filterContainer.find('.js-filter input').val('');
		filterContainer.find('.js-filter select').each(function(){
			var select = $(this);
			select.select2('val', select.find('option').first().prop('value'));
		});

		filterContainer.find('.js-select-filter').closest('.js-filter').find('.js-col-value div').empty().append('<input type="text" name="valor[]" class="form-control w-100-p" placeholder="Insira um valor">');

		loadFilter(filterContainer.find('.js-filter:first :input.js-select-filter'), true);
	}

	/**
	 * Restaura o componente de filtros.
	 * @param {jQuery} filterContainer Componente pai dos filtros.
	 */
	function recoverFilters(filterContainer)
	{
		var isRecoveringFilters = filterContainer.data('state-saved');
		filterContainer.data('filtering', true);

		filterContainer.find('select,.js-select').filter('.js-select-filter').each(function(){
			var input = $(this);
			var valueInput = input.closest('.form-group').nextAll('.js-col-value');
			var oldValue = valueInput.find('input').data('value');

			loadFilter(input, !isRecoveringFilters, function(data){
				if(filterContainer.data('showFiltersTimeout'))
					clearTimeout(filterContainer.data('showFiltersTimeout'));

				if(valueInput.find('select,.js-select').length == 1)
					valueInput.find('select,.js-select').select2('val', oldValue);
				else
					valueInput.find('input').val(oldValue);

				filterContainer.data('showFiltersTimeout', setTimeout(function(){
					if(isRecoveringFilters)
					{
						filterContainer.removeAttr('data-state-saved');
						var toggle = filterContainer.closest('.grid').find('.filter-toggle-btn').addClass('filtering');

						if(toggle.size() == 1)
						{
							toggle.attr('title', 'Filtros em uso').tooltip('fixTitle').tooltip('show');

							setTimeout(function(){
								toggle.tooltip('hide').attr('title', 'Filtros avançados').tooltip('fixTitle');
							}, 2000);
						}
					}
				}, 500));
			});
		});
	}

	/**
	 * Configura a tabela relacionada ao componente de filtros.
	 * @param {jQuery} filterContainer Componente pai dos filtros.
	 * @param {jQuery} table Tabela relacionada ao componente de filtros.
	 */
	function setTable(filterContainer, table)
	{
		filterContainer.data('filters:table', table);
	}

	/**
	 * Transforma os elementos da coleção atual em componentes de filtros.
	 * @param {String} fn (opcional) Ação que deve ser executada pelo plugin. Os
	 * valores possíveis são:
	 * <ul>
	 * <li><code>filter</code></li>
	 * <li><code>reset</code></li>
	 * <li><code>recover</code></li>
	 * <li><code>queryString</code></li>
	 * <li><code>loadFilter</code></li>
	 * <li><code>setTable</code></li>
	 * </ul>
	 * @param {Object} opts (opcional) Configurações para a inicialização do
	 * plugin ou para a execução de alguma ação. Sua estrutura e valores
	 * possíveis dependem da ação que será executada.
	 * @returns {jQuery} Retorna o objeto jQuery original.
	 */
	jQuery.fn.filtersExport = function(fn, opts)
	{
		var returnValue = this;

		if(!opts && (typeof fn == 'object'))
		{
			opts = fn;
			fn = null;
		}

		opts = $.extend({}, opts);

		this.each(function(){
			var filterContainer = $(this);

			if(!filterContainer.data('filters:ready'))
			{
				var table = null;

				if(opts.table)
				{
					table = opts.table;
					setTable(filterContainer, table);
				}

				setupFilters(filterContainer, table);

//				if(filterContainer.data('state-saved'))
//					recoverFilters(filterContainer);

				filterContainer.data('filters:ready', true);
			}

			switch(fn)
			{
				case 'filter':
					doFilterTable(filterContainer.data('filters:table'));
					break;
				case 'reset':
					resetFilters(filterContainer);
					break;
				case 'recover':
					recoverFilters(filterContainer);
					break;
				case 'queryString':
					returnValue = getFiltersQueryString(filterContainer.find('.js-filter'));
					break;
				case 'loadFilter':
					loadFilter(opts.input, opts.reset, opts.callback); //TODO corrigir chamada
					break;
				case 'setTable':
					setTable(filterContainer, opts.table);
					break;
				default:
					break;
			}
		});

		return returnValue;
	};
})();