@extends('layouts.site')

@section('titulo', 'Super Gestao - Produtos')

@section('conteudo')
    <section class="conteudo-pagina">
        <div class="titulo-pagina">
            <h1>Produtos</h1>
        </div>

        @forelse($produtos as $produto)
            @if ($loop->first)
                <table class="lista-dados">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Descricao</th>
                            <th>Preco</th>
                        </tr>
                    </thead>
                    <tbody>
            @endif

                        <tr>
                            <td>{{ $produto['nome'] }}</td>
                            <td>{{ $produto['descricao'] }}</td>
                            <td>{{ $produto['preco'] }}</td>
                        </tr>

            @if ($loop->last)
                    </tbody>
                </table>
            @endif
        @empty
            <p class="vazio">Nao existem produtos cadastrados.</p>
        @endforelse
    </section>
@endsection
