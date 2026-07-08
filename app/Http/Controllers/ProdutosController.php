<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdutosController extends Controller
{
    public function index()
    {
        $produtos = [
            ['nome' => 'Produto 1', 'descricao' => 'Produto para controle interno', 'preco' => 'R$ 100,00'],
            ['nome' => 'Produto 2', 'descricao' => 'Produto para gestao operacional', 'preco' => 'R$ 250,00'],
            ['nome' => 'Produto 3', 'descricao' => 'Produto para relatorios gerenciais', 'preco' => 'R$ 400,00'],
        ];

        return view('app.produtos.index', compact('produtos'));
    }
}
