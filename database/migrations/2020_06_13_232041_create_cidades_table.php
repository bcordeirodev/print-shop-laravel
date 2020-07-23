<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCidadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cidades', function (Blueprint $table) {
            $table->id();
            $table->smallInteger('uf_id');
            $table->string('tipo');
            $table->string('nome');
            $table->string('cep');
            $table->string('faixa_inicio_um');
            $table->string('faixa_fim_um');
            $table->string('faixa_inicio_dois');
            $table->string('faixa_fim_dois');
            $table->string('ibge');
            $table->string('ddd');
            $table->string('populacao_atual');
            $table->string('area_km');
            $table->string('densidade');
            $table->string('gentilico');
            $table->string('prefeito');
            $table->string('distancia_capital');
            $table->string('tempo_percurso');
            $table->string('latitude');
            $table->string('longitude');

            $table->foreign('uf_id')->references('id')->on('ufs');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cidades');
    }
}
