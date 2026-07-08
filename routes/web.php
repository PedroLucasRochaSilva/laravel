<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', "App\Http\Controllers\PrincipalController@principal")->name('site.principal');
Route::get('/sobrenos', "App\Http\Controllers\SobreNosController@sobrenos")->name('site.sobrenos');
Route::get('/contato', "App\Http\Controllers\ContatoController@contato")->name('site.contato');
Route::get('/login', "App\Http\Controllers\LoginController@login")->name('site.login');

Route::prefix('app')->group(function () {
    Route::get('/clientes', "App\Http\Controllers\ClientesController@index")->name('site.clientes');
    Route::get('/fornecedores', "App\Http\Controllers\FornecedoresController@index")->name('site.fornecedores');
    Route::get('/produtos', "App\Http\Controllers\ProdutosController@index")->name('site.produtos');
});

Route::fallback(function () {
    return 'A rota acessada nao existe. <a href="' . route('site.principal') . '">Clique aqui</a> para ir para a pagina inicial.';
});



