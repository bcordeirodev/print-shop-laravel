@extends('layouts.default')
@section('title', 'Clientes')
@section('content')
<div class="row">
    <div class="col">
        <x-grid title="Teste de Listagem">
            <table class="table table-hover js-dynamic-table1 dt-responsive no-wrap" data-source="~/usuario/listar" data-sort="false">
                <thead>
                    <tr>
                        <th class="th-70">&nbsp;</th>
                        <th>Nome</th>
                        <th class="th-200">E-mail</th>
                        <th class="th-80">Perfil</th>
                        <th class="th-80">Status</th>
                        <th class="th-60">
                            <div object-type="ButtonGroupComponent" class="pull-right">
                                <a href="~/usuario/remover" data-confirm="true" data-behavior="remove" object-type="HtmlLink"><i class="fa fa-trash-o m-r-5"></i> Remover</a>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody>
                      <tr>
                            <td>Eve ADFASD A asdas</td>
                            <td>Jackson ads asd</td>
                            <td>94 asd asdas</td>
                            <td>Eve asdsa </td>
                            <td>Jackson asdas asdsada</td>
                            <td>94 asdasdasdas asda</td>
                      </tr>
                      <tr>
                            <td>Eve ADFASD A asdas</td>
                            <td>Jackson ads asd</td>
                            <td>94 asd asdas</td>
                            <td>Eve asdsa </td>
                            <td>Jackson asdas asdsada</td>
                            <td>94 asdasdasdas asda</td>
                      </tr>
                      <tr>
                            <td>Eve ADFASD A asdas</td>
                            <td>Jackson ads asd</td>
                            <td>94 asd asdas</td>
                            <td>Eve asdsa </td>
                            <td>Jackson asdas asdsada</td>
                            <td>94 asdasdasdas asda</td>
                      </tr>
                </tbody>
            </table>
        </x-grid>
    </div>
</div>
@endsection