<?php


use App\Models\User;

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
Route::prefix('login')->group(function ()
{
    Route::get('/', 'LoginController@index')->name('login');
    Route::post('/entrar', 'LoginController@authenticate')->name('login.entrar');
});

Route::prefix('pedido')->group(function ()
{
    Route::get('/acompanhar/{id}', 'PedidoController@follow')->name('pedido.acompanhar');
});

Route::group(['middleware' => ['auth']], function()
{
    Route::prefix('usuario')->group(function ()
    {
        Route::get('/', 'UsuarioController@index')->name('usuario.index');
        Route::get('/novo', 'UsuarioController@create')->name('usuario.novo');
        Route::get('/editar/{id}', 'UsuarioController@edit')->name('usuario.editar');
        Route::get('/historico/{id}', 'UsuarioController@history')->name('usuario.historico');

        Route::get('/listar', 'UsuarioController@listar')->name('usuario.listar');
        Route::get('/filtrar', 'UsuarioController@filterTables')->name('usuario.filtrar');
        Route::get('/carregar-filtro', 'UsuarioController@carregarFiltro')->name('usuario.carregarFiltro');
        Route::post('/salvar', 'UsuarioController@save')->name('usuario.salvar');
        Route::post('/atualizar', 'UsuarioController@update')->name('usuario.atualizar');
    });

    Route::prefix('pedido')->group(function ()
    {
        Route::get('/', 'PeddidoController@index')->name('pedido.index');
        Route::get('/novo', 'PedidoController@new')->name('pedido.novo');
        Route::get('/pendentes', 'PedidoController@pendings')->name('pedido.pendentes');
        Route::get('/callcenter/{id}', 'PedidoController@approveCallCenter')->name('pedido.aprovacaoCallcenter');
        Route::get('/imprimir-materiais', 'PedidoController@printMateriais')->name('pedido.imprimirMateriais');
        Route::get('/entrada-expedicao', 'PedidoController@receiveExpedition')->name('pedido.entradaExpedicao');
        Route::get('/finalizar', 'PedidoController@finalizeDemand')->name('pedido.finalizar');

        Route::post('/salvar', 'PedidoController@save')->name('pedido.salvar');
        Route::post('/solicitar-transferencia', 'PedidoController@saveTransfer')->name('pedido.solicitarTransferencia');
        Route::post('/atualizar-callcenter', 'PedidoController@updateCallcenter')->name('pedido.atualizarCallcenter');
        Route::get('/listar-pendentes', 'PedidoController@listarPendentes')->name('pedido.listarPendentes');
        Route::get('/listar-materiais', 'PedidoController@listarMateriais')->name('pedido.listarMateriais');
        Route::get('/listar-materiais-expedicao', 'PedidoController@listarMateriaisExpedicao')->name('pedido.listarMateriaisExpedicao');
        Route::get('/listar-pedidos-expedicao', 'PedidoController@listarPedidosExpedicao')->name('pedido.listarPedidosExpedicao');
        Route::get('/enviar-impressao/{id}', 'PedidoController@enviarImpressao')->name('pedido.enviarImpressao');
        Route::get('/finalizar-material/{id}', 'PedidoController@finalizarMaterial')->name('pedido.finalizarMaterial');
        Route::get('/finalizar-pedido/{id}', 'PedidoController@finalizarPedido')->name('pedido.finalizarPedido');
        Route::post('/reprovar-material', 'PedidoController@reproveMaterial')->name('pedido.reprovarMaterial');
        Route::post('/alterar-arquivo', 'PedidoController@changeFile')->name('pedido.alterarArquivo');
        Route::get('/alterar-grafica/{demandMaterialId}/{graficaId}', 'PedidoController@alterarGrafica')->name('pedido.alterarGrafica');
        Route::get('/disponibizar-material/{id}', 'PedidoController@disponibilizarMaterial')->name('pedido.disponibizarMaterial');
        Route::post('/upload', 'PedidoController@uploadFile')->name('pedido.uploadFile');
    });

    Route::prefix('financeiro')->group(function ()
    {
        Route::get('/', 'FinanceiroController@index')->name('financeiro.index');
        Route::get('/avaliar/{id}', 'FinanceiroController@approve')->name('financeiro.avaliar');
        Route::get('/listar-pendentes', 'FinanceiroController@listarPendentes')->name('financeiro.listarPendentes');
        Route::post('/aprovar', 'FinanceiroController@aprovar')->name('financeiro.aprovar');
    });

    Route::prefix('contabilidade')->group(function ()
    {
        Route::get('/', 'ContabilidadeController@index')->name('contabilidade.index');
        Route::get('/avaliar/{id}', 'ContabilidadeController@approve')->name('contabilidade.avaliar');
        Route::get('/listar-pendentes', 'ContabilidadeController@listarPendentes')->name('contabilidade.listarPendentes');
        Route::post('/declarar', 'ContabilidadeController@declarar')->name('contabilidade.declarar');
    });

    Route::get('/', function(){
    });
});


