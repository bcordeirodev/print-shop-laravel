<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePedidosTransferenciasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pedidos_transferencias', function (Blueprint $table) {
            $table->id();
            $table->integer('file_recibo_nao_assinado_id')->nullable();
            $table->integer('file_recibo_assinado_id')->nullable();
            $table->integer('finalizador_id')->nullable();
            $table->integer('pedido_id');
            $table->decimal('valor', 10, 2);
            $table->tinyInteger('aprovado')->default(1);
            $table->dateTime('data_finalizacao')->nullable();
            $table->string('observacao')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pedidos_transferencias');
    }
}
