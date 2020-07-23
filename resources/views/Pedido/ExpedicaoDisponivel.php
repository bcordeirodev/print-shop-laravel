<div class="page-title row">
	<div class="col-md-8  no-padding">
		<i class="mdi mdi-buffer"></i>
		<h3>Entrada de <span class="semi-bold">Materiais</span></h3>
	</div>
	<div class="col-md-4 no-padding">
		<a href="~/pedido/pendentes-rh" object-type="HtmlLink" class="btn btn-white pull-right">
			Saída de material
		</a>
		<a href="~/relatorio/materiais" object-type="HtmlLink" class="btn btn-primary pull-right m-r-10">
			<i class="mdi mdi-chart-bar m-r-5 text-white"></i>Relatório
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
				<table class="table table-hover js-dynamic-table" data-source="~/pedido/listar-expedicoes-disponiveis" data-sort="false">
					<thead>
						<tr>
							<th>Candidato</th>
							<th class="th-200">Título</th>
							<th class="th-80">UF</th>
							<th>Candidatos</th>
							<th>Materiais</th>
							<th class="th-80">Data de Solicitação</th>
							<th class="th-60"></th>
						</tr>
					</thead>
					<tbody></tbody>
				</table>
            </div>
		</div>
	</div>
</div>