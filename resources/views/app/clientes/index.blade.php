@extends('layouts.site')

@section('titulo', 'Super Gestao - Clientes')

@section('conteudo')
    <section class="conteudo-pagina">
        <div class="titulo-pagina">
            <h1>Clientes</h1>
        </div>

        @forelse($clientes as $cliente)
            @if ($loop->first)
                <table class="lista-dados">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Telefone</th>
                        </tr>
                    </thead>
                    <tbody>
            @endif

                        <tr>
                            <td>{{ $cliente['nome'] }}</td>
                            <td>{{ $cliente['email'] }}</td>
                            <td>{{ $cliente['telefone'] }}</td>
                        </tr>

            @if ($loop->last)
                    </tbody>
                </table>
            @endif
        @empty
            <p class="vazio">Nao existem clientes cadastrados.</p>
        @endforelse
    </section>
@endsection
