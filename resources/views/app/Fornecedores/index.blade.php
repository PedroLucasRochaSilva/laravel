<h3>Fornecedores</h3>

@php
    /* if($fornecedores[1]['status'] == 'Ativo') {
    echo 'true';
    } else  {
    echo 'false';
    }*/
@endphp


@isset($fornecedores)
@for($i = 0; isset($fornecedores[$i]); $i++)
    fornecedores:{{ $fornecedores[$i]['nome'] }} 
    <br>
    Status:{{ $fornecedores[$i]['status'] }} 
    <br>
    CNPJ:{{ $fornecedores[$i]['cnpj'] ?? 'Dado não informado' }} 
    <br>
    Telefone: ({{ $fornecedores[$i]['ddd'] ?? '' }}) {{ $fornecedores[$i]['telefone'] ?? 'Dado não informado' }}
    <hr>
    @endfor
   
@endisset

