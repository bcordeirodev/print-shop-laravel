/**
 * Faz animação de um número dentro de um elemento da página.
 * @param {Number} stop Número final (alvo). Pode ser um inteiro ou um float.
 * @param {Number} duration Duração da animação em milisegundos.
 * @param {String} ease Efeito da animação. O padrão é swing.
 * @param {Number} precision Número de casas decimais exibidos durante e no
 * número final da animação.
 * @returns {jQuery} Retorna o objeto jQuery.
 */
jQuery.fn.animateNumbers = function(stop, duration, ease, precision)
{
	return this.each(function(){
		var $this = $(this);
		var start = parseFloat($this.text().trim().replace(/,/g, '.'));

		if(precision === undefined)
			precision = 0;

		if(typeof stop == 'string')
			stop = Number(stop.replace(',', '.'));

		$({value : start}).animate({value : stop}, {
			duration : (duration == undefined ? 1000 : duration),
			easing : (ease == undefined ? 'swing' : ease),
			step : function(){
				$this.text(Number(this.value.toFixed(precision)).toLocaleString());
			},
			complete : function (){
				var n = 0;
				var text = $this.text().trim();

				if(parseInt(text) !== stop)
					n = Number(stop.toFixed(precision));
				else
					n = Number(Number(text.replace(/,/g, '.')).toFixed(precision));

				if(isNaN(n))
					n = 0;

				$this.text(n.toLocaleString());
			}
		});
	});
};