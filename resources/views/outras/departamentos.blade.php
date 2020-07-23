@extends('layouts.default')
@section('content')
    <h3>Departamentos</h3>
    <ul>
        <li>Comercial</li>
        <li>MARKETING</li>
        <li>TI</li>
        <li>JURIDICO</li>
        <li>CONTABILIDADE</li>
    </ul>

    @component('components.alerta', ['titulo' => 'Teste title', 'type' => 'warning'])
        <p><strong>Erro Inesperado</strong></p>
        <p>Ocorreu um errro inesperado! 12 </p>
    @endcomponent

    @component('components.alerta', ['titulo' => 'Teste title', 'type' => 'success'])
    <p><strong>Erro Inesperado</strong></p>
    <p>Ocorreu um errro inesperado! 12 </p>
@endcomponent

@component('components.alerta', ['titulo' => 'Teste title', 'type' => 'info'])
<p><strong>Erro Inesperado</strong></p>
<p>Ocorreu um errro inesperado! 12 </p>
@endcomponent
@endsection