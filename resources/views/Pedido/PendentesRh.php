<div class="page-title row">
	<div class="col-md-8  no-padding">
		<i class="mdi mdi-buffer"></i>
		<h3>Saida de <span class="semi-bold">Materiais</span></h3>
	</div>
	<div class="col-md-4 no-padding">
		<a href="~/pedido/expedicao-disponivel" object-type="HtmlLink" class="btn btn-white pull-right btn-cons">
			Entrada de material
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
				<table class="table table-hover js-dynamic-table" data-source="~/pedido/listar-pendentes-rh" data-sort="false">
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