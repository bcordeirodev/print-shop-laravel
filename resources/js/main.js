$(document).ready(function()
{
	/**
	 * Relação de funções que são executadas no retorno de chamadas Ajax. Cada
	 * função recebe o objeto data devolvido pelo servidor.
	 * @type {Object}
	 */
	window.Callbacks = {
		/**
		 * Função executada antes do envio do formulário via Ajax. Deve ser
		 * sobrescrita para adicionar validações adicionais.
		 * @return {Boolean} Se retornar false o envio do formulário será
		 * cancelado. Retorna true por padrão.
		 */
		preSubmit : function()
		{
			return true;
		},

		/**
		 * Função executada após do envio do formulário via Ajax. Deve ser
		 * sobrescrita para adicionar comportamento adicional.
		 * @param {Boolean} success Indica se a submissão foi realizada com
		 * sucesso.
		 */
		postSubmit : function(success)
		{
		},

		/**
		 * Função executada para manipular os dados do formulário que serão
		 * enviados via Ajax. Deve ser sobrescrita para adicionar comportamento
		 * adicional.
		 * @param {Array} data O array contém objetos com duas propriedades
		 * apenas: name, value.
		 * @return {Array} O array deve seguir o mesmo formato do array
		 * recebido, contendo objetos com duas propriedades: name, value.
		 */
		serializeData : function(data)
		{
			return data;
		},

		/**
		 * Redireciona a página para a URL definida em data.url.
		 * @param {Object} data Objeto contendo a resposta de uma chamada Ajax
		 * feita por algum formulário. Deve conter a propriedade url.
		 */
		redirect : function(data)
		{
			unblockNavigation();

			if(!!data.time)
			{
				if(!!data.message && !!data.type)
					Notify.show(data.message, data.type);

				setTimeout(function(){
					window.location.href = data.url;
				}, data.time);
			}
			else
			{
				window.location.href = data.url;
			};
		},

		/**
		 * Exibe uma mensagem de sucesso para o usuário ao final do upload da
		 * imagem.
		 * @param {Object} data Objeto com a resposta Ajax do servidor.
		 * @param {jQuery} dz Elemento HTML associado ao Dropzone.
		 * @param {Dropzone} dzObj Instância do Dropzone.
		 */
		userUploadSuccess : function(data, dz, dzObj)
		{
			if(!!data.url)
				dz.find('.dz-details img').attr('src', data.url);
		},

		/**
		 * Exibe uma mensagem de sucesso quando um novo cadastro básico é
		 * adicionado.
		 * @param {Object} data
		 */
		basicDataAdded : function(data)
		{
			var form = $('form');

			form[0].reset();
			form.find('select, input.js-select2').select2('val', '');
			form.find(':input').each(function(){
				removeInputError(this);
			});

			$('.table').DataTable().draw();

			if(!!data.isTag)
			{
				$('#pai').empty().append(data.options);
				prettySelect($('#pai'));
			}

			Notify.show('Cadastro adicionado com sucesso', Notify.SUCCESS);
		},

		/**
		 * Executa ações após uma tabela dinâmica ter sido carregada.
		 * @param {jQuery} table Referência da tabela que acabou de ser
		 * carregada.
		 * @param {Object} data Dados retornados do servidor.
		 */
		tableLoaded : function(table, data)
		{
			if(!data.success)
				Notify.show(data.message || 'Ocorreu um erro ao tentar carregar os registros da tabela.', data.type || Notify.ERROR);
		},

		/**
		 * Exibe uma mensagem.
		 * @param {Object} data Dados retornados do servidor.
		 */
		message : function(data)
		{
			Notify.show(data.message, data.type);
		}
	};

    /*
     * Formatação dos campos select.
     */
    try
    {
        prettySelect('select,.js-select');
    }
    catch(e)
    {
        error(e);
    }

    /*
	 * Tabelas dinâmicas.
	 */
	try
	{
		if(!!$.fn.dataTable && !!$.fn.dynamicTable)
			$.dynamicTable.init();

		if($('.js-dynamic-table').length > 0)
		{
			$('.js-dynamic-table').dynamicTable({
				filterContainer : $('.filter-export-container')
			});
		}
	}
	catch(e)
	{
		error(e);
	}

    /*
     * Habilita o gerador de senha.
     */
    if($('#js-generate-pwd').length)
        setupPasswordGenerator();

//	/*
//	 * Configuração padrão das URL para chamadas Ajax com jQuery.
//	 *
//	 * Se a URL começar com ~, será traduzida automaticamente com resolveUrl().
//	 */
//	$.ajaxSetup({
//		beforeSend : function(jqXHR, options){
//			if(options.url.indexOf('~') === 0)
//				options.url = resolveUrl(options.url);
//		}
//	});

	/*
	 * Contração e expansão das grids.
	 */
	$('.grid .tools .collapse, .grid .tools .expand').on('click', function (){
		var el = $(this).parents('.grid').children('.grid-body');

		if($(this).hasClass('collapse'))
		{
			$(this).removeClass('collapse').addClass('expand');
			el.closest('.grid-body').css('overflow', 'hidden');
			el.slideUp(200);
		}
		else
		{
			$(this).removeClass('expand').addClass('collapse');
			el.slideDown(200, function (){
				el.closest('.grid-body').css('overflow', '');
			});
		}
	});

	$('.grid-title.clickable').on('click', function(evt)
	{
		var target = $(evt.target);
		var header = target.is('.grid-title') ? target : target.closest('.grid-title');

		if(header.hasClass('clickable') && !target.hasClass('btn') && (target.closest('.btn').length == 0) && !target.hasClass('ios7-switch') && (target.closest('.ios7-switch').length == 0))
		{
			var parent = $(this).parent();
			var el = parent.children('.grid-body');
			var link = parent.find('.grid-title .tools a:last');

			if(link.hasClass('collapse'))
			{
				link.removeClass('collapse').addClass('expand');
				el.closest('.grid-body').css('overflow', 'hidden');
				el.slideUp(200);
			}
			else
			{
				link.removeClass('expand').addClass('collapse');
				el.slideDown(200, function (){
					el.closest('.grid-body').css('overflow', '');
				});
			}
		}
	}).find('a').unbind('click');

	$('.grid header .input-group a').click(function(evt){
		evt.stopPropagation();
	});

	/*
	 * Formatação dos campos de telefone.
	 */
	try
	{
		if($.fn.mask)
		{
			/*
			 * Telefone
			 */
			$("input[type='tel'], .js-tel").mask("00 00000-0000", {reverse: true});

			/*
			 * CPF
			 */
			$('.js-cpf').mask("000.000.000-00", {reverse: true});

			/*
			 * Dinheiro
			 */
			$('.js-money').mask("#.##0,00", {reverse: true});

			/*
			 * Data e hora
			 */
			$('.js-datetime-mask').mask('00/00/0000 00:00:00');
		}
	}
	catch(e)
	{
		error(e);
	}

	/*
	 * Tooltips.
	 */
	try
	{
		$('body').tooltip({
			selector : '.tip',
			container : 'body'
		}).delegate('.tip', 'click', function(){
			if(/^(a|button)$/i.test(this.nodeName))
				$(this).tooltip('hide');
		});
	}
	catch(e)
	{
		error(e);
	}

	/*
	 * Popovers.
	 */
	try
	{
		$('[data-toggle=popover]').each(function(){
			$(this).popover({
				html : true,
				trigger : $(this).data('trigger') || 'hover',
				container : $(this).data('container') || 'body'
			});
		});
	}
	catch(e)
	{
		error(e);
	}

	/*
	 * Validação global de formulário.
	 */
	try
	{
		$('.js-form').each(function(){
			$(this).validate({
				focusInvalid : false,
				ignore : '',
				invalidHandler: function(event, validator){
					var e = $(validator.errorList[0].element);
					var isSelect2 = e.hasClass('js-select') || (e[0].nodeName.toLowerCase() == 'select');
					var isHidden = e.is(':hidden');

					if(isSelect2)
						scrollToElement(e.prev(), true);
					else if(isHidden)
						scrollToElement(e.closest('.controls'), true);
					else
						scrollToElement(e, true);

					Notify.show('Corrija os campos destacados em vermelho', Notify.ERROR);

					setTimeout(function(){
						if(isSelect2)
							e.select2('open');
						else if(isHidden && e.parent().hasClass('js-timepicker'))
							e.next().focus();
						else
							e.focus();
					}, 50);
				},
				errorPlacement : function(error, element){
					setInputError($(element), 'Este campo é obrigatório');
				},
				success : function(label, element){
					removeInputError(element);
				},
				submitHandler : function(form){
					if(Callbacks.preSubmit())
					{
						form = $(form);

                        /*
                         * Inclusão do CSRF Token
                         */
                        if(!form.find('#_token').length)
                            form.append('<input type="hidden" name="_token" id="_token" value="' + $('meta[name="csrf-token"]').attr('content') + '">');

						var mainButton = form.find('.btn.js-submit');

						form.find('.error-control').each(function(){
							removeInputError($(this).find(':input'));
						});

//						form.find('.tip [data-original-title]').each(function(){
//							$(this).tooltip('destroy');
//						});

						mainButton.blockButton();
						Notify.dismiss();

						$.post(form.attr('action') + '?' + (new Date).getTime(), Callbacks.serializeData(form.serializeArray()), function(data)
                        {
							mainButton.blockButton();

                            if(!!data.callback)
                                Callbacks[data.callback](data);
                            else if(!!data.message)
                                Notify.show(data.message, data.type, {title : data.title || undefined , centerParent : data.centerParent !== undefined ? data.centerParent : undefined});

							Callbacks.postSubmit(data.success);
						}, 'json').fail(function()
                        {
							var data = getAjaxError(arguments);

                            if(!!data.errors)
                                displayResultErrors(data.errors, form);

                            if(!!data.errorCallback)
                                Callbacks[data.errorCallback](data);

							Notify.show(data.message || 'Parece que alguma coisa saiu errada. Tente novamente.', data.type || Notify.ERROR, {title : data.title || undefined});
							mainButton.blockButton();
							Callbacks.postSubmit(false);
						});

//                        $.ajax({
//                            url: form.attr('action') + '?' + (new Date).getTime(),
//                            type: 'post',
//                            headers: {
//                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//                            },
//                            data : Callbacks.serializeData(form.serializeArray()),
//                            success: function(result)
//                            {
//                                mainButton.blockButton();
//
//                                    if(!!data.callback)
//                                        Callbacks[data.callback](data);
//                                    else if(!!data.message)
//                                        Notify.show(data.message, data.type, {title : data.title || undefined , centerParent : data.centerParent !== undefined ? data.centerParent : undefined});
//
//                                    Callbacks.postSubmit(data.success);
//                            },
//                            fail: function (result)
//                            {
//                                var data = getAjaxError(arguments);
//
//                                if(!!data.errors)
//                                    displayResultErrors(data.errors, form);
//
//                                if(!!data.errorCallback)
//                                    Callbacks[data.errorCallback](data);
//
//                                Notify.show(data.message || 'Parece que alguma coisa saiu errada. Tente novamente.', data.type || Notify.ERROR, {title : data.title || undefined});
//                                mainButton.blockButton();
//                                Callbacks.postSubmit(false);
//                            }
//                        });
					}

					return false;
				}
			});
		});
	}
	catch(e)
	{
		error(e);
	}

	/*
	 * Reinicia o formulário.
	 */
	$('.js-reset').click(function(){
		var form = $(this).closest('form');
		form[0].reset();
		removeInputError(form.find(':input'));
		scrollToTop();
		hideMessage();
	});

	/*
	 * Upload de arquivos.
	 */
	try
	{
		Dropzone.autoDiscover = false;

		$('.dropzone').each(function(){
			var dz = $(this);
			var dzObj;

			dz.dropzone({
				url : resolveUrl(dz.data('url')),
				maxFiles : 1,
				uploadMultiple : false,
				addRemoveLinks : false,
				clickable : true,
				autoProcessQueue : true,
				parallelUploads : 1,
				thumbnailWidth : 200,
				thumbnailHeight : 200,
				init : function(){
					this.on('addedfile', function(file){
						dz.removeClass('dz-clickable alert alert-error').find('.dz-message').hide();
						dz.find('.dz-message').children(0).show().next().remove();
						dz.find('.alert').remove();
						blockUI(dz.parents('.grid'));
					});
					this.on('error', function(file, data, xhr){
                        alert(111);
						dz.addClass('dz-clickable alert alert-error').find('.dz-message').show();

						dzObj.removeAllFiles();

						if(!!data.message)
						{
							dz.find('.dz-message').children(0)
								.hide()
								.after('<span>' + data.message + '</span>');
						}

						if(!!data.errorCallback)
							Callbacks[data.errorCallback](data);
					});
					this.on('success', function(file, data){
						if(data.success)
							dzObj.disable();

						if(!!data.callback)
							Callbacks[data.callback](data);
					});
					this.on('complete', function(file, data){
						unblockUI(dz.parents('.grid'));
					});
				},

				dictDefaultMessage : '<i class="mdi mdi-upload"></i> ' + dz.data('message') || '<i class="mdi mdi-upload"></i> Jogue seu arquivo aqui ou clique para selecionar',
				dictFallbackMessage : 'Seu navegador não suporta envio de arquivos com drag\'n\'drop.',
				dictFallbackText : 'Use os campos abaixo para enviar seus arquivos',
				dictInvalidFileType : 'O tipo do arquivo não é aceito',
				dictFileTooBig : 'O arquivo é muito grande',
				dictResponseError : 'Ocorreu um erro ao transferir o arquivo',
				dictCancelUpload : 'Cancelar',
				dictCancelUploadConfirmation : 'Quer mesmo cancelar o envio?',
				dictRemoveFile : 'Remover',
				dictMaxFilesExceeded : 'Você excedeu o número máximo de arquivos'
			});

			dzObj = Dropzone.forElement(dz[0]);

			if(dz.attr('disabled') || dz.hasClass('disabled'))
				dzObj.disable();
		});
	}
	catch(e)
	{
		missingPlugin('dropzone');
	}

//	/*
//	 * Formatação dos campos select.
//	 */
//	try
//	{
//		prettySelect('select,.js-select');
//
//		/*
//		 * BUGFIX: corrige problema de foco em dispositivos mobile.
//		 */
//		if(isMobile())
//		{
//			window.fixMobileBlur = true;
//			$('.select2-drop .select2-input').on('focus', function(evt){
//				if(fixMobileBlur)
//				{
//					evt.preventDefault();
//					this.blur();
//
//					setTimeout(function(){
//						document.activeElement.blur();
//					}, 30);
//				}
//			}).on('click', function(evt){
//				fixMobileBlur = false;
//			});
//		}
//	}
//	catch(e)
//	{
//		error(e);
//	}

//	/*
//	 * Formatação dos campos de data.
//	 */
//	try
//	{
//		setInputDate('.js-date');
//	}
//	catch(e)
//	{
//		error(e);
//	}
//
//	/*
//	 * Campo de tempo.
//	 */
//	try
//	{
//		setInputTime('.js-timepicker');
//	}
//	catch(e)
//	{
//		error(e);
//	}
//
//	/*
//	 * Campo de tempo.
//	 */
//	try
//	{
//		setInputClock($('.js-input-clock'));
//	}
//	catch(e)
//	{
//		error(e);
//	}

	/*
	 * Abas.
	 */
	$('.nav-pills, .nav-tabs').find('a').click(function(e){
		e.preventDefault();
		$(this).tab('show');
	});

	/*
	 * Retorna a página anterior.
	 */
	$('.js-back-page').click(function(){
		 window.history.back();
	});
});

