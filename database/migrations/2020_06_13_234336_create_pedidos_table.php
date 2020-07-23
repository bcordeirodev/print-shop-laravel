<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePedidosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('usuario_id');
            $table->bigInteger('candidato_id');
            $table->smallInteger('uf_id');
            $table->smallInteger('situacao_id');
            $table->datetime('data_solicitacao');
            $table->datetime('ultimo_andamento');
            $table->decimal('valor_total', 7, 2);
            $table->string('observacao');
            $table->datetime('data_declaracao_tse')->default(false);
            $table->enum('tipo', ['T', 'P']);

            $table->foreign('usuario_id')->references('id')->on('usuarios');
            $table->foreign('candidato_id')->references('id')->on('candidatos');
            $table->foreign('uf_id')->references('id')->on('ufs');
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
        Schema::dropIfExists('pedidos');
    }
}
