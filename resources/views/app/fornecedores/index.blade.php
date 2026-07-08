@extends('layouts.site')

@section('titulo', 'Super Gestao - Fornecedores')

@section('conteudo')
    <section class="conteudo-pagina">
        <div class="titulo-pagina">
            <h1>Fornecedores</h1>
        </div>

        @forelse($fornecedores as $fornecedor)
            @if ($loop->first)
                <table class="lista-dados">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Status</th>
                            <th>CNPJ</th>
                            <th>Telefone</th>
                        </tr>
                    </thead>
                    <tbody>
            @endif

                        <tr>
                            <td>{{ $fornecedor['nome'] }}</td>
                            <td>{{ $fornecedor['status'] }}</td>
                            <td>{{ $fornecedor['cnpj'] ?? 'Dado nao informado' }}</td>
                            <td>({{ $fornecedor['ddd'] ?? '' }}) {{ $fornecedor['telefone'] ?? 'Dado nao informado' }}</td>
                        </tr>

            @if ($loop->last)
                    </tbody>
                </table>
            @endif
        @empty
            <p class="vazio">Nao existem fornecedores cadastrados.</p>
        @endforelse
    </section>
@endsection
