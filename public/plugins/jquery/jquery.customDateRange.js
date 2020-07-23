/**
 * @name jQuery.customDateRange
 * @fileOverview Este arquivo define um plugin jQuery.
 * @author Diego Andrade <diego.andrade@interativatecnologia.com.br>
 */

(function(){
	'use strict';

	/**
	 * Transforma os elementos selecionados em componentes de seleção de datas.
	 * @param {String|Object} fn (opcional) Pode ser um objeto contendo as
	 * configurações iniciais do componente, ou uma string indicando uma ação a
	 * ser executada.
	 *
	 * Se informada uma string, executa uma das ação disponíveis:
	 * <ul>
	 * <li><code>set</code>: define o período selecionado. Neste caso
	 * <code>val</code> deve ser um objeto com as propriedades
	 * <code>startDate</code> e <code>endDate</code>;</li>
	 * <li><code>clear</code>: limpa os valores selecionados;</li>
	 * <li><code>destroy</code>: destrói o componente.</li>
	 * </ul>
	 * @param {Object} val (opcional) Dependendo da ação selecionada, é possível
	 * passar um valor para ela através deste parâmetro.
	 * @returns {jQuery} Retorna o objeto jQuery original.
	 */
	jQuery.fn.customDateRange = function(fn, val)
	{
		return this.each(function(){
			var dateRangeContainer = $(this);

			if(!dateRangeContainer.data('customDateRange.ready'))
			{
				dateRangeContainer.data('customDateRange.ready', true);
				var defaults = {
					startDateInput : dateRangeContainer.find('input[name="data-inicio"]'),
					endDateInput : dateRangeContainer.find('input[name="data-termino"]'),
					isMobileLayout : null,
					inline : true,
					alwaysOpen : true,
					container : dateRangeContainer,
					separator : ' a ',
					format : 'DD/MM/YYYY',
					language : 'pt',
					customArrowPrevSymbol : '<i class="mdi mdi-chevron-left"></i>',
					customArrowNextSymbol : '<i class="mdi mdi-chevron-right"></i>',
					showShortcuts : dateRangeContainer.data('shortcuts') !== false,
					customShortcuts :
					[
						{
							name : 'hoje',
							dates : function()
							{
								var today = moment().toDate();
								return [today, today];
							}
						},
						{
							name : 'próx. 7 dias',
							dates : function()
							{
								var start = moment().toDate();
								var end = moment().add(6, 'days').toDate();
								return [start, end];
							}
						},
						{
							name : 'próx. 30 dias',
							dates : function()
							{
								var start = moment().toDate();
								var end = moment().add(29, 'days').toDate();
								return [start, end];
							}
						}
					],
//					shortcuts :
//					{
//						'next-days' : [7, 30]
//						next : ['week', 'month', 'year']
//					},
					hoveringTooltip : function(days, startTime, hoveringTime)
					{
						var text = '';

						if(days == 1)
							text = 'Selecione a data final';
						else
							text = days + ' dias';

						return text;
					},
					getValue : function()
					{
						var dates = '';

						if(startDate.val() && endDate.val())
							dates = startDate.val() + ' a ' + endDate.val();
						else if(startDate.val() && !endDate.val())
							dates = startDate.val() + ' a ' + startDate.val();
						else if(!startDate.val() && endDate.val())
							dates = endDate.val() + ' a ' + endDate.val();

						return dates;
					},
					setValue : function(s, s1, s2)
					{
						startDate.val(s1);
						endDate.val(s2);
					}
				};
				var options = $.extend({}, defaults, typeof fn == 'object' ? fn : {});
				var clearBtn = $('<button class="btn btn-danger btn-xs m-l-20" type="button">Limpar</button>');
				var startDate = options.startDateInput;
				var endDate = options.endDateInput;
				var isMobileLayout = options.isMobileLayout !== null ? options.isMobileLayout : screen.width <= 480;
				var disabledMode = startDate.attr('disabled') || endDate.attr('disabled');
				options.singleMonth = isMobileLayout;
				options.showShortcuts = options.showShortcuts && !disabledMode;

				delete options.startDateInput, options.endDateInput, options.isMobileLayout;
				dateRangeContainer.dateRangePicker(options);

				setTimeout(function(){
					dateRangeContainer.find('.month-wrapper').css('width', '100%');

					if(isMobileLayout)
						dateRangeContainer.addClass('mobile-layout');
				}, 60);

				clearBtn.click(function(){
					dateRangeContainer.data('dateRangePicker').clear();
					startDate.val('');
					endDate.val('');
				});

				dateRangeContainer.find('.normal-top').append(clearBtn);

				if(disabledMode)
				{
					dateRangeContainer.on('datepicker-first-date-selected', function(evt, obj){
						dateRangeContainer.data('dateRangePicker').clear();
					});
				}
			}

			if(typeof fn == 'string')
			{
				switch(fn)
				{
					case 'set':
						dateRangeContainer.data('dateRangePicker').setDateRange(val.startDate, val.endDate);
						break;
					case 'clear':
						dateRangeContainer.find('.normal-top .btn-danger').click();
						break;
					case 'destroy':
						dateRangeContainer.data('dateRangePicker').destroy();
						break;
				}
			}
		});
	};
})();