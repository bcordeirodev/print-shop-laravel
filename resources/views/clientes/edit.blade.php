@extends('layouts.default')
@section('content')

<h3>Editar Cliente</h3>
<form action="{{ route('clientes.update', $cliente['id']) }}" method="post">
    <input type="text" name="nome" value="{{ $cliente['nome'] }}">
    <input type="hidden" name="_token" value="{{ csrf_token() }}">
    <input type="submit" name="Salvar">
</form>

@endsection