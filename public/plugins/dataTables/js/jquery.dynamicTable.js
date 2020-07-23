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
 * @name jQuery.dynamicTable
 * @fileOverview Este arquivo define um plugin jQuery.
 * @author Diego Andrade <diego.andrade@interativatecnologia.com.br>
 */

(function(){
	'use strict';

	/**
	 * Tradução do plugin DataTable.
	 * @type {Object}
	 */
	var defaultDataTableLanguage = {
		aria : {
			sortAscending : ': ative para order em ordem crescente',
			sortDescending : ': ative para order em ordem decrescente'
		},
		paginate : {
			first : '<i class="mdi mdi-chevron-double-left"></i>',
			previous : '<i class="mdi mdi-chevron-left"></i>',
			next : '<i class="mdi mdi-chevron-right"></i>',
			last : '<i class="mdi mdi-chevron-double-right"></i>'
		},
		emptyTable : 'Não há registros na tabela',
		info : 'Exibindo _START_ a _END_ de _TOTAL_ registros',
		infoEmpty : 'Nenhum registro sendo exibido',
		infoFiltered : '(filtrado de um total de _MAX_ registros)',
		infoPostFix : '',
		thousands : '.',
		decimal : ',',
		lengthMenu : '_MENU_ ',
		loadingRecords : 'Carregando...',
		search : 'Busca: ',
		url : '',
		zeroRecords : 'Nenhum registro encontrado'
	};

	/**
	 * Configura os filtros da tabela.
	 * @param {jQuery} table Instância da tabela dinâmica.
	 * @param {jQuery} filterContainer Componente de filtros.
	 */
	function setupTableFilters(table, filterContainer)
	{
		if(!filterContainer.data('filters:ready'))
			filterContainer.filtersExport({table : table});
		else
			filterContainer.filtersExport('setTable', {table : table});
	}

	/**
	 * Recarrega os dados da tabela a partir de um conjunto novo de dados.
	 *
	 * Os dados anteriores serão substituídos pelos novos.
	 * @param {jQuery} table Instância da tabela dinâmica.
	 * @param {Array} rows Novo conjunto de dados.
	 */
	function reloadData(table, rows)
	{
		var dt = table.DataTable();
		var page = dt.page();

		table.one('draw.dt', function(){
			dt.page(page).draw(false);
		});

		dt.rows().remove();
		dt.rows.add(rows).draw(false);
	}

	/**
	 * Transforma uma tabela comum em uma tabela dinâmica utilizando o plugin
	 * DataTable.
	 * @param {Object} opts (opcional) Configurações opcionais para o plugin.
	 * Além das opções do DataTable, é possível informar um parâmetro chamado
	 * <code>filterContainer</code> (um objeto jQuery) para indicar o container
	 * de filtros usados em conjunto com a tabela. Se informado, este container
	 * será posicionado na parte de cima da tabela.
	 *
	 * Este parâmetro também pode ser o nome de uma ação disponível para
	 * execução. As ações disponíveis são:
	 * <ul>
	 * <li><code>rows</code></li>
	 * <li><code>reload</code></li>
	 * </ul>
	 * @returns {jQuery} Retorna o objeto jQuery original.
	 */
	jQuery.fn.dynamicTable = function(opts)
	{
		var args = arguments;

		return this.each(function(){
			var table = $(this);

			if(!table.data('dynamicTable:ready'))
			{
				if(table.find('td.empty').length == 0)
				{
					var loadByAjax = table.data('source') !== undefined;
					var isRecoveringFilters = opts && opts.filterContainer && opts.filterContainer.data('state-saved');
					var dataURL = loadByAjax ? resolveUrl(table.data('source')) : null;
					var tableOpts = {
						processing : false,
						serverSide : loadByAjax,
						paginate : table.data('paginate') != false,
						lengthChange : table.data('length') != false,
						pageLength : table.data('page-length') || 10,
						lengthMenu : [5, 10, 25, 50, 100],
						filter : table.data('filter') != false,
						sort : table.data('sort') != false,
						info : table.data('info') != false,
						autoWidth : false,
						stateSave : table.data('state') != false,
//						stateDuration : -1, // -1 = sessionStorage, >= 0 = localStorage
						responsive : {
							details : false
						},
						drawCallback : function(settings){
							var checkAll = table.find('.check-all');
							var checkAllRecords = table.parent().find('.check-all-records');
							var doCheck = !!table.parent().find('.check-all-records').data('checked') && (table.api().page.info().pages > 1);
							checkAll.prop('checked', doCheck);

							if(doCheck)
							{
								table.find('tbody tr[role=row]').each(function(){
									checkItem($(this), true);
								});

								if(checkAllRecords.found())
									checkAllRecords.html('<b>' + table.api().page.info().recordsTotal.toLocaleString() + '</b> registros selecionados');
							}
							else
							{
								checkAll.parent().tooltip('hide');
								table.find('thead .dropdown-toggle').addClass('disabled');
							}

							table.filter('.multi-actions').find('tbody tr[role=row]').click(function(evt){
								if(!$(evt.target).is('a,.btn') && ($(evt.target).closest('a,.btn').length == 0))
								{
									if(this.parentNode.nodeName.toLowerCase() == 'tbody')
										evt.preventDefault();

									checkItem($(this));
								}
							});

							if(loadByAjax)
							{
								unblockUI(table);
								Callbacks.tableLoaded(table, settings.json);
							}
						},
						language : defaultDataTableLanguage
					};

					if(loadByAjax)
					{
						if(opts && opts.filterContainer && (opts.filterContainer.length > 0))
						{
							prettySelect(opts.filterContainer.find('select,.js-select'));

							if(isRecoveringFilters)
							{
								setupTableFilters(table, opts.filterContainer);

								var params = opts.filterContainer.filtersExport('queryString');

								if(/\?/.test(table.data('source')))
									params = '&' + params.slice(1);

								dataURL += params;
							}
						}

						tableOpts.ajax = {
							url : dataURL,
							data : function(data){
								blockUI(table);
								return data;
							}
						};
					}

					tableOpts = $.extend({}, tableOpts, opts);
					table.dataTable(tableOpts);

					table.find('thead .dropdown-menu a').click(function(evt){
						evt.preventDefault();
						var link = $(this);
						var url = this.href;
						var rows = table.find('tbody .row_selected');
						var doAction = function()
						{
							blockUI(table);
							Notify.dismiss();

							if(table.parent().find('.check-all-records').data('checked'))
							{
								url += '/todos';
							}
							else
							{
								rows.find(':checkbox').each(function(){
									url += '/' + this.value;
								});
							}

							rows.animate({opacity : .4}, 'fast');

							$.get(url, function(data){
								unblockUI(table);

								if(data.success)
								{
									Notify.show(data.message, data.type);
									table.api().ajax.reload();
								}
								else
								{
									rows.animate({opacity : 1}, 'fast');
									Notify.show(data.message || 'Não foi possível executar a ação desejada. Tente novamente.', data.type || Notify.ERROR, {title : data.title || 'Ops!'});
								}
							}).fail(function(){
								var data = getAjaxError(arguments);
								rows.animate({opacity : 1}, 'fast');
								unblockUI(table);
								Notify.show(data.message || 'Parece que alguma coisa saiu errada. Tente novamente.', data.type || Notify.ERROR, {title : data.title || 'Ops!'});
							});
						};

						if(link.data('confirm'))
						{
							var title = '', text = '', btnContent = '', btnClass = '';

							switch(link.data('behavior'))
							{
								case 'remove':
									title = 'Confirmar remoção';
									text = 'Deseja mesmo remover os registros selecionados?';
									btnContent = 'Sim, remover selecionados';
									btnClass = 'btn-danger';
									break;
								default:
									title = 'Confirmar operação';
									text = 'Deseja mesmo realizar esta operação?';
									btnContent = 'Sim, continuar';
									btnClass = 'btn-success';
									break;
							}

							if(link.data('appearance'))
								btnClass = 'btn-' + link.data('appearance');

							showConfirm(title, text, btnContent, function(modal){
								modal.modal('hide');
								doAction();
							}, btnClass);
						}
						else if(url != 'javascript:;')
						{
							doAction();
						}
					});

					var quickFilter = table.parent().find('.dataTables_filter input');

					if(quickFilter.length == 1)
					{
						quickFilter.prop('placeholder', 'Filtro rápido');
						quickFilter.parent()[0].removeChild(quickFilter[0].previousSibling);
					}

					if(opts && opts.filterContainer && (opts.filterContainer.length > 0))
					{
						quickFilter.before(
							'<div class="btn-group pull-left m-r-10">\
								<a href="javascript:;" class="btn btn-white filter-toggle-btn" data-toggle="button" title="Filtros avançados"><i class="mdi mdi-filter"></i></a>\
								<a href="javascript:;" class="btn btn-white table-reload-btn" title="Atualizar registros"><i class="mdi mdi-autorenew"></i></a>\
							</div>'
						);

						quickFilter.prev().children().tooltip({
							container : 'body'
						}).click(function(){
							$(this).tooltip('hide');
						});

						quickFilter.prev().find('.filter-toggle-btn').click(function(){
							var link = $(this);
							var container = link.closest('.grid-body').find('.filter-export-container');
//							link.children().toggleClass('text-white');
							link.tooltip('hide');

							if(container.hasClass('hide'))
							{
								container.hide().removeClass('hide').slideDown(200);
							}
							else
							{
								container.slideUp(200, function(){
									container.addClass('hide');
								});
							}
						});

						quickFilter.prev().find('.table-reload-btn').click(function(){
							table.api().ajax.reload();
						});

						/*
						 * Configuração dos filtros.
						 */
						setupTableFilters(table, opts.filterContainer);

						table.data('filterContainer', opts.filterContainer);
						table.before(opts.filterContainer);

						/*
						 * Recarrega os filtros usados anteriormente.
						 */
						opts.filterContainer.filtersExport('recover');
					}

					prettySelect(table.parent().find('select,.js-select'));

					table.find('.check-all').click(function(){
						var checked = $(this).prop('checked');
						var checkAll = $(this);

						checkAll.closest('table').find('tbody tr[role=row]').each(function(){
							checkItem($(this), checked);
						});

						if(table.data('check-all-records'))
						{
							if(checked && (table.api().page.info().pages > 1))
							{
								checkAll.parent()
									.attr('title', '<span class="check-all-records cursor-pointer display-block">Selecionar todos os<br><b>' + table.api().page.info().recordsTotal.toLocaleString() + '</b> registros</span>')
									.tooltip('fixTitle');

								checkAll.data('tooltipTimerID', setTimeout(function(){ checkAll.parent().tooltip('show') }, 300));
							}
							else
							{
								checkAll.parent().tooltip('hide');
								clearTimeout(checkAll.data('tooltipTimerID'));
							}
						}
					});

					if(table.data('check-all-records'))
					{
						table.find('.check-all').parent().tooltip({
							placement : 'right',
							trigger : 'manual',
							container : table,
							html : true
						}).on('shown.bs.tooltip', function(){
							table.parent().find('.check-all-records').closest('.tooltip').css('z-index', 100);
						}).on('hide.bs.tooltip', function(){
							table.parent().find('.check-all-records').data('checked', false).closest('.tooltip').removeClass('tooltip-success');
							table.find('.check-all').parent().addClass('check-default').removeClass('check-success');
						});

						table.parent().on('click', '.check-all-records', function(){
							var me = $(this);
							var checkAll = table.find('.check-all');
							var tooltip = me.closest('.tooltip');
							var msg = '';

							me.data('checked', !me.data('checked'));

							if(me.data('checked'))
							{
								msg = '<b>' + table.api().page.info().recordsTotal.toLocaleString() + '</b> registros selecionados';
								checkAll.parent().addClass('check-success').removeClass('check-default');
								tooltip.addClass('tooltip-success');
							}
							else
							{
								msg = 'Selecionar todos os<br><b>' + table.api().page.info().recordsTotal.toLocaleString() + '</b> registros';
								checkAll.parent().addClass('check-default').removeClass('check-success');
								tooltip.removeClass('tooltip-success');
							}

							me.html(msg);
							updateTooltipPosition(tooltip);
						});
					}
				}

				table.on('page.dt', function(){
					document.activeElement.blur();
				}).data('dynamicTable:ready', true);
			}

			if((arguments.length > 0) && (typeof opts == 'string'))
			{
				switch(opts)
				{
					case 'rows':
						var data = args[1];

						if(data instanceof Array)
							reloadData(table, data);
						else
							throw Error('Os novos dados para a tabela são inválidos');
						break;
					case 'reload':
						table.DataTable().ajax.reload();
						break;
				}
			}
		});
	};

	/**
	 * Objeto estático do plugin de tabelas dinâmicas.
	 * @type Object
	 */
	jQuery.dynamicTable = {
		/**
		 * Define as configurações padrões iniciais para todas as tabelas dinâmicas.
		 */
		init : function()
		{
			var DataTable = $.fn.dataTable;

			/* Set the defaults for DataTables initialisation */
			$.extend(true, DataTable.defaults, {
				dom : "<'clearfix toolbar w-100-p'<'pull-right'f><'pull-left'l>>rt<'clearfix text-right w-100-p'<'display-inline-block m-r-10'i> <'display-inline-block'p>>",
				pagingType : 'dynamicPaging',
				language : {
					lengthMenu : '_MENU_'
				}
			});

			/* Default class modification */
			$.extend(DataTable.ext.classes, {
				sWrapper : 'dataTables_wrapper form-inline',
				sFilterInput : '',
				sLengthSelect : ''
			});

			/* Custom pagination */
			$.extend(DataTable.ext.pager, {
				dynamicPaging : function(page, pages)
				{
					var range = [];

					if(pages > 1)
					{
						var pagesVisible = Math.min(pages, 5); // deve ser ímpar
						var middlePage = Math.floor(pagesVisible / 2);
						var pad = (middlePage + 1) * -1;
						var i = -1;
						var n = null;

						while(++i < pagesVisible)
						{
							if(pages > pagesVisible)
							{
								if(page < middlePage)
									n = i;
								else
									n = page + (++pad);
							}
							else
							{
								n = i;
							}

							if(n < pages)
								range.push(n);
							else
								break;
						}
					}
					else
					{
						range.push(0);
					}

					return [ 'first', 'previous', range, 'next', 'last' ];
				}
			});
		}
	};
})();