<h3>Fornecedores</h3>

@php
    /* if($fornecedores[1]['status'] == 'Ativo') {
    echo 'true';
    } else  {
    echo 'false';
    }*/
@endphp


@isset($fornecedores)
    fornecedores:{{ $fornecedores[0]['nome'] }} -
    {{ $fornecedores[0]['status'] }} <br>
    CNPJ:{{ $fornecedores[1]['cnpj'] ?? 'Dado não informado' }} <br>
    Telefone: ({{ $fornecedores[1]['ddd'] ?? '' }}) {{ $fornecedores[1]['telefone'] ?? 'Dado não informado' }}
    @switch($fornecedores[1]['ddd'])
    @endswitch
@endisset
