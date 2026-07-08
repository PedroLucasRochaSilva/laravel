<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClientesController extends Controller
{
    public function index()
    {
        $clientes = [
            ['nome' => 'Cliente 1', 'email' => 'cliente1@email.com', 'telefone' => '(11) 99999-0001'],
            ['nome' => 'Cliente 2', 'email' => 'cliente2@email.com', 'telefone' => '(11) 99999-0002'],
            ['nome' => 'Cliente 3', 'email' => 'cliente3@email.com', 'telefone' => '(11) 99999-0003'],
        ];

        return view('app.clientes.index', compact('clientes'));
    }
}
