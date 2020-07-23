@extends('layouts.default')
@section('content')

<h3>Informações do Cliente</h3>
<p>Id :{{ $cliente['id'] }}</p>
<p>Nome :{{ $cliente['nome'] }}</p>
<a href="{{ route('clientes.index') }}">Voltar</a>

@endsection