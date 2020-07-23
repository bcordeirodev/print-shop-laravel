$(document).ready(function()
{
	/*-------------------------------------------------------------------------|
	|																		   |
	| EVENTOS RELACIONADOS A INCLUSÃO DE UM NOVO PEDIDO.					   |
	|																		   |
	|-------------------------------------------------------------------------*/

	/**
	 * Transoforma o box informado via paramêtro em um objeto Dropzone.
	 *
	 * @param {jQuery} boxDropzone
	 * @returns {undefined}
	 */
	function setFilesUploader(boxDropzone)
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
							'<div id="' + file.id + '" class="col-md-12 js-box-file">'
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
						var inputs = "<input type='hidden' name='" + boxDropzone.data('name') + "[]' value='" + data.id + "'>";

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

	/**
	 * Inicializa e atualiza os inputs relacionado aos materiais.
	 */
	function inicializeClone()
	{
		for (var i = 0; i < 2; i++)
		{
			var box = $('.js-clone-materials').first();
			var clone = box.clone();
			var input = clone.find('select, input.js-select');

			input.prev().remove();
			input.val('').select2('destroy');
			input.val();

			input
				.removeClass('error')
				.val('')
				.prop('required', false)
				.tooltip('dispose');

			clone.find('.error-control')
					.removeClass('error-control tip')
					.find('.tooltip').remove();

			prettySelect(input);
			input.select2('val', 2);

			clone.find('.js-box-material').removeAttr('data-event-added');
			clone.find('.js-box-recibo').removeAttr('data-event-added');

			$('.js-clone-materials:last').after(clone);
		}

        $('.js-clone-materials:first').remove();
		updateFields();
	}

    /*
     * Inicializa o dropzone do recibo das transferencias.
     */
	if($('.js-recibo-transferencia').length)
        setFilesUploader($('.js-recibo-transferencia').first());

    setTimeout(function(){
        inicializeClone();
    }, 100);

	/**
	 * Atualiza os selects de novos pedidos.
	 */
	function updateFields()
	{
		var boxs = $('.js-clone-materials');
		var tam = boxs.length - 1;

		var plus = 	'<a title="Adicionar material" class="input-group-addon js-add-material primary" href="javascript:;">'
						+ '<i class="mdi mdi-plus text-white"></i>'
					+ '</a>';

		var minus = '<a title="Remover material" class="input-group-addon js-remove-material danger" href="javascript:;">'
						+ '<i class="mdi mdi-minus text-white"></i>'
					+ '</a>';

		boxs.each(function(p)
		{
			var box = $(this);

			/*
			 * ID's.
			 */
			var select = $(this).find('select');
			select.attr('id', 'candidato-' + p);
			select.prev().attr('id', 's2id_partido-politico-' + p);

			var input = $(this).find('input.js-number');
			input.attr('id', 'quantidade-' + p);

			var observacao = $(this).find('input.js-observation');
			observacao.attr('id', 'observacao-' + p);

			/*
			 * Botões.
			 */
			var btns = $(this).find('input[name="valor-estimado[]"]').parent();
			btns.find('.mdi').parent().remove();

			btns.closest('.controls').addClass('input-group');
			btns.append(minus);

			if((p && tam) == 0 && $('.js-clone-materials').length == 1)
				btns.find('.mdi-minus').parent().remove();

			if(p == tam && ((tam + 2) <= 99))
			{
				var btnMinus = btns.find('.mdi-minus');
				btnMinus.length ? btnMinus.parent().before(plus) : btns.append(plus);
			}

			var dropzoneMaterial = box.find('.js-box-material');
			dropzoneMaterial.find('.dz-upload-file').attr('id', 'material-' + p);

			if(!dropzoneMaterial.attr('data-event-added'))
				setFilesUploader(dropzoneMaterial);

			var dropzoneRecibo = box.find('.js-box-recibo');
			dropzoneRecibo.find('.dz-upload-file').attr('id', 'recibo-' + p);

			if(!dropzoneRecibo.attr('data-event-added'))
				setFilesUploader(dropzoneRecibo);
		});
	}

	/**
	 * Evento responsável por calcular o valor do material de acordo com a
     * quantidade informada.
	 */
	$('body').delegate('input[name="quantidade[]"]', 'keyup', function()
	{
        var box             = $(this).closest('.js-clone-materials');
        var material        = box.find('select[name="material[]"]');
        var quantidade      = box.find('input[name="quantidade[]"]');
        var value           = $("#valor-material-" + material.val());
        var estimatedValue  = box.find('input[name="valor-estimado[]"]');

        if($(this).val() != '')
            estimatedValue.val(parseInt(quantidade.val()) * parseFloat(value.val()));
    });

	/**
	 * Adiciona um novo select para que o usuário possa comparar.
	 */
	$('body').delegate('.js-add-material', 'click', function()
	{
		var box = $('.js-clone-materials').first();
		var clone = box.clone().hide();
		var input = clone.find('select, input.js-select');

		input.prev().remove();
		input.val('').select2('destroy');

		$('[name="partido-politico[]"]').each(function(){
			input.find('option[value="' + $(this).val() + '"]').remove();
		});

		input
			.removeClass('error')
			.val('')
			.prop('required', false)
			.tooltip('dispose');

		clone.find('.error-control')
				.removeClass('error-control tip')
				.find('.tooltip').remove();


		clone.find('input').val('');

		prettySelect(input);
		$('.js-clone-materials:last').after(clone);

		var dropzoneMaterial = clone.find('.js-box-material');
		dropzoneMaterial.removeAttr('data-event-added');
		dropzoneMaterial.find('.dz-upload-file').show();
		dropzoneMaterial.find('.upload-queue').empty();

		var dropzoneRecibo = clone.find('.js-box-recibo');
		dropzoneRecibo.removeAttr('data-event-added');
		dropzoneRecibo.find('.dz-upload-file').show();
		dropzoneRecibo.find('.upload-queue').empty();

		updateFields();
		clone.fadeIn('slow');
	});

	/**
	 * Remove o select de partido selecionado.
	 */
	$('body').delegate('.js-remove-material', 'click', function()
	{
		var box = $(this).closest('.js-clone-materials');

		box.fadeOut('slide', function(){
			box.remove();
			updateFields();
		});
	});

	/**
	 * Verifica se o pedido do usuário está preenchido corretamente.
	 *
	 * @returns {Boolean}
	 */
	function isValidDemand()
	{
		var materials   = $('.js-clone-materials');
		var canSend     = true;

		materials.each(function(p)
		{
			var box             = $(this);
			var material        = box.find('select[name="material[]"]');
			var quantidade      = box.find('input[name="quantidade[]"]');
			var arquivoMaterial = box.find('input[name="arquivo-material[]"]').length;
			var arquivoRecibo   = box.find('input[name="arquivo-recibo[]"]').length;

			if(material.val() == '')
			{
				setInputError(material, 'Por favor informe o material desejado.');
				canSend = false;
			}

			if(quantidade.val() == '')
			{
				setInputError(quantidade, 'Por favor informe a quantidade de material desejada.');
				canSend = false;
			}

			if(!arquivoMaterial)
			{
				setInputError(box.find('.js-box-material'), 'Adicione a arte deste material');
				canSend = false;
			}

			if(!arquivoRecibo)
			{
				setInputError(box.find('.js-box-recibo'), 'Adicione o recibo deste material');
				canSend = false;
			}
		});

		return canSend;
	}

	/*
	 * Adiciona um novo pedido, caso as informações estejam preenchidas
	 * corretamente.
	 */
	$('#adicionar-pedido').click(function()
	{
		var btn = $(this);

		if(!isValidDemand())
			return false;

		btn.blockButton();

		var postData =
		{
            _token               : $('meta[name="csrf-token"]').attr('content'),
			material             : makeInputArray($('select[name="material[]"]')),
			quantidade           : makeInputArray($('input[name="quantidade[]"]')),
			'arquivo-material'   : makeInputArray($('input[name="arquivo-material[]"]')),
			'arquivo-recibo'     : makeInputArray($('input[name="arquivo-recibo[]"]')),
			observacao           : makeInputArray($('input[name="observacao[]"]'))
		};

		$.post(resolveUrl('~/pedido/salvar'), postData, function(data)
		{
			btn.blockButton();
            btn.attr('disabled', 'disabled');

            if(!!data.message)
                Notify.show(data.message, data.type);

            setTimeout(function(){
                window.location.href = resolveUrl('~/pedido/novo');
            }, 2500);

		}).fail(function(data)
		{
            Notify.show(data.responseJSON.message, data.responseJSON.type);
			btn.blockButton();
		});
	});

    function isValidTransfer()
    {
        var saldo       = $('#cota-transferencia');
        var value       = $('#valor');
        var canSend     = true;

        if(value.val() == '')
        {
            Notify.show('Informe o valor da transferência antes de fazer a solicitação', 'info');
            setInputError(value, 'É necessário informar o valor da tranferência.');

            canSend = false;
        }
        else
        {
            canSend = parseFloat(saldo.val()) > parseFloat(value.val());

            if(!canSend)
            {
                setInputError(value, 'O valor informado está acima do saldo disponível');
                Notify.show('O valor informado está acima do saldo disponível', 'error');
            }
        }

       return canSend;
    }

	/*
	 * Adiciona um novo pedido, caso as informações estejam preenchidas
	 * corretamente.
	 */
	$('#solicitar-transferencia').click(function()
	{
		var btn             = $(this);
        var canContinue     = true;
        var value           = $('#valor');
        var observacao      = $('#observacao-transferencia');
        var boxRecibo       = $('.js-recibo-transferencia');

        if(value.val() == '')
        {
            setInputError(value, 'Por favor informe o valor da transferencia.');
            canContinue = false;
        }

        if(!boxRecibo.find('input[name="recibo-transferencia[]"]').length)
        {
            setInputError(boxRecibo.find('div'), 'Por favor adicione o recibo para solicitar a transferencia.');
            canContinue = false;
        }

        if(!canContinue)
            return false;

		btn.blockButton();

		var postData =
		{
            _token      : $('meta[name="csrf-token"]').attr('content'),
			valor       : value.val(),
			observacao  : observacao.val(),
            recibo      : boxRecibo.find('input[name="recibo-transferencia[]"]').val()
		};

		$.post(resolveUrl('~/pedido/solicitar-transferencia'), postData, function(data)
		{
			btn.blockButton();
            btn.attr('disabled', 'disabled');

            if(!!data.message)
                Notify.show(data.message, data.type);

            setTimeout(function(){
                window.location.href = resolveUrl('~/transferencia');
            }, 3000);

		}).fail(function(data)
		{
            if(!!data.responseJSON.message)
                Notify.show(data.responseJSON.message, data.responseJSON.type);
            else
                Notify.show('Ocorreu um erro ao solicitar a transferência', 'error');

			btn.blockButton();
		});
	});
});
