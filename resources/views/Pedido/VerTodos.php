<div class="page-title row">
	<div class="col-md-8 no-padding">
		<i class="mdi mdi-buffer"></i>
		<h3>Todos os <span class="semi-bold">Pedidos</span></h3>
	</div>
	<div class="col-md-4 no-padding">
		<a id="back-link" object-type="HtmlLink" class="btn btn-white pull-right">
			<i class="mdi mdi-arrow-left m-r-5"></i>Voltar
		</a>
	</div>
</div>
<div class="row-fluid">
	<div class="span12">
		<div object-type="FilterContainerComponent"></div>
	</div>
</div>
<div class="row-fluid">
	<div class="span12">
		<div class="grid simple">
            <div class="grid-title no-border"></div>
            <div class="grid-body no-border">
				<table class="table table-hover js-dynamic-table" data-source="~/pedido/listar-todos" data-sort="false">
					<thead>
						<tr>
							<th>Protocolo</th>
							<th>Candidato</th>
							<th class="th-200">Descrição dos Materiais</th>
							<th class="th-80">UF</th>
							<th class="th-80">Status</th>
							<th class="th-80">Data de Solicitação</th>
							<th class="th-60">
								<div object-type="ButtonGroupComponent" class="pull-right">
									<a href="~/usuario/remover" data-confirm="true" data-behavior="remove" object-type="HtmlLink"><i class="fa fa-trash-o m-r-5"></i> Remover</a>
								</div>
							</th>
						</tr>
					</thead>
					<tbody></tbody>
				</table>
            </div>
		</div>
	</div>
</div>