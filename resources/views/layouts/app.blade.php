<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Connect')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>
<body>

    <header>
        <nav class="navbar navbar-expand-lg">
            <div class="container">
<a class="navbar-brand fw-bold d-flex align-items-center gap-2"
   href="{{ route('home') }}">

    <img src="{{ asset('images/connect-logo.png') }}"
         alt="Logo Connect"
         width="42"
         height="42"
         style="object-fit: contain;">

    Connect
</a>

                <div class="d-flex gap-3 align-items-center">
                    <a href="{{ route('jobs.index') }}" class="nav-link">Vagas</a>


@guest
    <a href="{{ route('login') }}" class="nav-link">Entrar</a>
    <a href="{{ route('register') }}" class="btn btn-connect">Cadastrar</a>
@else
    @if(Auth::user()->role === 'company')
        <a href="{{ route('company.dashboard') }}" class="nav-link">
            Painel da empresa
        </a>
    @else
        <a href="{{ route('candidate.profile') }}" class="nav-link">
            Meu perfil
        </a>
        <a href="{{ route('applications.index') }}" class="nav-link">
            Minhas candidaturas
        </a>
    @endif

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn btn-connect">Sair</button>
    </form>
@endguest

                </div>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer-connect">
        <div class="container py-4">
            <div class="row">
                <div class="col-md-4">
                    <h4> <img src="{{ asset('images/connect-logo.png') }}"
         alt="Logo Connect"
         width="42"
         height="42"
         style="object-fit: contain;">Connect</h4>
                    <p>Plataforma de empregabilidade inclusiva.</p>
                </div>

                <div class="col-md-4">
                    <h5>Compromisso</h5>
                    <p>Inclusão real e qualificada no mercado de trabalho.</p>
                </div>

                <div class="col-md-4">
                    <h5>Acessibilidade</h5>
                    <p>Um ambiente pensado para todos.</p>
                </div>
            </div>
        </div>

        <div class="text-center py-3 border-top">
            <small>Protótipo Connect · 2026</small>
        </div>
    </footer>

</body>
</html>