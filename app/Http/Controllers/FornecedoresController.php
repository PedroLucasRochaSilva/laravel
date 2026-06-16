<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FornecedoresController extends Controller
{
    public function index()
    {
        $fornecedores = [
            0 => ['nome' => 'Fornecedor 1', 'status' => 'Ativo', 'cnpj' => '00.000.000/0001-00', 'ddd' => '81', 'telefone' => '0000-0000'],
            1 => ['nome' => 'Fornecedor 2', 'status' => 'Inativo', 'cnpj' => '11.111.111/0001-11', 'ddd' => '11', 'telefone' => '0000-0000'],
            2 => ['nome' => 'Fornecedor 3', 'status' => 'Inativo', 'cnpj' => '11.111.111/0002-21', 'ddd' => '85', 'telefone' => '0000-0000'],
            

        ];

        echo  isset($fornecedores[0]['cnpj']) ? 'CNPJ existente' : 'Não existe mesmo';

        return view('app.fornecedores.index', compact('fornecedores'));
    }
}
