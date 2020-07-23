<div class="page-title row">
	<div class="col-md-6 no-padding">
		<i class="mdi mdi-buffer"></i>
		<h3>Pedidos <span class="semi-bold">Pendentes</span></h3>
	</div>
	<div class="col-md-6 no-padding">
		<div class="btn-group pull-right" data-toggle="buttons-radio">
			<a href="~/pedido/ver-todos" class="btn btn-primary"object-type="HtmlLink">Ver todos</a>
			<div class="dropdown pull-right">
				<a class="dropdown-toggle btn btn-primary p-r-5 p-l-5" data-toggle="dropdown" href="#">
					<i class="mdi mdi-menu-down m-l-5 text-white"></i>
				</a>
				<ul class="dropdown-menu" role="menu" aria-labelledby="dLabel">
					<li>
						<a href="~/dashboard/analitico" object-type="HtmlLink">
							<i class="mdi mdi-chart-bar m-r-5"></i>Relatório analítico
						</a>
					</li>
					<li>
						<a href="~/relatorio/materiais" object-type="HtmlLink">
							<i class="mdi mdi-format-list-bulleted m-r-5"></i>Relatório de materiais
						</a>
					</li>
					<li>
						<a href="~/usuario/novo" object-type="HtmlLink">
							<i class="mdi mdi-account m-r-5"></i>Novo usuário
						</a>
					</li>
				</ul>
			</div>
		</div>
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
				<table class="table table-hover js-dynamic-table" data-source="~/pedido/listar-pendentes-presidente" data-sort="false">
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