@extends('layouts.site')

@section('titulo', 'Super Gestao - Sobre Nos')

@section('conteudo')
    <section class="conteudo-pagina">
        <div class="titulo-pagina">
            <h1>Sobre o Site</h1>
        </div>

        <div class="informacao-pagina">
            <p>O Super Gestao e um sistema de gestao empresarial desenvolvido para ajudar pequenas e medias empresas a controlar clientes, fornecedores e produtos.</p>

            <p>Aqui voce encontra demonstracoes, documentacao basica e meios de contato com nossa equipe. Nosso objetivo e fornecer uma interface simples e eficiente para a gestao diaria do seu negocio.</p>

            <p>Para voltar a pagina inicial, clique em <a href="{{ route('site.principal') }}">Principal</a>.</p>
        </div>
    </section>
@endsection
