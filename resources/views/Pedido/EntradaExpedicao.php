<div class="page-title row">
	<div class="col-md-8  no-padding">
		<i class="mdi mdi-buffer"></i>
		<h3>Entrada de <span class="semi-bold">Expedição</span></h3>
	</div>
	<div class="col-md-4  no-padding">
		<a href="~/pedido/expedicao-disponivel" object-type="HtmlLink" class="btn btn-white pull-right">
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
			<div class="grid-body p-t-0 p-b-0 no-border">
				<div class="row">
					<div class="col-md-4">
						<h5 class="m-t-10"><strong>Informações</strong></h5>
						<div class="line-height-28">
							Estadual: <strong class="stadual-name"></strong><br>
							Email: <strong class="email"></strong><br>
							Contato: <strong class="contact"></strong><br>
							Data de Solicitação: <strong class="date-request"></strong><br>
							<span class="hide display-block">Federal Dobrado: <strong class="candidate-cranked">Não possui dobra</strong></span>
							<span class="font-15">Status: <strong id="js-status" class="text-info"></strong></span>
						</div>
					</div>
					<div class="col-md-8">
						<h5 class="m-t-10"><strong>Materiais</strong></h5>
						<table class="table table-collapse">
							<thead>
								<td></td>
								<td>Solicitado</td>
								<td>Expedido</td>
								<td>Retirado pelo candidato</td>
								<td>Quantidade pendente</td>
								<td></td>
							</thead>
							  <tbody></tbody>
						</table>
					</div>
				</div>

				<div class="row" id="artes">
				</div>
				<div class="row">
					<div class="col-md-12 text-right">
						<div class="form-actions">
							<a href="pedido/disponiveis-entrada" class="btn btn-white btn-cons" object-type="HtmlLink">Cancelar</buttom>
							<a class="btn btn-success btn-cons" id="adicionar-envio-expedicao" type="button">Adicionar a expedição</buttom>
							<input type="hidden" id="id" name="id">
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>