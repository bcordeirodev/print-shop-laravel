@extends('layouts.default')
@section('title', 'Pedido')

@push('js')
    <script src="{{ asset('plugins/dropzone/dropzone.min.js') }}" type="text/javascript"></script>
@endpush

@section('content')

<div class="page-title">
    <div class="row">
        <div class="col-md-6">
            <i class="mdi mdi-chart-bar"></i>
            <h3>PROS - <span class="semi-bold">Gráfica</span></h3>
        </div>
        <div class="col-md-6">
            <div class="pull-right">
                <a href="{{ route('usuario.novo') }}" id="js-new-user" class="btn btn-primary" object-type="HtmlLink">Adicionar candidato</a>
            </div>
        </div>
    </div>
</div>
<div class="row">
	<div class="col-md-12">
		<ul class="nav nav-tabs" id="myTab" role="tablist">
			<li class="nav-item text-center font-14 active" style="width: 33%">
				<a class="nav-link active" data-toggle="tab" href="#container-request" role="tab" aria-controls="home" aria-selected="true">
					<i class="mdi mdi-shape-rectangle-plus m-r-5 font-18"></i>Envio de <strong>Pedidos</strong>
				</a>
			</li>
			<li class="nav-item text-center font-14" style="width: 33%">
				<a class="nav-link" data-toggle="tab" href="#container-transfer" role="tab" aria-selected="false">
					<i class="mdi mdi-magnify m-r-5 font-18"></i>Solicitação de <strong>Transferência</strong>
				</a>
			</li>
			<li class="nav-item text-center font-14" style="width: 33%">
				<a class="nav-link" id="profile-tab" data-toggle="tab" href="#container-requested" role="tab" aria-controls="profile" aria-selected="false">
					<i class="mdi mdi-magnify m-r-5 font-18"></i>Pedidos <strong>Efetuados</strong>
				</a>
			</li>
		</ul>

		<div class="tab-content">
			<!--Inclusão de novos pedidos-->
			<div class="tab-pane active"  style="padding: 0px" id="container-request" role="tabpanel" aria-labelledby="home-tab">
				<div class="grid simple m-b-0 m-t-0 p-b-0">
					<div class="grid grid-body no-border m-b-0">
						<div class="hide" style="padding: 2px 5px 5px 5px; background-color: #ececec; border: 1px solid #dbdbdb;">
							<h5>Cota do <strong>Candidato</strong></h5>
							<div class="row js-current-cota"></div>
						</div>
						<div class="row m-b-20">
							<div class="col-md-6">
								<div class="m-t-15">
                                    <h4 class="text-danger">IMPRESCINDÍVEL</h4>
                                    <h5>Seguir as orientações para aprovação das artes gráficas:</h5>
                                    <div class="font-12">
                                        01 - As solicitações para produção do material gráfico só serão aceitas através do sistema.
                                        acesse: http://homologa.plugdigital.com.br/pros/pros-grafica/trunk <br>
                                        02 - Inserir o CNPJ do partido/gráfica (12.952.205/0001-56).<br>
                                        03 - Conferir CNPJ do candidato. http://www.receita.fazenda.gov.br/PessoaJuridica/CNPJ/cnpjreva/Cnpjreva_Solicitacao.asp<br>
                                        04 - Conferir número do candidato. http://divulgacandcontas.tse.jus.br/divulga/#/ <br>
                                        05 - Conferir nome oficial de campanha do candidato. http://divulgacandcontas.tse.jus.br/divulga/#/ <br>
                                        06 - Conferir coligação. http://divulgacandcontas.tse.jus.br/divulga/#/ <br>
                                        07 - Conferir quantidade (tiragem). <br>
                                        08 - Conferir tamanho (seguir os padrões) <br>
                                        09 - Conferir cargo (Federal ou Estadual/Distrital) http://divulgacandcontas.tse.jus.br/divulga/#/ <br>
                                        10 - Inserir a Unidade da Federação (Estado) na arte de todo material <br>
                                        11 - Conferir Slogan. <br>
                                        12 -  Conferir se a arte e a fonte estão convertidos em curvas. <br>
                                        13 - O PDF deve ser no formato X1-A <br>
                                        14 - Conferir o nome do responsável pelo recibo eleitoral <br>
                                        15 - Padrão das artes e formato: <br>
                                        &nbsp;&nbsp; - 30x10 cm adesivo <br>
                                        &nbsp;&nbsp; - 5,8x5,8 cm boton <br>
                                        &nbsp;&nbsp; - 6x9 cm santinho <br>
                                        &nbsp;&nbsp; - 40x80 cm Seethru <br>
                                        16 - <strong class="text-uppercase">SANTINHO Frente e verso pdf em páginas separadas</strong> <br>
                                        17 - Seguir as dimensões exatas da arte. O sistema e a conferência só aprova o tamanho exato <br>
                                        18 - Inserir somente o CNPJ do Partido e do candidato que é responsável pelo recibo eleitoral <br>
                                        19 - Retirada dos produtos somente mediante apresentação do Recibo Eleitoral do responsável <br>
                                        20 - Todo material deverá ser retirado no Parque Gráfico de Planaltina GO <br>
                                        Dúvidas entrar em contato na Central de Atendimento do PROS. <br>
                                    </div>
								</div>
							</div>
                            <div class="col-md-6 text-center" style="padding-top: 250px;">
                                <h4>Cota disponível para materiais gráficos</h4>
                                <h3>R$ <strong>{{ number_format(auth()->user()->cota_disponivel_grafica, 2, ',', ' ') }}</strong></h3>
                            </div>
						</div>
                        <div class="row m-b-15">
                            <div class="col-md-6">
                                <h4>Adicionar <strong>Materiais</strong></h4>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('usuario.novo') }}" id="js-new-user" class="btn btn-primary pull-right" object-type="HtmlLink">Adicionar candidato</a>
                            </div>
                        </div>

						<div class="row">
                            <div class="js-clone-materials col-md-12 m-b-20">
                                <div style="padding: 10px; border: 2px solid #88888830; box-shadow: 2px 2px 3px #d7b4b430;">
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <label class="form-label">Material</label>
                                            <div class="help">Tipo de material que será solicitado</div>
                                            <div class="controls">
                                                <select id="material-0" name="material[]" class="col-md-12 no-padding" data-search="true">
                                                    @foreach($materiais as $material)
                                                        <option value="{{ $material->id }}">{{ $material->nome }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="form-label" for="quantidade-0">Quantidade</label>
                                            <div class="help">Quantidade de material será impressa.</div>
                                            <div class="controls">
                                                <input type="number" name="quantidade[]" id="quantidade-0" class="form-control js-number" maxlength="9">
                                            </div>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="form-label" for="valor-estimado-0">Valor estimado</label>
                                            <div class="help">Valor calculado</div>
                                            <div class="controls input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon1">R$</span>
                                                </div>
                                                <input type="text" name="valor-estimado[]" id="valor-estimado-0" class="form-control" disabled value="0,00">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row m-b-10">
                                        <div class="col-md-6">
                                            <div class="box-dropzone js-box-material" data-name="arquivo-material">
                                                <h6>Adicionar <strong>arte</strong><h6>
                                                <div id="material-0" class="dz-upload-file dropzone-custom no-margin m-b-20 height-47" data-url="~/pedido/upload" data-autostart="false" style="height: 40px;">
                                                    <div class="dz-default dz-message">
                                                        <span><i class="mdi mdi-upload font-24"></i>Adicionar arte <strong>(Somente em PDFX1a).</strong></span>
                                                    </div>
                                                    <div class="fallback"></div>
                                                </div>
                                                <div class="row upload-queue"></div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="box-dropzone js-box-recibo" data-name="arquivo-recibo">
                                                <h6>Adicionar <strong>recibo</strong><h6>
                                                <div id="recibo-0" class="dz-upload-file dropzone-custom no-margin m-b-20 height-47" data-url="~/pedido/upload" data-autostart="false" style="height: 40px;">
                                                    <div class="dz-default dz-message">
                                                        <span><i class="mdi mdi-upload font-24"></i>Adicionar <strong>recibo do material</strong></span>
                                                    </div>
                                                    <div class="fallback"></div>
                                                </div>
                                                <div class="row upload-queue"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="form-group col-md-12">
                                            <label class="form-label" for="observacao-0">Observação</label>
                                            <div class="help">Informação adicional sobre o material, como nome da dobrabinha ou alguma observação adicional</div>
                                            <div class="controls">
                                                <input id="observacao-0" name="observacao[]" type="text" class="form-control js-observation">
                                            </div>
                                        </div>
                                    </div>
                                </div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12 text-right">
								<div class="form-actions">
                                    <button class="btn btn-success btn-cons" id="adicionar-pedido" type="button"><i class="mdi mdi-send m-r-5"></i>Enviar Pedido</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!--Pesquisa dos pedidos efetuados-->
			<div class="tab-pane"  style="padding: 0px" id="container-requested" role="tabpanel" aria-labelledby="home-tab">
				<div class="grid simple m-b-0 m-t-0 p-b-0">
					<div class="grid grid-title no-border">
						<h4>Pedidos <strong>Efetuados</strong></h4>
					</div>
					<div class="grid grid-body no-border m-b-0">
						<div class="row">
							<div class="col-md-12">
								<div class="grid">
									<div class="grid-title no-border">
										<h4 class="text-white role"><strong class="candidate-name"></strong></h4>
									</div>
									<div class="grid-body no-border">
										<div class="row">
                                            @if(isset($histories))
                                                @foreach($histories as $history)
                                                    <div class="col-md-6 text-center m-b-30">
                                                        <div style="border: 1px solid #ccc; background: #f4f4f4;">
                                                            <h5 class="m-t-20">Status: <strong> {{ $history['situacao'] }} </strong></h5>
                                                            <h5>Estadual: <strong> {{ $history['uf'] }}</strong></h5>
                                                            <h5>Data de Solicitação: <strong>{{ $history['data-solicitacao'] }}</strong></h5>
                                                            <h5>Ultimo andamento: <strong>{{ $history['ultimo-andamento'] }}</strong></h5>
                                                            <h5>URL de acompanhamento: <strong>{{ $history['url'] }}</strong></h5>
                                                            <div class="m-b-20">
                                                                <h3 class="m-t-25"><strong>Materiais</strong></h3>
                                                                 @if(isset($history['materials']))
                                                                    @foreach($history['materials'] as $materialPedido)
                                                                        <h6>{{ $materialPedido['nome'] }} - {{ $materialPedido['quantidade'] }}</h6>
                                                                    @endforeach
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

            <!--Solicitação de transferencia-->
            <div class="tab-pane"  style="padding: 20px" id="container-transfer" role="tabpanel" aria-labelledby="home-tab">
                <h3 class="m-b-30">Solicitar <strong>Transferência</strong></h3>
                <div class="m-b-20">
                    <h4 class="d-inline">Saldo disponível para transferencia: </h4>
                    <h2 class="d-inline"><strong class="text-success">{{ auth()->user()->getCotaTransferencia() }}</strong></h2>
                </div>
                <div class="box-dropzone js-recibo-transferencia m-b-15" data-name="recibo-transferencia">
                    <h6>Adicionar <strong>recibo não assinado</strong></h6>
                    <div id="recibo-nao-assinado" class="dropzone-custom dz-upload-file no-margin m-b-20 height-47" data-url="~/pedido/upload" data-autostart="true">
                        <div class="dz-default dz-message">
                            <span><i class="mdi mdi-upload font-24"></i>Adicionar <strong>recibo da transferencia</strong></span>
                        </div>
                        <div class="fallback"></div>
                    </div>
                    <div class="row upload-queue"></div>
                </div>
                <div class="row">
                    <div class="form-group col-md-4">
                        <label class="form-label" for="valor-estimado-0">Valor a solicitar</label>
                        <div class="help">Informe aqui o valor que você deseja que seja transferido, de acordo com o seu saldo.</div>
                        <div class="controls input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" id="basic-addon1">R$</span>
                            </div>
                            <input type="hidden" id="cota-transferencia" name="cota-transferencia" value="{{ auth()->user()->cota_disponivel_transferencia }}">
                            <input type="text" name="valor" id="valor" class="form-control js-money" placeholder="00.00">
                        </div>
                    </div>
                    <div class="form-group col-md-8">
                        <label class="form-label" for="observacao-transferencia">Observação</label>
                        <div class="help">Caso tenha alguma observação sobre a transferência, informe a mesma aqui.</div>
                        <div class="controls">
                            <input id="observacao-transferencia" name="observacao-transferencia" type="text" class="form-control js-observation">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 text-right">
                        <div class="form-actions">
                            <button class="btn btn-success btn-cons" id="solicitar-transferencia" type="button">
                                <i class="mdi mdi-dollar m-r-5"></i>Solicitar transferencia
                            </button>
                        </div>
                    </div>
                </div>
            </div>
		</div>
	</div>
</div>

<div style="display:none;">
    <!--Campo usado para o calculo dos materiais de acordo com a quantidade informada-->
    @foreach($materiais as $material)
        <input type="hidden" id="valor-material-{{$material->id}}" value="{{ $material->valor_unitario }}">
    @endforeach
</div>

@endsection