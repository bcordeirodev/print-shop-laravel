@extends('layouts.default')
@section('content')

<h3>Novo Cliente</h3>
<form action="{{ route('clientes.store') }}" method="post">
    <input type="text" name="nome">
    <input type="hidden" name="_token" value="{{ csrf_token() }}">
    <input type="submit" name="Salvar">
</form>

@endsection