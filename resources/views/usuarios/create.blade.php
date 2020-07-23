@extends('layouts.default')
@section('title', 'Usuário')

@push('js')
<script src="{{ asset('plugins/dropzone/dropzone.min.js') }}" type="text/javascript"></script>
@endpush

@section('content')

<form action="{{ route('usuario.salvar') }}" class="js-form" method="post">
    <div class="page-title">
        <div class="row">
            <div class="col-md-7 col-md-offset-1">
                <i class="mdi mdi-account"></i>
                <h3>Novo <span class="semi-bold">Usuário</span></h3>
            </div>
            <div class="col-md-5 text-right">
                <a href="{{ route('usuario.index') }}" class="m-l-10 btn btn-white" object-type="HtmlLink"><i class="mdi mdi-arrow-left"></i> Voltar</a>
            </div>
        </div>
    </div>
    <x-grid title="Imagem de Perfil">
        <div class="dropzone no-margin" data-url="{{ route('usuario.salvar') }}" action="{{ route('usuario.salvar') }}">
            <div class="dz-default dz-message">
                <span><i class="mdi mdi-upload"></i>Adicionar foto de perfil</span>
            </div>
            <div class="fallback">
                <input type="file" name="foto" id="foto">
            </div>
        </div>
    </x-grid>
    <x-grid title="Informações Básicas">
        <div class="row">
            <div class="form-group col-md-6">
                <label class="form-label" for="nome">Nome</label>
                <i class="mdi mdi-alert-circle tip m-r-5" data-original-title="Campo obrigatório"></i>
                <div class="controls">
                    <input type="text" name="nome" id="nome" class="form-control" required>
                </div>
            </div>
            <div class="form-group col-md-3">
                <label class="form-label" for="email">E-mail</label>
                <i class="mdi mdi-alert-circle tip m-r-5" data-original-title="Campo obrigatório"></i>
                <div class="controls">
                    <input type="email" name="email" id="email" class="form-control" required>
                </div>
            </div>
            <div class="form-group col-md-3">
                <label class="form-label" for="telefone">Telefone</label>
                <i class="mdi mdi-alert-circle tip m-r-5" data-original-title="Campo obrigatório"></i>
                <div class="controls">
                    <input type="tel" name="telefone" id="telefone" class="form-control" required>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="form-group col-md-3">
                <label class="form-label" for="cota-disponivel">Cota disponível - (Gráfica)</label>
                <div class="help">Valor que você possui e pode disponibilizar para outro usuário</div>
                <div class="controls input-group">
                    <div class="input-group-addon">R$</div>
                    <input type="text" name="cota-disponivel-grafica" id="cota-disponivel-grafica" class="form-control js-money" readonly value="{{ auth()->user()->cota_disponivel_grafica }}">
                </div>
            </div>
            <div class="form-group col-md-3">
                <label class="form-label" for="cota-disponivel">Cota disponível - (Transferencia)</label>
                <div class="help">Valor que você possui e pode disponibilizar para outro usuário</div>
                <div class="controls input-group">
                    <div class="input-group-addon">R$</div>
                    <input type="text" name="cota-disponivel-transferencia" id="cota-disponivel-transferencia" class="form-control js-money" readonly value="{{ auth()->user()->cota_disponivel_transferencia }}">
                </div>
            </div>
            <div class="form-group col-md-3">
                <label class="form-label" for="cota-disponibilizada-grafica">Valor a disponibilizar - (Gráfica)</label>
                <i class="mdi mdi-alert-circle tip m-r-5" data-original-title="Campo obrigatório"></i>
                <div class="help">Valor que será disponibilizado ao novo usuário</div>
                <div class="controls input-group">
                    <div class="input-group-addon primary">R$</div>
                    <input type="text" name="cota-disponibilizada-grafica" id="cota-disponibilizada-grafica" class="form-control js-money">
                </div>
            </div>
            <div class="form-group col-md-3">
                <label class="form-label" for="cota-disponibilizada-transferencia">Valor a disponibilizar - (Transferência)</label>
                <i class="mdi mdi-alert-circle tip m-r-5" data-original-title="Campo obrigatório"></i>
                <div class="help">Valor que será disponibilizado ao novo usuário</div>
                <div class="controls input-group">
                    <div class="input-group-addon primary">R$</div>
                    <input type="text" name="cota-disponibilizada-transferencia" id="cota-disponibilizada-transferencia" class="form-control js-money">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="form-group col-md-4">
                <label class="form-label" for="titulo-eleitor">Título de Eleitor</label>
                <div class="controls">
                    <input type="text" name="titulo-eleitor" id="titulo-eleitor" class="form-control" maxlength="14" required>
                </div>
            </div>
            <div class="form-group col-md-4">
                <label class="form-label" for="cpf">CPF</label>
                <div class="controls">
                    <input type="text" name="cpf" id="cpf" class="form-control js-cpf" maxlength="14" required>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="form-group col-md-3">
                <label class="form-label" for="uf">Nível de Acesso</label>
                <div class="controls">
                    <select name="nivel-acesso" id="nivel-acesso" class="col-md-12 no-padding" data-search="true">
                        @if(auth()->user()->nivel_acesso == 'n')
                            <option value="n">Nacional</option>
                        @endif
                        @if(auth()->user()->nivel_acesso == 'n' || auth()->user()->nivel_acesso == 'e')
                            <option value="e">Estadual</option>
                        @endif
                        <option value="m">Municipal</option>
                    </select>
                </div>
            </div>
            <div class="form-group col-md-3">
                <label class="form-label" for="uf">UF</label>
                <i object-type="RequiredFieldIndicatorComponent"></i>
                <div class="controls">
                    <select name="uf" id="uf" class="col-md-12 no-padding">
                        @foreach($ufs as $uf)
                            <option value="{{ $uf->id }}">{{ $uf->nome }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group col-md-6">
                <label class="form-label" for="cidade">Cidade</label>
                <div class="controls">
                    <input type="hidden" name="cidade" id="cidade" class="col-12 no-padding js-select" data-source="usuario/filtrar?column=cidades" data-second="#uf">
                </div>
            </div>
        </div>
        <div class="row">
        </div>
    </x-grid>
    <x-grid title="Informações de Login">
        <p>
            Escolha abaixo como você deseja criar sua senha.
        </p>
        <ul class="nav nav-pills m-t-20">
            <li class="nav-item">
                <a class="active" href="#senha-manual">Informar senha manualmente</a>
            </li>
            <li>
                <a href="#gerador-senha">Gerar senha automaticamente</a>
            </li>
        </ul>
        <div class="tab-content">
            <div id="senha-manual" class="tab-pane active padding-5">
                <p class="text-muted">
                    A senha deve ser forte, isto significa que ela
                    deve incluir letras maiúsculas e minúsculas,
                    números (não sequenciais como 123456) e
                    símbolos.
                </p>
                <div class="form-group">
                    <label class="form-label" for="senha">Senha</label>
                    <span class="help">Letras, números e símbolos</span>
                    <div class="controls">
                        <input type="password" name="senha" id="senha" class="form-control js-pwd" required autocomplete="off">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="confirma-senha">Confirmar senha</label>
                    <span class="help">Repita a senha</span>
                    <div class="controls">
                        <input type="password" name="confirma-senha" id="confirma-senha" class="form-control js-pwd" required autocomplete="off">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Força da senha</label>
                    <span class="help">Este indicador demonstra se a senha é forte o suficiente</span>
                    <div class="controls">
                        <div class="progress progress-small no-radius">
                            <div class="progress-bar progress-bar-danger animate-progress-bar" data-percentage="0%"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="gerador-senha" class="tab-pane padding-5">
                <p class="text-muted">
                    Ao gerar sua senha automaticamente, os campos de
                    senha já serão preenchidos. A única coisa
                    que você deve fazer é copiar a senha exibida
                    abaixo e guardá-la em um lugar seguro.
                </p>
                <div class="form-group">
                    <label class="form-label" for="js-pwd-size">Tamanho da senha</label>
                    <div class="controls">
                        <div class="row">
                            <div class="col-md-3">
                                <input type="number" id="js-pwd-size" value="8" min="8" class="form-control" autocomplete="off">
                            </div>
                            <div class="col-md-9">
                                <a href="javascript:;" id="js-generate-pwd" class="btn btn-white"><i class="fa fa-refresh m-r-5"></i> Gerar senha</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="js-random-pwd">Senha gerada</label>
                    <span class="help">Copie a senha abaixo para um lugar seguro antes de salvar</span>
                    <div class="controls">
                        <input type="text" id="js-random-pwd" class="form-control text-center cursor-text js-pwd" readonly>
                    </div>
                </div>
            </div>
        </div>
    </x-grid>
    <div class="row m-b-30">
        <div class="col-md-12">
            <div class="form-actions m-t-0">
                <div class="pull-right">
                    <a href="{{ route('usuario.index') }}" class="btn btn-white btn-cons-md m-r-10" object-type="HtmlLink">Cancelar</a>
                    <button class="btn btn-success btn-cons-md js-submit" type="submit">Salvar</button>
                </div>
            </div>
        </div>
    </div>
</form>

@endsection