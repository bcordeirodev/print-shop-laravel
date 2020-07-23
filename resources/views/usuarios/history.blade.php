@extends('layouts.default')
@section('title', 'Usuário')

@section('content')

    <div class="page-title">
        <div class="row">
            <div class="col-md-8">
                <i class="mdi mdi-account"></i>
                <h3>Historico de <strong>{{ $title }}</strong></h3>
            </div>
            <div class="col-md-4 text-right">
                <a href="{{ route('usuario.index') }}" class="m-l-10 btn btn-white" object-type="HtmlLink"><i class="mdi mdi-arrow-left"></i> Voltar</a>
                <a href="{{ route('usuario.editar', $id) }}" id="js-edit-user" class="m-l-10 btn btn-success" object-type="HtmlLink"><i class="mdi mdi-file-multiple text-white"></i> Editar</a>
                <a href="{{ route('usuario.novo') }}" id="new-user" class="m-l-10 btn btn-success" object-type="HtmlLink"><i class="mdi mdi-plus text-white"></i> Novo</a>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-10">
            <ul id="timeline" class="cbp_tmtimeline">
                @foreach($records as $auditoria)
                    <li>
                        <time class="cbp_tmtime tip" datetime=" {{ $auditoria['date'] }} " title=" {{ $auditoria['date'] }} " data-original-title="{{ $auditoria['title-date'] }}">
                            <span class="date"> {{ $auditoria['time-description'] }} </span>
                            <strong class="time"> {{ $auditoria['time'] }} </strong>
                        </time>
                        <div class="cbp_tmicon animated bounceIn">
                            <div class="user-profile">
                                <img src="{{ $auditoria['imagem'] }}"  alt="{{ $auditoria['nome'] }}">
                            </div>
                        </div>
                        <div class="cbp_tmlabel">
                            <div class="p-t-10 p-l-30 p-r-20 p-b-15 xs-p-r-10 xs-p-l-10 xs-p-t-5">
                                <h2 class="font-18 semi-bold text-primary no-margin no-padding">{{ $auditoria['mensagem'] }}</h2>
                                <p class="lead font-12 text-muted m-b-0">
                                    Por <span class="tip cursor-help" title="" data-placement="right" data-original-title="{{ $auditoria['email'] }}">{{ $auditoria['nome'] }}</span>
                                </p>
                                <div class="m-t-15 dark-text">
                                    {{ $auditoria['observacao'] }}
                                </div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endsection