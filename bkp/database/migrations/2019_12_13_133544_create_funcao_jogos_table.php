<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFuncaoJogosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('funcao_jogos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('funcao');
            
            $table->unsignedBigInteger('time_jogo_id');
            $table->foreign('time_jogo_id')->references('id')->on('time_jogo')->onDelete('cascade');

            $table->unsignedBigInteger('time_jogador_id');
            $table->foreign('time_jogador_id')->references('id')->on('time_jogador')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('funcao_jogos');
    }
}
