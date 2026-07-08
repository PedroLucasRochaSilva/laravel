@extends('layouts.site')

@section('titulo', 'Super Gestao - Login')

@section('conteudo')
    <section class="conteudo-pagina">
        <div class="titulo-pagina">
            <h1>Login</h1>
        </div>

        <div class="informacao-pagina">
            <form class="formulario">
                <input type="email" placeholder="E-mail">
                <input type="password" placeholder="Senha">
                <button type="submit">Entrar</button>
            </form>
        </div>
    </section>
@endsection
