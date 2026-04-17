<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateTorneiosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('torneios', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nome')->unique();
            $table->string('formato');
            $table->string('descricao')->nullable();
            $table->integer('qtd_times');
            $table->string('status')->default('pretorneio');
            $table->string('fase')->nullable();
            $table->string('nome_foto')->nullable();

            $table->string('bairro');

            $table->unsignedBigInteger('state_id');
            $table->foreign('state_id')->references('id')->on('estados')->onDelete('cascade');

            $table->unsignedBigInteger('cidade_id');
            $table->foreign('cidade_id')->references('id')->on('cidades')->onDelete('cascade');

            /*
            $table->string('nome_brasao');
            $table->float('valor_entrada');
            $table->string('forma_pagamento');
            $table->string('dados_pagamento');
            $table->string('contato');
            $table->date('inicio_inscricoes');
            $table->date('fim_inscricoes');
            $table->text('dias_jogo');
            */

            $table->unsignedBigInteger('modalidade_id');
            $table->foreign('modalidade_id')->references('id')->on('modalidades')->onDelete('cascade');

            $table->unsignedBigInteger('categoria_id');
            $table->foreign('categoria_id')->references('id')->on('categorias')->onDelete('cascade');

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->timestamps();
        });

        DB::statement('ALTER TABLE torneios ADD FULLTEXT(nome)');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('torneios');
    }
}
