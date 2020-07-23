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
 * @name jQuery.colorWidget
 * @fileOverview Este arquivo define um plugin jQuery.
 * @author Diego Andrade <diego.andrade@interativatecnologia.com.br>
 */

(function(){
	'use strict';

	/**
	 * Define uma nova cor para o componente.
	 *
	 * Apenas as instâncias passadas serão atualizadas.
	 * @param {String} color Cor em hexadecimal começando com #.
	 * @param {jQuery} btn (opcional) Botão onde o colorpicker foi instanciado.
	 * @param {jQuery} input (opcional) Campo de texto.
	 * @param {jQuery} preview (opcional) Elemento utilizado para
	 * pré-visualização da cor selecionada.
	 */
	function setColor(color, btn, input, preview)
	{
		if(!!btn)
		{
			btn.data('colorWidget.skip', true);
			btn.colorpicker('setValue', color);
		}

		if(!!input)
		{
			var rgb = color[0] != '#' ? color.match(/.*\((\d+), ?(\d+), ?(\d+)\).*/) : false;
			var hex = null;

			if(rgb)
				hex = ((1 << 24) | (parseInt(rgb[1]) << 16) | (parseInt(rgb[2]) << 8) | parseInt(rgb[3])).toString(16).substr(1);
			else
				hex = color.substring(1);

			input.val(hex);
		}

		if(!!preview)
			preview.css('background', color);
	}

	/**
	 * Reinicia o estado do componente.
	 * @param {jQuery} btn Botão onde o colorpicker foi instanciado.
	 * @param {jQuery} input Campo de texto.
	 * @param {jQuery} preview Elemento utilizado para pré-visualização da cor
	 * selecionada.
	 */
	function clear(btn, input, preview)
	{
		var options = btn.parent().data('colorWidget.options');
		btn.colorpicker('setValue', options.defaultColor);
		input.val(options.defaultColor ? options.defaultColor.substring(1) : '');
		preview.css('background', options.defaultPreviewColor);
	}

	/**
	 * Destrói o componente.
	 * @param {jQuery} btn Botão onde o colorpicker foi instanciado.
	 * @param {jQuery} input Campo de texto.
	 * @param {jQuery} widget Instância do componente.
	 * selecionada.
	 */
	function destroy(btn, input, widget)
	{
		btn.colorpicker('destroy').removeData('colorWidget.skip');
		input.off('keyup focus');
		widget.removeData('colorWidget.ready').removeData('colorWidget.options');
	}

	/**
	 * Transforma os elementos selecionados em componentes seletores de cor.
	 * @param {String} fn (opcional) Se informado, executa uma ação específica.
	 * As ações disponíveis são:
	 * <ul>
	 * <li><code>setColor</code></li>
	 * <li><code>clear</code></li>
	 * </ul>
	 * @param {Object} val (opcional) Dependendo da ação selecionada, é possível
	 * passar um valor para ela através deste parâmetro.
	 * @returns {jQuery} Retorna o objeto jQuery original.
	 */
	jQuery.fn.colorWidget = function(fn, val)
	{
		return this.each(function(){
			var widget = $(this);
			var btn = widget.find('.js-select-color');
			var input = btn.siblings('input');
			var preview = btn.siblings('span');

			if(!widget.children('input').attr('disabled'))
			{
				if(!widget.data('colorWidget.ready'))
				{
					var color = input.val();
					var defaults = {defaultColor : null, defaultPreviewColor : '#eee'};
					var options = $.extend({}, defaults, typeof fn == 'object' ? fn : {});

					widget.data('colorWidget.ready', true)
						.data('colorWidget.options', options);
					btn.colorpicker();

					btn.on('changeColor', function(evt){
						if(!btn.data('colorWidget.skip'))
						{
							var color = evt.color.toHex();
							setColor(color, null, input, preview);
						}
						else
						{
							btn.data('colorWidget.skip', false);
						}
					});

					input.keyup(function(evt){
						var color = this.value.toLowerCase().replace(/[^0-9a-f]/gi, '').substring(0, 6);

						if(color != this.value.toLowerCase())
							this.value = color;

						if(color.length > 0)
						{
							if((color.length == 3) || (color.length == 6))
								setColor('#' + color, btn, null, preview);
						}
						else
						{
							clear(btn, input, preview);
						}
					}).focus(function(){
						btn.colorpicker('show');
					});

					if(!!color)
						setColor('#' + color, btn, input, preview);
				}

				if(!!fn && (typeof fn == 'string'))
				{
					switch(fn)
					{
						case 'setColor':
							setColor(val, btn, input, preview);
							break;
						case 'clear':
							clear(btn, input, preview);
							break;
						case 'destroy':
							destroy(btn, input, widget);
							break;
					}
				}
			}
		});
	};
})();