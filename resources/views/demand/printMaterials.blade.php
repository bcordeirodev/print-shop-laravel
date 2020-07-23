@extends('layouts.default')
@section('title', 'Materiais')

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
                <h3>Materiais <span class="semi-bold">Pendentes</span></h3>
            </div>
        </div>
    </div>
    <x-grid title="Lista de Materiais">
        <table class="table table-hover js-dynamic-table dt-responsive no-wrap" data-source="~/pedido/listar-materiais" data-sort="false">
            <thead>
                <tr>
                    <th class="th-70">Material</th>
                    <th>Quantidade</th>
                    <th>Data de solicitação</th>
                    <th>Solicitante</th>
                    <th>UF</th>
                    <th>Observação</th>
                    <th>Imprimindo</th>
                    <th></th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </x-grid>
@endsection