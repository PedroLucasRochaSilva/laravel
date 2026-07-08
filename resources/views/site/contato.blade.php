@extends('layouts.site')

@section('titulo', 'Super Gestao - Contato')

@section('conteudo')
    <section class="conteudo-pagina">
        <div class="titulo-pagina">
            <h1>Entre em contato conosco</h1>
        </div>

        <div class="informacao-pagina">
            <form class="formulario">
                <input type="text" name="nome" placeholder="Nome">
                <input type="text" name="telefone" placeholder="Telefone">
                <input type="email" name="email" placeholder="E-mail">
                <select name="motivo">
                    <option value="">Qual o motivo do contato?</option>
                    <option value="duvida">Duvida</option>
                    <option value="elogio">Elogio</option>
                    <option value="reclamacao">Reclamacao</option>
                </select>
                <textarea name="mensagem" placeholder="Preencha aqui a sua mensagem"></textarea>
                <button type="submit">ENVIAR</button>
            </form>
        </div>
    </section>
@endsection
