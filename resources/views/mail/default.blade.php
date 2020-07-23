<div>
    <p>Olá, {{ $user->nome }}, seja bem vindo ao sistema de gráfica do PROS.</p>
    <p>Seu registro foi cadastrado com sucesso, com este usuário você poderá solicitar materiais gráficos e/ou solicitar transferências.</p>
    <p>Você possui o saldo de R$ {{ $user->cota_disponivel_grafica }} disponivel para materiais gráficos.</P>
    <p>Você possui o saldo de R$ {{ $user->cota_disponivel_transferencia }} disponivel para transferência.</P>

    <h2>Informações de acesso</h2>
    Site: <strong>grafica.pros.org.br</strong><br>
    E-mail: <strong>{{ $user->email }}</strong><br>
    Senha: <strong>{{ $senha }}</strong>
</div>