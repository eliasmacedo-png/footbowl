<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJogosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jogos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('data')->nullable();
            $table->time('horario')->nullable();
            $table->string('resultado')->nullable();
            $table->string('time_gols')->nullable();
            $table->string('time_desafiado_gols')->nullable();
            $table->string('grupo')->nullable();

            $table->unsignedBigInteger('time_desafiado_id');
            $table->foreign('time_desafiado_id')->references('id')->on('times')->onDelete('cascade');

            $table->unsignedBigInteger('time_id');
            $table->foreign('time_id')->references('id')->on('times')->onDelete('cascade');

            $table->unsignedBigInteger('campo_id')->nullable();
            $table->foreign('campo_id')->references('id')->on('campos')->onDelete('cascade');

            $table->unsignedBigInteger('torneio_id')->nullable();
            $table->foreign('torneio_id')->references('id')->on('torneios')->onDelete('cascade');

            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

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
        Schema::dropIfExists('jogos');
    }
}
