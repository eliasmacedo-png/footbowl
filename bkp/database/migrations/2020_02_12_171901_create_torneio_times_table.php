<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTorneioTimesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('torneio_times', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('status')->default('aberto');
            $table->integer('pontos')->nullable();
            $table->integer('gol_feitos')->nullable();
            $table->integer('gol_sofridos')->nullable();
            $table->string('grupo')->nullable();

            $table->unsignedBigInteger('torneio_id');
            $table->foreign('torneio_id')->references('id')->on('torneios')->onDelete('cascade');

            $table->unsignedBigInteger('time_id');
            $table->foreign('time_id')->references('id')->on('times')->onDelete('cascade');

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
        Schema::dropIfExists('torneio_times');
    }
}
