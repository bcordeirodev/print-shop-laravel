<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUfsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ufs', function (Blueprint $table) {
            $table->id();
            $table->string('cod_ibge_uf');
            $table->string('sigla');
            $table->string('nome');
            $table->string('capital');
            $table->string('regiao');
            $table->string('faixa_inicio_1');
            $table->string('faixa_fim_1');
            $table->string('faixa_inicio_2');
            $table->string('faixa_fim_2');
            $table->string('latitude');
            $table->string('longitude');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ufs');
    }
}
