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
 * @name Notify
 * @fileOverview Este arquivo define um objeto que funciona como um módulo
 * independente.
 * @author Diego Andrade <diego.andrade@interativatecnologia.com.br>
 */

(function(){
	'use strict';

	/**
	 * Objeto utilizado para exibir notificações dinâmicas.
	 * @type {Object}
	 */
	var NotificationManager = {
		/**
		 * Elemento utilizado como recipiente das notificações.
		 * @type {jQuery}
		 */
		container : null,

		/**
		 * Referência ao elemento HTML da notificação em exibição.
		 * @type {jQuery}
		 */
		currentNotification : null,

		/**
		 * Tempo de exibição da notificação.
		 * @type {Number}
		 */
		delay : 7000,

		/**
		 * ID do timeout da notificação.
		 * @type {Number}
		 */
		timeoutID : null,

		/**
		 * Inicializa o componente de notificações.
		 */
		initialize : function()
		{
			NotificationManager.container = $('#notify-manager');
		},

		/**
		 * Expande a notificação passada para exibir os detalhes de seu
		 * conteúdo.
		 * @param {jQuery} notification Instância da notificação.
		 */
		open : function(notification)
		{
			notification.addClass('open');

			setTimeout(function(){
				notification.addClass('active');
			}, 500);
		},

		/**
		 * Objeto responsável por exibir e remover as notificações.
		 * @type {Object}
		 */
		Notify : {
			/**
			 * Define uma notificação a nível de informação.
			 * @type {String} info
			 */
			INFO : 'info',

			/**
			 * Define uma notificação a nível de sucesso.
			 * @type {String} success
			 */
			SUCCESS : 'success',

			/**
			 * Define uma notificação a nível de aviso.
			 * @type {String} warning
			 */
			WARNING : 'warning',

			/**
			 * Define uma notificação a nível de erro.
			 * @type {String} error
			 */
			ERROR : 'error',

			/**
			 * Exibe uma notificação.
			 * @param {String} message Conteúdo da notificação.
			 * @param {String} type (opcional) Tipo (nível) da notificação.
			 * Define o aspecto e o tempo de exibição da notificação. Aceita as
			 * constantes:
			 * <ul>
			 * <li><code>Notify.INFO</code> (padrão)</li>
			 * <li><code>Notify.SUCCESS</code></li>
			 * <li><code>Notify.WARNING</code></li>
			 * <li><code>Notify.ERROR</code></li>
			 * </ul>
			 * @param {Object} options (opcional) Objeto com configurações
			 * adicionais para a notificação. Os parâmetros aceitos são:
			 * <ul>
			 * <li><code>title</code>: Título da notificação.</li>
			 * <li><code>delay</code>: Tempo de exibição da notificação em
			 * milisegundos. O padrão depende do tipo da notificação, e vai de
			 * 2s a 10s.</li>
			 * <li><code>callback</code>: Função que será chamada quando a
			 * notificação for removida.</li>
			 * <li><code>autoOpen</code>: Indica se a notificação deve ser
			 * "aberta" por padrão. Se for <code>true</code>, assim que a
			 * notificação for exibida ela será aberta em seguida em uma segunda
			 * animação. Se for <code>false</code> o usuário terá que passar o
			 * mouse sobre a notificação para abrí-la. O padrão é
			 * <code>true</code>.</li>
			 * </ul>
			 */
			show : function(message, type, options)
			{
				if(!type)
					type = 'info';

				if(!!NotificationManager.currentNotification)
					this.dismiss();

				var icon = '';
				var title = '';
				var callback = null;
				var delay = NotificationManager.delay;
				var autoOpen = true;
				var centerParent = true;

				switch(type)
				{
					case this.INFO:
						icon = 'alert-circle-outline';
						title = 'Informação';
						break;
					case this.SUCCESS:
						icon = 'check';
						title = 'Sucesso';
						delay = 2000;
						break;
					case this.WARNING:
						icon = 'alert-outline';
						title = 'Atenção';
						break;
					case this.ERROR:
						icon = 'alert';
						title = 'Ops!';
						type = 'danger';
						delay = 10000;
						break;
					default:
						console.error('O tipo de notificação "' + type + '" é inválido');
						break;
				}

				if(!!options)
				{
					if(options.title !== undefined)
						title = options.title;

					if(options.delay !== undefined)
						delay = options.delay;

					if(options.callback !== undefined)
						callback = options.callback;

					if(options.autoOpen !== undefined)
						autoOpen = options.autoOpen;

					if(options.centerParent !== undefined)
						centerParent = options.centerParent;
				}

				if(!!message)
				{
					message = '<div class="notify-text">' +
								message +
							'</div>';
				}
				else
				{
					message = '';
				}

				var notification = $(
					'<div class="notify-message ' + type + '">' +
						'<div class="notify-icon">' +
							'<div>' +
								'<i class="mdi mdi-' + icon + '"></i>' +
							'</div>' +
							'<span class="notify-progress"></span>' +
						'</div>' +
						'<div class="notify-content">' +
							'<h2>' + title + '</h2>' +
							message +
						'</div>' +
					'</div>'
				);

				if(!message)
					notification.find('h2').addClass('m-t-25');

				
				if(centerParent)
					NotificationManager.container.addClass('center-parent');
				else
					NotificationManager.container.removeClass('center-parent');

				notification
					.one('mouseenter', function(){
						Notify.keep();
						NotificationManager.open(notification);
						notification.find('.notify-progress').fadeOut('fast', function(){
							$(this).remove();
						});
					})
					.one('click', function(){
						Notify.dismiss(callback);
					});

				NotificationManager.container.append(notification).show();
				NotificationManager.currentNotification = notification;
				NotificationManager.timeoutID = setTimeout(function(){
					Notify.dismiss(callback);
				}, delay);

				if(autoOpen)
				{
					setTimeout(function(){
						NotificationManager.open(notification);
					}, 600);
				}
			},

			/**
			 * Remove a notificação em exibição.
			 * @param {Function} callback (opcional) Função a ser chamada após
			 * a notificação ter sido removida.
			 */
			dismiss : function(callback)
			{
				if(NotificationManager.timeoutID > 0)
				{
					clearTimeout(NotificationManager.timeoutID);
					NotificationManager.timeoutID = 0;

					NotificationManager.currentNotification.addClass('dismiss');

					setTimeout(function(){
						if(NotificationManager.timeoutID == 0)
						{
							NotificationManager.container.empty().hide();
							NotificationManager.currentNotification = null;

							if(!!callback)
								callback();
						}
					}, 150);
				}
			},

			/**
			 * Mantém a notificação em exibição.
			 *
			 * O temporizador utilizado para remover a notificação é cancelado
			 * fazendo com que ela não seja removida automaticamente.
			 */
			keep : function()
			{
				clearTimeout(NotificationManager.timeoutID);
			}
		}
	};

	window.Notify = NotificationManager.Notify;
	$(NotificationManager.initialize);
})();