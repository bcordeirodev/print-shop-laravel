<div class="page-title row">
	<div class="col-md-6 no-padding">
		<i class="mdi mdi-buffer"></i>
		<h3>Pedidos <span class="semi-bold">Pendentes</span></h3>
	</div>
	<div class="col-md-6 no-padding">
		<a href="~/pedido/ver-todos" object-type="HtmlLink" class="btn btn-white pull-right">
			<i class="mdi mdi-eye m-r-5"></i>Ver todos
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
				<table class="table table-hover js-dynamic-table" data-source="~/pedido/listar-pendentes-produtora" data-sort="false">
					<thead>
						<tr>
							<th>Candidato</th>
							<th class="th-200">Título</th>
							<th class="th-80">UF</th>
							<th class="th-80">Descrição dos Materiais</th>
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