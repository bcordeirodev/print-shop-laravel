<div class="page-title row">
	<div class="col-md-8  no-padding">
		<i class="mdi mdi-buffer"></i>
		<h3>Acompanhar <span class="semi-bold">Pedido</span></h3>
	</div>
	<div class="col-md-4  no-padding">
		<a href="~/pedido/pendentes-presidente" object-type="HtmlLink" class="btn btn-white pull-right">
			<i class="mdi mdi-arrow-left m-r-5"></i>Voltar
		</a>
	</div>
</div>
<div class="row">
	<div class="col-md-12">
		<div class="grid simple">
			<div class="grid-title no-border">
				<div class="row">
					<div class="col-md-6">
						<h4 class="role"><strong class="candidate-name"></strong></h4>
					</div>
					<div class="col-md-2 col-md-offset-4">
						<select name="nivel-prioridade" id="nivel-prioridade" class="col-md-12 no-padding" data-search="true" object-type="HtmlSelect">
							<option value="1">Nível 1</option>
							<option value="2">Nível 2</option>
							<option value="3">Nível 3</option>
							<option value="4">Nível 4</option>
							<option value="5">Nível 5</option>
						</select>
					</div>
				</div>
			</div>
			<div class="grid-body p-t-0 p-b-0 no-border">
				<div class="row">
					<div class="col-md-12">
						<div id="observacao" class="alert alert-info m-b-5 m-t-5" role="alert">
						  <strong>Atenção!</strong>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-6">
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
								<h5 class="m-t-15"><strong>Andamentos</strong></h5>
								<table class="table table-condensed andamentos">
									<thead>
										<tr>
											<th>Descrição</th>
											<th>Usuário</th>
											<th>Data</th>
										</tr>
									</thead>
									<tbody></tbody>
								</table>
								<!--<ul class="list-group m-t-10"></ul>-->
							</div>
						</div>
					</div>
					<div class="col-md-6">
						<div>
							<h5 class="m-t-10">Materiais <strong>Aprovados</strong></h5>
							<table class="table table-collapse materials">
								<thead>
									<tr>
										<th></th>
										<th></th>
										<th></th>
										<th class="th-60"></th>
									</tr>
								</thead>
								<tbody></tbody>
							</table>
						</div>
						<div id="not-approved" class="hide">
							<h5 class="m-t-10">Materiais <strong>não aprovados</strong></h5>
							<table class="table table-collapse">
								<thead>
									<tr>
										<th></th>
										<th></th>
										<th></th>
									</tr>
								</thead>
								<tbody></tbody>
							</table>
						</div>
					</div>
				</div>

				<div class="row" id="artes">
				</div>
				<div class="row">
					<div class="col-md-12 text-right">
						<div class="form-actions">
							<a id="trocar-santinho" href=javascript:;" class="btn btn-white btn-cons m-r-5 pull-left hide" type="button">Trocar santinho por cartão de visita</a>
							<a class="btn btn-danger btn-cons js-approve" id="adicionar-pedido" data-approve="0" data-method='aprovacao-presidente' type="button">Reprovar</buttom>
							<a class="btn btn-success btn-cons js-approve" id="adicionar-pedido" data-approve="1" data-method='aprovacao-presidente' type="button">Aprovar</buttom>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="row m-t-20">
	<div class="col-md-12">
		<div class="grid simple">
			<div class="grid-title no-border">
				<h4>Histório de <strong>Pedidos</strong></h4>
			</div>
			<div class="grid-body no-border">
				<div class="row" id="history-candidate">
				</div>
			</div>
		</div>
	</div>
</div>
<div class="modal m-t-40" tabindex="-1" role="dialog">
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