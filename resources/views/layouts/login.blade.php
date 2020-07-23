<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <title>{{ config('app.name') }} - @yield('title')</title>

        <!-- Default styles -->
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">

        <!-- Notify -->
        <link rel="stylesheet" href="{{ asset('plugins/notify/css/notify.css') }}">

        <!-- Select2 -->
        <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.css') }}">
        <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.custom.css') }}">

        <!-- Arquivos CSS carregados do template filho -->
        @stack('css')

        <meta charset="utf-8">
        <!--<link rel="icon" type="image/gif/png" href="{{ asset('img/logo-header.png') }}">-->
        <link rel="icon" type="image/gif/png" href="https://i.pinimg.com/originals/aa/98/11/aa9811e6b484b35bedb46fa85359df61.png">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
        <meta name="csrf-token" content="{{ csrf_token() }}" />
    </head>
    <style>
        .bg-login
        {
            width: 70%;
            float: left;
            height: 100%;
            position: absolute;
            background-image: url('img/login-bg.jpg');
            background-size: cover;
        }
        .form-login
        {
            width: 20%;
            height: 50%;
            margin-top: 20%;
            position: absolute;
            float: right;
            margin-left: 75%;
        }
        .logo-login
        {
            width: 200px;
            height: 200px;
            background-color: #FFFFFF80;
            border-radius: 100%;
            position:absolute;
            top:50%;
            left:50%;
            margin-top:-100px;
            margin-left:-100px;
            box-shadow: 0px 0px 10px #a4a4a4;
        }
        .logo-login img
        {
            width: 150px;
            height: 150px;
            position:absolute;
            top:50%;
            left:50%;
            margin-top:-75px;
            margin-left:-75px;
        }
        .color-white
        {
            color: #FFF;
        }
        .color-white:hover
        {
            color: #FFF;
        }
        @media screen and (max-width: 1280px)
        {
            .bg-login
            {
                width: 50%;
            }
            .form-login
            {
                width: 40%;
                margin-left: 55%;
            }
        }

        @media screen and (max-width: 768px)
        {
            .bg-login
            {
                width: 30%;
            }
            .form-login
            {
                width: 60%;
                margin-left: 35%;
            }

            .logo-login
            {
                width: 100px;
                height: 100px;
                margin-top:-50px;
                margin-left:-50px;
            }
            .logo-login img
            {
                width: 75px;
                height: 75px;
                margin-top:-37px;
                margin-left:-37px;
            }
        }
    </style>
    <body>
        <main class="page-container clearfix">
            <div class="bg-login">
                <div class="logo-login animated slideInDown">
                    <img class="" src="img/logo-icon.png" alt="SGI" title="SGI"/>
                </div>
            </div>
            <div class="form-login">
                <form id="login-form" class="js-form login-form" action="{{ route('login.entrar') }}" method="post" object-type="FormComponent" object-include-css="false">
                    <div class="js-login-container box-login">
                        <div class="row">
                            <h1 class="m-l-10 m-b-20 color-white">Login</h1>
                            <div class="col-md-12">
                                <div class="input-with-icon input-with-icon-large">
                                    <i class="mdi mdi-email"></i>
                                    <input name="email" id="usuario" type="text"  class="form-control input-lg" placeholder="Usuario" required>
                                </div>
                            </div>
                        </div>
                        <div class="row m-t-10">
                            <div class="col-md-12">
                                <div class="input-with-icon input-with-icon-large m-t-10">
                                    <i class="mdi mdi-lock"></i>
                                    <input name="password" id="senha" type="password"  class="form-control input-lg" placeholder="Senha" required>
                                </div>
                            </div>
                        </div>
                        <div class="row m-t-40">
                            <div class="col-md-6   col-xs-12">
                                <a href="javascript:;" id="js-recover-pwd" class="display-inline-block color-white" title="Recuperar sua senha">Esqueci minha senha</a>
                            </div>
                            <div class="col-md-6">
                                <button type="submit" id="logar" class="btn btn-success pull-right no-margin js-submit">Entrar</button>
                            </div>
                        </div>
                    </div>
                    <div class="js-login-container hide box-recover-psw">
                        <h1 class=" m-b-20 color-white">Esqueci minha senha</h1>
                        <div class="input-with-icon input-with-icon-large">
                            <i class="mdi mdi-email"></i>
                            <input type="text" name="email-recuperar-senha" id="email-recuperar-senha" class="form-control input-lg" placeholder="Nova senha">
                        </div>
                        <button id="js-recover-btn" class="btn btn-success pull-right  m-t-30" type="button">Enviar</button>
                        <a href="javascript:;" class="js-show-login m-t-35 js-btn-recover-psw color-white display-inline-block" title=""><i class="mdi mdi-arrow-left m-r-5"></i> Voltar</a>
                    </div>
                </form>
            </div>
            <div id="notify-manager" class="message-default"></div>
        </main>

        <!-- Aplicação -->
        <script src="{{ asset('js/app.js') }}" type="text/javascript"></script>

        <!-- Noticações -->
        <script src="{{ asset('plugins/notify/js/Notify.js') }}" type="text/javascript"></script>

        <!-- Select -->
        <script src="{{ asset('plugins/select2/js/select2.min.js') }}" type="text/javascript"></script>
        <script src="{{ asset('plugins/select2/js/select2_locale_pt-BR.js') }}" type="text/javascript"></script>

        <!-- Custom Plugins -->
        <script src="{{ asset('plugins/jquery-block-ui/jqueryblockui.js') }}" type="text/javascript"></script>
        <script src="{{ asset('plugins/jquery/jquery.animateNumbers.js') }}" type="text/javascript"></script>
        <script src="{{ asset('plugins/jquery/jquery.blockButton.js') }}" type="text/javascript"></script>
        <script src="{{ asset('plugins/jquery/jquery.colorWidget.js') }}" type="text/javascript"></script>
        <script src="{{ asset('plugins/jquery/jquery.customDateRange.js') }}" type="text/javascript"></script>
        <script src="{{ asset('plugins/jquery/jquery.dateRange.js') }}" type="text/javascript"></script>
        <script src="{{ asset('plugins/jquery/jquery.found.js') }}" type="text/javascript"></script>
        <script src="{{ asset('plugins/jquery/jquery.inputmask.min.js') }}" type="text/javascript"></script>
        <script src="{{ asset('plugins/jquery/jquery.scrollUp.js') }}" type="text/javascript"></script>
        <script src="{{ asset('plugins/jquery-validation/js/jquery.validate.min.js') }}" type="text/javascript"></script>
        <script src="{{ asset('plugins/jquery-validation/js/messages_pt-BR.js') }}" type="text/javascript"></script>
    </body>
</html>


