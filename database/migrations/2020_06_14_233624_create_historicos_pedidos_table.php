<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHistoricosPedidosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('historicos_pedidos', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('usuario_id');
            $table->bigInteger('pedido_id');
            $table->bigInteger('situacao_id');
            $table->datetime('data');
            $table->string('descricao');

            $table->foreign('usuario_id')->references('id')->on('usuarios');
            $table->foreign('pedido_id')->references('id')->on('pedidos');
            $table->foreign('situacao_id')->references('id')->on('situacaos');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('historicos_pedidos');
    }
}
