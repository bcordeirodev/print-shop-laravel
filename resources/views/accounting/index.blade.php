@extends('layouts.default')
@section('title', 'Declarar pedidos')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/default.css') }}">
@endpush

@push('js')
    <script src="{{ asset('plugins/dataTables/js/datatables.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('plugins/dataTables/js/jquery.dynamicTable.js') }}" type="text/javascript"></script>
    <script src="{{ asset('plugins/jquery-inputmask/jquery.inputmask.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('plugins/dataTables/js/jquery.filtersExport.js') }}" type="text/javascript"></script>
@endpush

@section('content')
    <div class="page-title">
        <div class="row">
            <div class="col-md-6">
                <i class="mdi mdi-file"></i>
                <h3>Declaração de <span class="semi-bold">Pedidos</span></h3>
            </div>
            <div class="col-md-3" id="valor-a-declarar"></div>
            <div class="col-md-3">
                <a class='btn btn-success pull-right js-declare-demands'>Declarar pepdidos</a>
            </div>
        </div>
    </div>
    <x-grid title="Pedidos pendentes">
        <table class="table table-hover js-dynamic-table dt-responsive no-wrap" data-source="~/contabilidade/listar-pendentes" data-sort="false">
            <thead>
                <tr>
                    <th></th>
                    <th>Solicitante</th>
                    <th>UF</th>
                    <th>Situação</th>
                    <th>Data de solicitação</th>
                    <th>Último andamento</th>
                    <th>Observação</th>
                    <th>Valor Total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </x-grid>
@endsection