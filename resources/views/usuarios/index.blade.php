@extends('layouts.default')
@section('title', 'Usuário')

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
                <i class="mdi mdi-account"></i>
                <h3>Todos os <span class="semi-bold">Usuários</span></h3>
            </div>
            <div class="col-md-6">
                <div class="pull-right">
                    <a href="{{ route('usuario.novo') }}" id="js-new-user" class="btn btn-success m-r-10" object-type="HtmlLink"><i class="mdi mdi-plus mdi-white m-r-5"></i> Novo</a>
                    <a href="{{ route('pedido.novo') }}" class="btn btn-primary" object-type="HtmlLink"><i class="mdi mdi-file mdi-white m-r-5"></i> Novo pedido</a>
                </div>
            </div>
        </div>
    </div>
    <x-filter :filter-fields="$filterFields"/>
    <x-grid title="Lista de Usuarios">
        <table class="table table-hover js-dynamic-table dt-responsive no-wrap" data-source="~/usuario/listar" data-sort="false">
            <thead>
                <tr>
                    <th class="th-70">ID</th>
                    <th>Nome</th>
                    <th>UF</th>
                    <th>CPF</th>
                    <th>Título de Eleitor</th>
                    <th class="th-200">E-mail</th>
                    <th class="th-80">Data de Cadastro</th>
                    <th></th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </x-grid>
@endsection