@extends('layouts.default')
@section('title', 'Pedido')

@push('js')
<script src="{{ asset('plugins/dropzone/dropzone.min.js') }}" type="text/javascript"></script>
@endpush

@section('content')

<div class="page-title">
    <div class="row">
        <div class="col-md-8 offset-2">
            <div class="row">
                <div class="col-md-8">
                    <i class="mdi mdi-currency-usd"></i>
                    <h3>Avaliação de <span class="semi-bold">Transferência</span></h3>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('financeiro.index')}}" class="btn btn-white pull-right">
                        <i class="mdi mdi-arrow-left m-r-5"></i>Voltar
                    </a>
                </div>
            </div>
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
            <h2 class="m-t-30">Valor solicitado: <strong>R$ {{ $demand->valor_total }}</strong></h2>
        </div>

        <div class="row">
            <div class="col-md-12">
                <h5>Recibo não <strong>assinado</strong></h5>
                <iframe src="{{ $recibo }}" title="{{ $recibo }}" style="width: 100%;"></iframe>
            </div>
            <div class="col-md-12">
                <div class="js-recibo-assinado box-dropzone" data-name="recibo-assinado">
                    <h5>Adicionar <strong>recibo preenchido</strong></h5>
                    <div id="recibo-assinado" class="dz-upload-file dropzone-custom no-margin m-b-20 height-47" data-url="~/pedido/upload" data-autostart="false" style="height: 40px;">
                        <div class="dz-default dz-message">
                            <span><i class="mdi mdi-upload font-24"></i>Adicionar arte <strong>(Somente em PDFX1a).</strong></span>
                        </div>
                        <div class="fallback"></div>
                    </div>
                    <div class="row upload-queue"></div>
                </div>
            </div>
         </div>

        <div class="row">
            <div class="col-md-12 text-right">
                <div class="form-actions">
                    <input type="hidden" name="id" id="id" value="{{ $demand->id }}">
                    <button class="btn btn-danger btn-cons js-approve-transfer" data-method='{{ route('financeiro.aprovar') }}' data-approve="0" type="button">Reprovar</button>
                    <button class="btn btn-success btn-cons js-approve-transfer" data-method='{{ route('financeiro.aprovar') }}' data-approve="1" type="button">Aprovar</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection