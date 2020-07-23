<div class="page-title row">
	<div class="col-md-8 no-padding">
		<i class="mdi mdi-buffer"></i>
		<h3>Acompanhar <span class="semi-bold">Pedido</span></h3>
	</div>
	<div class="col-md-4 no-padding">
		<a href="~/pedido/pendentes-produtora" object-type="HtmlLink" class="btn btn-white pull-right">
			<i class="mdi mdi-arrow-left m-r-5"></i>Voltar
		</a>
	</div>
</div>
<div class="row">
	<div class="col-md-12">
		<div class="grid simple">
			<div class="grid-title no-border">
				<h4 class="role"><strong class="candidate-name"></strong></h4>
			</div>
			<div class="grid-body p-t-0 no-border">
				<div class="row">
					<div class="col-md-4">
						<div class="row">
							<div class="col-md-12">
								<h5 class="m-t-10"><strong>Informações</strong></h5>
								<div class="line-height-28">
									<h5>Protocolo: <strong class="protocol"></strong></h5>
									Estadual: <strong class="stadual-name"></strong><br>
									Email: <strong class="email"></strong><br>
									Contato: <strong class="contact"></strong><br>
									Data de Solicitação: <strong class="date-request"></strong><br>
									<span class="hide display-block">Federal Dobrado: <strong class="candidate-cranked">Não possui dobra</strong></span>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-8">
						<h5 class="m-t-10"><strong>Materiais</strong></h5>
						<table class="table table-collapse">
							  <tbody></tbody>
						</table>
					</div>
				</div>
				<div class="row" id="artes"></div>
			</div>
		</div>
	</div>
</div>
<div class="row">
	<div class="col-md-12">
		<div class="grid simple m-b-0">
			<div class="grid-title no-border">
				<h4><strong>Andamentos</strong></h4>
			</div>
			<div class="grid-body p-t-0 no-border">
				<ul class="list-group"></ul>
			</div>
		</div>
	</div>
</div>
<div class="row">
	<div class="col-md-12 text-right">
		<div class="form-actions">
			<a class="btn btn-danger btn-cons js-approve" data-method='aprovacao-produtora' data-approve="0" type="button">Reprovar</buttom>
			<a class="btn btn-success btn-cons js-approve" data-method='aprovacao-produtora' data-approve="1" type="button">Aprovar</buttom>
		</div>
	</div>
</div>

<div class="modal m-t-40 js-modal-file" tabindex="-1" role="dialog">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<div class="row">
					<div class="col-md-8">
						<h4 class="modal-title">Substituir <strong>Arquivo</strong></h4>
					</div>
					<div class="col-md-4">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
				</div>
			</div>
			<div class="modal-body padding-0">
				<div class="box-dropzone">
					<div id="dropzone" class="dz-upload-file dropzone-custom no-margin m-b-20 height-47" data-url="~/pedido/upload-file" data-autostart="false">
						<div class="dz-default dz-message">
							<div class="text-center p-t-20">
								<i class="mdi mdi-upload font-24"></i>Adicionar arte do material.
							</div>
						</div>
						<div class="fallback">
							<input type="file" name="file" id="file">
						</div>
					</div>
					<div class="upload-queue"></div>
				</div>
			</div>
			<div class="modal-footer m-t-0">
				<input type="hidden" id="id" name="id">
				<button type="button" class="btn btn-white" data-dismiss="modal">Fechar</button>
				<button type="button" class="btn btn-success js-save-material">Salvar</button>
			</div>
		</div>
	</div>
</div>