<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->smallInteger('usuario_id');
            $table->smallInteger('uf_id');
            $table->smallInteger('cidade_id');
            $table->smallInteger('perfil_id');
            $table->string('nome');
            $table->string('email')->unique();
            $table->string('cpf');
            $table->string('titulo_eleitor');
            $table->string('telefone');
            $table->enum('nivel_acesso', ['n', 'e', 'm']);
            $table->decimal('cota_disponivel_grafica', 8, 2);
            $table->decimal('cota_disponivel_transferencia', 8, 2);
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();

            $table->foreign('uf_id')->references('id')->on('ufs');
            $table->foreign('cidade_id')->references('id')->on('cidades');
            $table->foreign('perfil_id')->references('id')->on('perfils');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
