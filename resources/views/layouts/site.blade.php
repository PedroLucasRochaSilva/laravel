<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <title>@yield('titulo', 'Super Gestao')</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    </head>
    <body>
        <header class="topo">
            <div class="logo">
                <a href="{{ route('site.principal') }}">
                    <img src="{{ asset('img/logo.png') }}" alt="Super Gestao">
                </a>
            </div>

            <nav class="menu">
                <ul>
                    <li><a href="{{ route('site.principal') }}">Principal</a></li>
                    <li><a href="{{ route('site.sobrenos') }}">Sobre Nos</a></li>
                    <li><a href="{{ route('site.contato') }}">Contato</a></li>
                    <li><a href="{{ route('site.clientes') }}">Clientes</a></li>
                    <li><a href="{{ route('site.fornecedores') }}">Fornecedores</a></li>
                    <li><a href="{{ route('site.produtos') }}">Produtos</a></li>
                    <li><a href="{{ route('site.login') }}">Login</a></li>
                </ul>
            </nav>
        </header>

        <main>
            @yield('conteudo')
        </main>

        @hasSection('rodape')
            @yield('rodape')
        @else
            <footer class="rodape">
                <div class="redes-sociais">
                    <h2>Redes sociais</h2>
                    <img src="{{ asset('img/facebook.png') }}" alt="Facebook">
                    <img src="{{ asset('img/linkedin.png') }}" alt="LinkedIn">
                    <img src="{{ asset('img/youtube.png') }}" alt="YouTube">
                </div>
                <div class="area-contato">
                    <h2>Contato</h2>
                    <span>(11) 3333-4444</span>
                    <br>
                    <span>supergestao@dominio.com.br</span>
                </div>
                <div class="localizacao">
                    <h2>Localizacao</h2>
                    <img src="{{ asset('img/mapa.png') }}" alt="Mapa da localizacao">
                </div>
            </footer>
        @endif
    </body>
</html>
