<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePedidosMaterialsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pedidos_materials', function (Blueprint $table) {
            $table->id();
            $table->integer('file_material_id')->nullable();
            $table->integer('file_recibo_id')->nullable();
            $table->integer('material_id');
            $table->integer('finalizador_id')->nullable();
            $table->integer('pedido_id');
            $table->integer('grafica_id');
            $table->integer('quantidade');
            $table->decimal('valor_total', 7, 2);
            $table->tinyInteger('aprovado')->default(1);
            $table->tinyInteger('imprimindo')->default(0);
            $table->tinyInteger('recebido_expedicao')->default(0);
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
        Schema::dropIfExists('pedidos_materials');
    }
}
