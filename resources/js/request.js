$(document).ready(function()
{
	/**
	 * Transoforma o box informado via paramêtro em um objeto Dropzone.
	 *
	 * @param {jQuery} boxDropzone Seletor com o box que será usado.
	 */
	function setFilesReplace(boxDropzone)
	{
		if(!boxDropzone.data('event-added'))
		{
			var queue = boxDropzone.find('.upload-queue');
			var box = boxDropzone.find('.dz-upload-file');

			var dzObj = new Dropzone('#' + box.attr('id'),
			{
				url : resolveUrl(box.data('url')),
				uploadMultiple : false,
				parallelUploads : 1,
				autoProcessQueue : true,
				addRemoveLinks : false,
				clickable : true,

				init : function(){
					var dz = $(this.element);

					this.on('sending', function(file)
					{
						file.id = file.name.replace(/\W/g, '-') + (new Date()).getTime();
						dz.find('.dz-preview').remove();

						queue.append(
							'<div id="' + file.id + '" class="js-box-file">'
								+ '<div class="progress progress-striped active m-t-10" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">'
										+'<div class="progress-bar progress-bar-success"></div>'
								+ '</div>'
							+'</div>'
						);
					});

					this.on('error', function(file, data, xhr){
						var e = $('#' + file.id);
						e.remove();
						Notify.show(data.message, data.type);
					});

					this.on('success', function(file, data){
						var e = $('#' + file.id);
						var inputs = "<input type='hidden' name='arquivo-id' value='" + data.id + "'>";

						e.append(inputs);
						box.hide(300);
					});

					/**
					 * Informa que o arquivo foi enviado com sucesso.
					 */
					this.on('complete',function(file){
						var e = $('#' + file.id);

						e.removeClass('white').addClass('blue').find('.js-progress').slideUp('fast');
						e.find('.progress').remove();
						e.find('button:first').removeClass('hide');
						removeInputError(e.closest('.box-dropzone'));

						setTimeout(function(){
							e.append(`
								<div class="text-white clearfix font-14" style="background-color: #1e4176;padding: 5px !important; height:47px">
									<span class="display-inline-block m-l-10" style="margin-top:8px;">Arquivo <strong>${file.name}</strong> adicionado com sucesso.</span> <i class="mdi mdi-check m-r-10 font-24 pull-right"></i>
								</div>
							`);
						}, 350);
					});

					this.on('uploadprogress', function(file, progress){
						var e = $('#' + file.id);
						e.find('progress-stripped').attr('aria-valuenow', progress);
						e.find('.progress-bar-success').attr('style','width:'+ progress +'%' );
					});
				},

				dictDefaultMessage : '<i class="fa fa-upload"></i> Jogue seu arquivo aqui ou clique para selecionar',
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

			boxDropzone.attr('data-event-added', true);
		}
	}

	if($('.box-dropzone').length)
		setFilesReplace($('.box-dropzone'));

//	/**
//	 * Método utilizado exlusivamente no upload dos recibos dos pedidos
//	 * utilizados pelo perfil RH.
//	 */
//	function setFilesReceipt()
//	{
//		var queue = $('#upload-queue');
//		var dzObj = new Dropzone('.dz-upload-file', {
//			url : resolveUrl($('.dz-upload-file').data('url')),
//			uploadMultiple : false,
//			parallelUploads : 1,
//			autoProcessQueue : true,
//			addRemoveLinks : false,
//			clickable : true,
//
//			init : function(){
//				var dz = $(this.element);
//
//				this.on('sending', function(file){
//					file.id = file.name.replace(/\W/g, '-') + (new Date()).getTime();
//					dz.find('.dz-preview').remove();
//					queue.append(
//						'<div id="' + file.id + '" class="m-b-15 m-t-15 col-md-3 js-box-file">'
//							+ '<span class="semi-bold"> '+ file.name +'</span>'
//							+ '<span class="pull-right">'
//								+ '<a href="javascript:;" object-type="HtmlLink">'
//									+ '<i class="mdi mdi-close text-black"></i>'
//								+ '</a>'
//							+ '</span>'
//							+ '<div class="progress progress-striped active m-t-10" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">'
//									+'<div class="progress-bar progress-bar-success"></div>'
//							+ '</div>'
//						+'</div>'
//					);
//
//					var cidade = $('#' + file.id).find('input[name="cidade"]');
//					prettySelect('#' + file.id + ' select');
//					prettySelect(cidade);
//				});
//
//				this.on('error', function(file, data, xhr){
//					var e = $('#' + file.id);
//					e.remove();
//					showMessage(data.message, data.type);
//				});
//
//				this.on('success', function(file, data){
//					var e = $('#' + file.id);
//
//					var inputs = "<input type='hidden' name='nome-original[]' value='" + data.originalName + "'>"
//							+ "<input type='hidden' name='nome-atual[]' value='" + data.currentName + "'>";
//
//					e.append(inputs);
//
//					e.find('a').click(function(){
//						e.hide("slide", { direction: "left" }, 1000, function(){
//							e.remove();
//						});
//					});
//				});
//
//				/**
//				 * Informa que o arquivo foi enviado com sucesso.
//				 */
//				this.on('complete',function(file){
//					var e = $('#' + file.id);
//					e.removeClass('white').addClass('blue').find('.js-progress').slideUp('fast');
//					e.find('.progress').remove();
//					e.find('button:first').removeClass('hide');
//
//					e.find('button:first').on("click", function(){
//						e.find('.tile-footer').toggleClass('hide');
//					});
//				});
//
//				this.on('uploadprogress', function(file, progress){
//					var e = $('#' + file.id);
//					e.find('progress-stripped').attr('aria-valuenow', progress);
//					e.find('.progress-bar-success').attr('style','width:'+ progress +'%' );
//				});
//			},
//
//			dictDefaultMessage : '<i class="fa fa-upload"></i> Jogue seu arquivo aqui ou clique para selecionar',
//			dictFallbackMessage : 'Seu navegador não suporta envio de arquivos com drag\'n\'drop.',
//			dictFallbackText : 'Use os campos abaixo para enviar seus arquivos',
//			dictInvalidFileType : 'O tipo do arquivo não é aceito',
//			dictFileTooBig : 'O arquivo é muito grande',
//			dictResponseError : 'Ocorreu um erro ao transferir o arquivo',
//			dictCancelUpload : 'Cancelar',
//			dictCancelUploadConfirmation : 'Quer mesmo cancelar o envio?',
//			dictRemoveFile : 'Remover',
//			dictMaxFilesExceeded : 'Você excedeu o número máximo de arquivos'
//		});
//	}

//	if($('#dropzone-rh').length)
//		setFilesReceipt();

	/*
	 * Função responsável por atualizar o id na aba do modal que será usado
	 * na substituição do arquivo.
	 */
	$('.js-replace').click(function()
	{
		$('.modal.js-modal-file').attr('data-id', $(this).attr('data-id'));
		$('.modal.js-modal-file').modal('show');
	});

	/*
	 * Função responsável salvar o novo arquivo na arte.
	 */
	$('.js-save-material').click(function()
	{
		if($('.js-box-file').length)
		{
			var btn = $(this);
			var modal = $('.modal');

			btn.blockButton();

			var postData = {
                _token  : $('meta[name="csrf-token"]').attr('content'),
				id : modal.data('id'),
				'arquivo-id' : $('input[name="arquivo-id"]').val()
			};

			$.post(resolveUrl('~/pedido/alterar-arquivo'), postData, function(data)
			{
				btn.blockButton();
				Notify.show(data.message, data.type);

				if(data.success)
				{
					$('.upload-queue').empty();
					$('#dropzone').show();
					modal.modal('hide');
				}
				else
				{
					modal.modal('hide');
				}
			}).fail(function()
            {
				btn.blockButton();
				modal.modal('hide');
				showMessage('Ocorreu um erro ao salvar o arquivo, por favor tente novamente', 'error');
			});
		}
		else
		{
			setInputError($('.box-dropzone'), 'Adicione o arquivo para poder salvar');
		}
	});

	/*
	 * Evento responsável por aprovar ou não o pedido feito pelo candidato
	 * (PRODUTORA e PRESIDENTE).
	 */
	$('.js-approve').click(function()
	{
		var btn = $(this);
		var approve = btn.data('approve');
        var motiveArea = 'motivo-' + Math.random();

		var title = approve ? 'Aprovar <strong>Pedido</strong>' : 'Motivo <strong>Reprovação</strong>';
		var text = 'Deseja realmente aprovar este pedido?';

		var text = `
						<p>
							Caso tenha alguma observação sobre o pedido é
							necessário informa-la.
						</p>
						<input class='form-control' type='text' name='${motiveArea}'>`;

		/**
		 * Ação responsável por aprovar ou reprovar um pedido.
		 */
		var action = function(modal)
		{
            modal.modal('hide');
			btn.blockButton();

			var postData =
			{
                _token  : $('meta[name="csrf-token"]').attr('content'),
				id      : $('#id').val(),
				status  : approve,
				motivo  : $('input[name="' + motiveArea + '"]').first().val()
			};

			if(btn.data('method') == 'aprovacao-presidente')
			{
				var sendBrasilia = $('input:checked');

				if(sendBrasilia.length)
					postData['material-brasilia'] = makeInputArray($('input:checked'));
			}

            $.ajax({
                type : "POST",
                url : btn.data('method'),
                data : postData,
                success : function(data)
                {
                    btn.blockButton();

                    if(data.message)
                        Notify.show(data.message, data.type);

					setTimeout(function(){
						window.location.href = data.url;
					}, 5000);
                },
                error : function()
                {
                    btn.blockButton();
                    Notify.show('Ocorreu um erro ao aprovar/reprovar o pedido', 'error');
                }
            });
		};

		showConfirm(title, text, (approve ? 'Confirmar' : 'Salvar'), action, (approve ? 'btn-success' : 'btn-danger'));
	});

//	/*
//	 * Tabela usada na aprovação do presidente, quanto o usuário desfocar do
//	 * input o valor informado é salvo em nossa base de dados.
//	 */
//	$( "table.materials" ).on( "focusout", "input", function()
//	{
//		var input	= $(this);
//		var id		= input.data('id');
//		var value	= $(this).val();
//		var box		= input.parent();
//
//		/*
//		 * Se o valor informado no input for igual ao valor original ou se o
//		 * número informado for muito pequeno, a  requisição é cancelada.
//		 */
//		if(value.replace( /\D+/g, '') == input.data('original-value') || value.length <= 3)
//			return null;
//
//		blockUI(box);
//
//		$.get(resolveUrl('~/pedido/atualizar-quantidade/' + id + '/' + value), function(data)
//		{
//			showMessage(data.message, data.type);
//			unblockUI(box);
//
//			if(data.success)
//				input.attr('data-original-value', value);
//
//		}).error(function(){
//			showMessage('Ocorreu um erro ao atualizar a quantidade, por favor tente novamente!', 'error');
//			unblockUI(box);
//		});
//	});

//	/*
//	 * Adiciona os valores informados a expediçãp
//	 */
//	$( "#adicionar-envio-expedicao" ).click(function()
//	{
//		var btn = $(this);
//		var id = [];
//		var qtdDisponivel = [];
//		var valorRemovido = [];
//		var canSave = true;
//
//		/*
//		 * Verificação dos valores informados.
//		 */
//		$('.js-value-expedision').each(function()
//		{
//			var input = $(this);
//
//			id.push(input.data('id'));
//			qtdDisponivel.push(input.data('disponivel'));
//			valorRemovido.push(input.val());
//		});
//
//		if(canSave)
//		{
//			blockUI(btn);
//
//			var postData = {
//				id : id,
//				'quantidade-disponivel' : qtdDisponivel,
//				'quantidade-adicionada' : valorRemovido
//			};
//
//			$.post(resolveUrl('~/pedido/expedir-material'), postData, function(data)
//			{
//				unblockUI(btn);
//
//				if(data.success)
//				{
//					showMessage(data.message, data.type);
//
//					setTimeout(function(){
//						redirect('~/pedido/expedicao-disponivel');
//					}, 2000);
//				}
//				else
//				{
//					if(!!data.message)
//						showMessage(data.message, data.type);
//				}
//
//			}).error(function()
//			{
//				unblockUI(btn);
//				showMessage('Ocorreu um erro ao expedir o material. por favor tente novamente', 'error');
//			});
//		}
//	});

	/*
	 * Evento responsável por aprovar ou não o pedido feito pelo candidato.
	 */
	$('.js-change-print').click(function()
	{
		var btn = $(this);

		showConfirm('Enviar para <strong>Entrega</strong>', 'Deseja realmente enviar o arquivo para impressão?', 'Enviar', function()
		{
			blockUI(btn);

			$.get(resolveUrl('~/pedido/enviar-impressao/' + $('#id').val()), function(data)
			{
				unblockUI(btn);
				showMessage(data.message, data.type);

				if(data.success)
				{
					btn.attr('disabled', 'disabled');

					setTimeout(function(){
						redirect('~/pedido/pendente-grafica/' +  $('#id').val());
					}, 5000);
				}
			}).error(function()
			{
				unblockUI(btn);
				showMessage('Ocorreu um erro ao enviar o pedido para impressão', 'error');
			});
		}, 'btn-success');
	});

	/*
	 * Evento responsável por reprovar um arquivo que não esteja de acordo
	 * com as especificações informadas.
	 */
	$('.js-disapprove-material').click(function()
	{
		var btn = $(this);
		var materialId = btn.data('id');

		var title = 'Reprovar <strong>Material</strong>';
		var text = `
				<p>
					Informe no campo abaixo o motivo da não aprovação do material.
				</p>
				<input class='form-control' type='text' name='motivo-material'>`;

		/**
		 * Ação responsável por aprovar ou reprovar um pedido.
		 *
		 * @param jQuery motivo Seletor do modal que será usado para
		 * recuperar o motivo.
		 */
		var action = function(modal)
		{
			btn.blockButton();

			var postData =
			{
                _token  : $('meta[name="csrf-token"]').attr('content'),
				id : materialId,
				motivo : $('input[name="motivo-material"]').first().val()
			};

			$.post(resolveUrl('~/pedido/reprovar-material'), postData, function(data)
			{
                modal.modal('hide');
				btn.blockButton();
                btn.attr('disabled', 'disabled');
				Notify.show(data.message, data.type);

				if(data.success)
					btn.attr('disabled', 'disabled');

			}).fail(function(){
                modal.modal('hide');
				btn.blockButton();
				Notify.show('Ocorreu um erro ao reprovar o material', 'error');
			});
		};

		showConfirm(title, text, 'Reprovar', action, 'btn-danger');
	});

//	/*
//	 * Função responsável salvar o recibo eleitoral ao pedido.
//	 */
//	$('.js-save-receipt').click(function()
//	{
//		var nome		= $('#nome');
//		var cpf			= $('#cpf');
//		var contato		= $('#contato');
//		var btn			= $(this);
//		var canSave		= true;
//
//		if(nome.val() == '')
//		{
//			setInputError(nome ,'O campo é obrigatório');
//			canSave = false;
//		}
//
//		if(cpf.val() == '')
//		{
//			setInputError(cpf ,'O campo é obrigatório');
//			canSave = false;
//		}
//
//		if(contato.val() == '')
//		{
//			setInputError(contato ,'O campo é obrigatório');
//			canSave = false;
//		}
//
//		if(!$('.js-box-file').length)
//		{
//			setInputError($('#dropzone') ,'O campo é obrigatório');
//			canSave = false;
//		}
//
//		if(!canSave)
//			return;
//
//		blockUI(btn);
//
//		var postData = {
//			id : $('#id').val(),
//			nome : nome.val(),
//			cpf : cpf.val(),
//			contato : contato.val(),
//			'nome-atual' : makeInputArray($('input[name="nome-atual[]"]')),
//			'nome-original' : makeInputArray($('input[name="nome-original[]"]')),
//			'finalizar-pedido' : $('input[name="finalizar-pedido"]:checked').val()
//		};
//
//		$.post(resolveUrl('~/pedido/salvar-recibo'), postData, function(data)
//		{
//			unblockUI(btn);
//			showMessage(data.message, data.type);
//
//			if(btn.data('url'))
//			{
//				setTimeout(function(){
//					redirect(btn.data('url'));
//				}, 5000)
//			}
//
//		}).error(function(){
//			unblockUI(btn);
//			showMessage('Ocorreu um erro ao salvar o recibo, por favor tente novamente', 'error');
//		});
//	});

//	/*
//	 * Evento responsável remover um material especifico adicionado ao pedido,
//	 * este método será utilizado inicialmente apenas para no perfil de
//	 * Presidente.
//	 */
//	$('.js-remove-material').click(function()
//	{
//		var btn = $(this);
//
//		showConfirm('Remover <strong>Material</strong>', 'Deseja realmente remover o material deste candidato?', 'Sim, Remover', function()
//		{
// 			blockUI(btn);
//
//			$.get(resolveUrl('~/pedido/remover-material/' + btn.data('id')), function(data)
//			{
//				unblockUI(btn);
//				showMessage(data.message, data.type);
//
//				if(data.success)
//				{
//					btn.attr('disabled', 'disabled');
//					btn.closest('tr').remove();
//				}
//			}).error(function()
//			{
//				unblockUI(btn);
//				showMessage('Ocorreu um erro ao remover o material', 'error');
//			});
//		}, 'btn-success');
//	});

//	/**
//	 * Evento responsável por trocar o santinho pelo
//	 */
//	$('.js-change-saint').click(function()
//	{
//		var btn = $(this);
//
//		showConfirm('Trocar <strong>Santinho</strong>', 'Deseja realmente trocar o santinho pelo cartão de visita?', 'Sim, Trocar', function()
//		{
// 			blockUI(btn);
//
//			$.get(resolveUrl('~/pedido/trocar-santinho/' + btn.data('id')), function(data)
//			{
//				unblockUI(btn);
//				showMessage(data.message, data.type);
//
//				if(data.success)
//				{
//					btn.next().empty().append(data.materialName);
//					btn.remove();
//				}
//			}).error(function()
//			{
//				unblockUI(btn);
//				showMessage('Ocorreu um erro ao solicitar a troca de santinho', 'error');
//			});
//		}, 'btn-success');
//	});

//	/*
//	 * Remove o arquivo adicionado ao recibo.
//	 */
//	$('.js-box-file').find('a.js-remove-file').click(function()
//	{
//		var btn = $(this);
//		var box = btn.closest('.js-box-file');
//
//		var title = 'Remover <span class="semi-bold"> Arquivo</span>';
//		var message = 'Deseja mesmo remover o arquivo? <p> Após removido o mesmo não poderá ser recuperado.';
//
//		showConfirm(title, message, 'Sim, Remover', function(){
//
//			blockUI(box);
//
//			$.get(resolveUrl('~/pedido/remover-arquivo-recibo/' + btn.data('recibo-id') + '/' + btn.data('file-name')), function(data)
//			{
//				unblockUI(btn);
//				showMessage(data.message, data.type);
//
//				if(data.success)
//				{
//					box.hide("slide", { direction: "left" }, 1000, function(){
//						box.remove();
//					});
//				}
//
//			}).error(function(){
//				unblockUI(btn);
//				showMessage('Ocorreu um erro ao remover o arquivo, por favor tente novamente!', 'error');
//			});
//
//		}, 'btn-danger');
//	});

//	/*
//	 * Função responsável por alterar o nível de priodidade de um pedido.
//	 */
//	$('#nivel-prioridade').change(function(){
//
//		var box = $(this).parent();
//		var nivel = $(this).val();
//		var requestId = $('#id').val();
//
//		blockUI(box);
//
//		$.get(resolveUrl('~/pedido/alterar-prioridade/' + requestId + '/' + nivel), function(data)
//		{
//			unblockUI(box);
//			showMessage(data.message, data.type);
//		}).error(function()
//		{
//			showMessage('Ocorreu um erro ao alterar a prioridade do pedido, por favor atualize a página.', 'error');
//			unblockUI(box);
//		});
//	});

	/*
	 * Função responsável por alterar a gráfica responsável pela impressão do
     * pedido.
	 */
	$('.js-change-graphc').change(function()
    {
        var box = $(this).closest('div');
        var grafica = $(this).val();
		var demandMaterial = $(this).data('material-pedido-id');

		blockUI(box);

		$.get(resolveUrl('~/pedido/alterar-grafica/' + demandMaterial + '/' + grafica), function(data)
		{
			unblockUI(box);
			Notify.show(data.message, data.type);
		}).fail(function()
		{
			Notify.show('Ocorreu um erro ao alterar a gráfica do material', 'error');
			unblockUI(box);
		});
	});
});
