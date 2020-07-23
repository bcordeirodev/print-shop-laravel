@extends('layouts.default')
@section('title', 'Acompanhar Pedido')

@section('content')

<div class="row">
	<div class="col-md-8 offset-2">
        <div class="m-b-20" style="border: 1px solid #ccc; background: #f4f4f4; padding: 15px;">
            <h3>Informações do <strong>Pedido</strong></h3>
            <h5 class="m-t-20">Status: <strong>{{ $situation->nome }}</strong></h5>
            <h5>Estado: <strong>{{ $uf->nome }}</strong></h5>
            <h5>Data de Solicitação: <strong>{{ $demand->data_solicitacao->format('d/m/Y H:i:s') }}</strong></h5>
            <h5>Ultimo andamento: <strong> {{ $demand->ultimo_andamento->format('d/m/Y H:i:s') }}</strong></h5>
            <h5>Solicitado por: <strong>{{ $userCreator->nome }}</strong></h5>
            <h5>Url de acompanhamento: <strong> www.google.com</strong></h5>
        </div>
        <div class="m-b-20" style="border: 1px solid #ccc; background: #f4f4f4; padding: 15px;">
            <h3 class="m-b-20"><strong>Materiais</strong></h3>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col" class="table-success">Material</th>
                        <th scope="col" class="table-success">Quantidade</th>
                        <th scope="col" class="table-success">Status</th>
                        <th scope="col" class="table-success">Observação</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($materialsRequested))
                        @foreach($materialsRequested as $materialPedido)
                            <tr>
                                <td>{{ $materialPedido['nome'] }}</td>
                                <td>{{ $materialPedido['quantidade'] }}</td>
                                <td>{{ $materialPedido['status'] }}</td>
                                <td>{{ $materialPedido['observacao'] }}</td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
        <div class="m-b-20" style="border: 1px solid #ccc; background: #f4f4f4; padding: 15px;">
            <h3 class="m-b-20">Histórico de <strong>Andamentos</strong></h3>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col" class="table-primary">Situação</th>
                        <th scope="col" class="table-primary">Data do andamento</th>
                        <th scope="col" class="table-primary">Responsável</th>
                        <th scope="col" class="table-primary">Observacao</th>
                    </tr>
                </thead>
                <tbody>
                     @if(isset($histories))
                        @foreach($histories as $history)
                            <tr>
                                <td>{{ $history['situacao'] }}</td>
                                <td>{{ $history['data'] }}</td>
                                <td>{{ $history['responsavel'] }}</td>
                                <td>{{ $history['descricao'] }}</td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection