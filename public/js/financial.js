$(document).ready(function()
{
	/**
	 * Transoforma o box informado via paramêtro em um objeto Dropzone.
	 *
	 * @param {jQuery} boxDropzone
	 * @returns {undefined}
	 */
	function setFilesRecibo(boxDropzone)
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

						var cidade = $('#' + file.id).find('input[name="cidade"]');
						prettySelect('#' + file.id + ' select');
						prettySelect(cidade);
					});

					this.on('error', function(file, data, xhr){
						var e = $('#' + file.id);
						e.remove();
						showMessage(data.message, data.type);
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

    /*
     * Inicializa o dropzone do recibo das transferencias.
     */
	if($('.js-recibo-assinado').length)
        setFilesRecibo($('.js-recibo-assinado:first'));

	/*
	 * Evento responsável por aprovar ou não a solicitação de transferêmcoa feita
     * pelo candidato.
	 */
	$('.js-approve-transfer').click(function()
	{
		var btn         = $(this);
		var approve     = btn.data('approve');
        var motiveArea  = 'motivo-' + Math.random();
        var boxRecibo   = $('.js-recibo-assinado');

        /*
         * Caso a transferencia seja aprovada, a verificação do rebido preenchido
         * é feita previamente.
         */
        if(approve == '1' && !boxRecibo.find('input').length)
        {
            Notify.show('Antes de aprovar o pedido é necessário adicionar o recibo assinado', 'info');
            setInputError(boxRecibo, 'Adicione o recibo antes de aprovar o pedido');
            return false;
        }

		var title = approve ? 'Aprovar <strong>Transfêrencia</strong>' : 'Motivo <strong>Reprovação</strong>';
		var text = `
            <p>
                Caso tenha alguma observação sóbre a transferência,
                é necessário informa-la.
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
                _token              : $('meta[name="csrf-token"]').attr('content'),
				id                  : $('#id').val(),
				aprovado            : approve,
				motivo              : $('input[name="' + motiveArea + '"]').first().val(),
                'recibo-assinado'   : $('input[name="recibo-assinado[]"]').first().val()
			};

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
});
