@extends('layouts.site')

@section('titulo', 'Super Gestao - Principal')

@section('conteudo')
    <section class="conteudo-destaque">
        <div class="esquerda">
            <div class="informacoes">
                <h1>Sistema Super Gestao</h1>
                <p>Software para gestao empresarial ideal para sua empresa.</p>

                <div class="chamada">
                    <img src="{{ asset('img/check.png') }}" alt="">
                    <span class="texto-branco">Gestao completa e descomplicada</span>
                </div>
                <div class="chamada">
                    <img src="{{ asset('img/check.png') }}" alt="">
                    <span class="texto-branco">Sua empresa na nuvem</span>
                </div>
            </div>

            <div class="video">
                <img src="{{ asset('img/player_video.jpg') }}" alt="Video institucional">
            </div>
        </div>

        <div class="direita">
            <div class="contato">
                <h1>Contato</h1>
                <p>Caso tenha qualquer duvida, entre em contato com nossa equipe pelo formulario abaixo.</p>

                <form class="formulario">
                    <input type="text" placeholder="Nome" class="borda-branca">
                    <input type="text" placeholder="Telefone" class="borda-branca">
                    <input type="text" placeholder="E-mail" class="borda-branca">
                    <select class="borda-branca">
                        <option value="">Qual o motivo do contato?</option>
                        <option value="">Duvida</option>
                        <option value="">Elogio</option>
                        <option value="">Reclamacao</option>
                    </select>
                    <textarea class="borda-branca" placeholder="Preencha aqui a sua mensagem"></textarea>
                    <button type="submit">ENVIAR</button>
                </form>
            </div>
        </div>
    </section>
@endsection

@section('rodape')
@endsection
