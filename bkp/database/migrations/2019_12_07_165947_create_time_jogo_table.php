<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTimeJogoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('time_jogo', function (Blueprint $table) {
            $table->bigIncrements('id');

            // $table->unsignedBigInteger('time_desafiado_id');
            // $table->foreign('time_desafiado_id')->references('id')->on('times')->onDelete('cascade');

            // $table->unsignedBigInteger('time_id');
            // $table->foreign('time_id')->references('id')->on('times')->onDelete('cascade');

            // $table->unsignedBigInteger('jogo_id');
            // $table->foreign('jogo_id')->references('id')->on('jogos')->onDelete('cascade');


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
        Schema::dropIfExists('time_jogo');
    }
}

