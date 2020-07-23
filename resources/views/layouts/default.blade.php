<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <title>{{ config('app.name') }} - @yield('title')</title>

        <!-- Default styles -->
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
        <link rel="stylesheet" href="{{ asset('css/default.css') }}">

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

    <body>
        <main class="page-container clearfix">
			<div class="page-content">
				<div class="content">
                    @yield('content')
				</div>
				<div id="notify-manager" class="message-default"></div>
			</div>
        </main>

        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js" type="text/javascript"></script>

        <!-- Aplicação -->
        <script src="{{ asset('js/app.js') }}" type="text/javascript"></script>

        <!--rEMOVER-->
        <script src="{{ asset('js/accounting.js') }}" type="text/javascript"></script>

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

        <!-- Arquivos JS carregados do template filho -->
        @stack('js')
    </body>
</html>