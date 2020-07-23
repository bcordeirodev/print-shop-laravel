@extends('layouts.default')
@section('title', 'Pedido')

@push('js')
<script src="{{ asset('plugins/dropzone/dropzone.min.js') }}" type="text/javascript"></script>
@endpush

@section('content')

<div class="page-title">
    <div class="row">
        <div class="col-md-8">
            <i class="mdi mdi-buffer"></i>
            <h3>Avaliação do <span class="semi-bold">Pedido</span></h3>
        </div>
        <div class="col-md-4">
            <a href="~/pedido/pendentes-produtora" object-type="HtmlLink" class="btn btn-white pull-right">
                <i class="mdi mdi-arrow-left m-r-5"></i>Voltar
            </a>
        </div>
	</div>
</div>

<div class="row">
	<div class="col-md-8 offset-2">
        <div class="m-b-20" style="border: 1px solid #ccc; background: #f4f4f4; padding: 15px;">
            <h3>Informações do <strong>Pedido</strong></h3>
            <h5 class="m-t-20">Status: <strong>{{ $situation->nome }}</strong></h5>
            <h5>Estado: <strong>{{ $uf->nome }}</strong></h5>
            <h5>Data de Solicitação: <strong>{{ $demand->data_solicitacao->format('d/m/Y H:i:s') }}</strong></h5>
            <h5>Ultimo andamento: <strong> {{ $demand->ultimo_andamento->format('d/m/Y H:i:s') }}</strong></h5>
            <h5>Solicitado por: <strong>{{ $userCreator->nome }}</strong></h5>
            <h5>Url de acompanhamento: <strong> <a href="{{ route('pedido.acompanhar', $demand->id)}}">{{ route('pedido.acompanhar', $demand->id) }}</a></strong></h5>
        </div>
        <div class="m-b-20" style="border: 1px solid #ccc; background: #f4f4f4; padding: 15px;">
            <h3 class="m-b-20"><strong>Materiais</strong></h3>
            <div class="row">
                @if(isset($materialsRequested))
                    @foreach($materialsRequested as $materialPedido)
                        <div class="col-md-6">
                            <iframe src="{{ $materialPedido['url'] }}" width="100%" height="400" title="{{ $materialPedido['nome'] }}"></iframe>
                            <h4 class="m-t-20 m-b-15">Informações</h4>
                            <h6>Material: <strong class="m-l-5">{{ $materialPedido['nome'] }}</strong></h6>
                            <h6>Quantidade: <strong class="m-l-5">{{ $materialPedido['quantidade'] }}</strong></h56>
                            <h6>Gráfica: {!! $materialPedido['select'] !!}</h6>
                            <div class="m-t-10">
                                <a href='javascript:;' class='js-disapprove-material btn btn-danger btn-small pull-right m-l-5' data-id='{{ $materialPedido['id'] }}'>
                                    Reprovar
                                </a>
                                <a href='javascript:;' class='js-replace btn btn-small btn-white pull-right m-r-5' data-id='{{ $materialPedido['id'] }}'>
                                    Substituir
                                </a>
                            </div>
                         </div>
                    @endforeach
                @endif
             </div>
        </div>
        <div class="row">
            <div class="col-md-12 text-right">
                <div class="form-actions">
                    <input type="hidden" name="id" id="id" value="{{ $demand->id }}">
                    <button class="btn btn-danger btn-cons js-approve" data-method='{{ route('pedido.atualizarCallcenter') }}' data-approve="0" type="button">Reprovar</button>
                    <button class="btn btn-success btn-cons js-approve" data-method='{{ route('pedido.atualizarCallcenter') }}' data-approve="1" type="button">Aprovar</button>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal m-t-40 js-modal-file" tabindex="-1" role="dialog">
	<div class="modal-dialog" role="document">
		<div class="modal-content">
			<div class="modal-header">
                <h5 class="modal-title m-t-0">Substituir <strong>Arquivo</strong></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
			</div>
			<div class="modal-body padding-0">
				<div class="box-dropzone">
					<div id="dropzone" class="dz-upload-file dropzone-custom no-margin m-b-20 height-47" data-url="~/pedido/upload" data-autostart="false">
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
@endsection