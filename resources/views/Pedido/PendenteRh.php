<div class="page-title row">
	<div class="col-md-8 no-padding">
		<i class="mdi mdi-buffer"></i>
		<h3>Retirada de <span class="semi-bold">Pedido</span></h3>
	</div>
	<div class="col-md-4 no-padding">
		<a href="~/pedido/pendentes-rh" object-type="HtmlLink" class="btn btn-white pull-right">
			<i class="mdi mdi-arrow-left m-r-5"></i>Voltar
		</a>
	</div>
</div>
<div class="row">
	<div class="col-md-12">
		<div class="grid simple">
			<div class="grid-title no-border">
				<div class="row">
					<div class="col-md-7">
						<h4 class="role"><strong class="candidate-name"></strong></h4>
					</div>
					<div class="col-md-5">
						<h4 class="pull-right">PROTOCOLO: <strong class="protocol"></strong></h4>
					</div>
				</div>
			</div>
			<div class="grid-body p-t-0 no-border">
				<div class="row">
					<div class="col-md-12">
						<h5 class="m-t-10"><strong>Andamentos</strong></h5>
						<ul class="list-group m-t-10"></ul>
					</div>
				</div>
				<div class="row">
					<div class="col-md-4">
						<h5 class="m-t-10"><strong>Informações</strong></h5>
						<div class="line-height-28">
							Estadual: <strong class="stadual-name"></strong><br>
							<span class="hide display-block">Federal Dobrado: <strong class="candidate-cranked">Não possui dobra</strong></span>
							Data de Solicitação: <strong class="date-request"></strong><br>
						</div>
					</div>
					<div class="col-md-8">
						<h5 class="m-t-10"><strong>Materiais</strong></h5>
						<table class="table table-collapse">
							  <thead>
								<tr>
									<th></th>
									<th>Solicitado</th>
									<th>Expedido</th>
									<th></th>
								</tr>
							  </thead>
							  <tbody></tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="grid simple">
	<div class="grid-title no-border">
		<h4 class="m-t-10">Adicionar <strong>Recibo</strong></h4>
	</div>
	<div class="grid-body p-t-0 no-border">
		<div class="row">
			<div class="form-group col-md-4">
				<label class="form-label" for="nome">Nome</label>
				<i object-type="RequiredFieldIndicatorComponent"></i>
				<div class="controls">
					<input type="text" name="nome" id="nome" class="form-control" required>
				</div>
			</div>
			<div class="form-group col-md-4">
				<label class="form-label" for="nome">CPF</label>
				<i object-type="RequiredFieldIndicatorComponent"></i>
				<div class="controls">
					<input type="text" name="cpf" id="cpf" class="form-control" required>
				</div>
			</div>
			<div class="form-group col-md-4">
				<label class="form-label" for="nome">Telefone de contato</label>
				<i object-type="RequiredFieldIndicatorComponent"></i>
				<div class="controls">
					<input type="tel" name="contato" id="contato" class="form-control" required>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<div id="dropzone-rh" class="dz-upload-file dropzone-custom no-margin m-b-20 height-80" data-url="~/pedido/upload-file" data-autostart="false">
					<div class="dz-default dz-message">
						<div class="text-center p-t-20">
							<i class="mdi mdi-upload font-24 m-r-10"></i>Adicionar recibo do material.
						</div>
					</div>
					<div class="fallback">
						<input type="file" name="file" id="file">
					</div>
				</div>
				<div id="upload-queue"></div>
			</div>
		</div>
		<div class="row m-t-20">
			<div class="col-md-12">
				<div class="checkbox check-success pull-right">
					<input name="finalizar-pedido" id="finalizar-pedido" type="checkbox" value="1" data-checkbox="true">
					<label class="form-label" for="finalizar-pedido">Finalizar pedido</label>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12 text-right">
				<div class="form-actions">
					<input type="hidden" id="id" name="id">
					<a href="~/pedido/pendentes-rh" object-type="HtmlLink" class="btn btn-white btn-cons m-r-5">Cancelar</a>
					<a class="btn btn-success btn-cons js-save-receipt" data-url="~/pedido/pendentes-rh" type="button">Salvar recibo</buttom>
				</div>
			</div>
		</div>
	</div>
</div>