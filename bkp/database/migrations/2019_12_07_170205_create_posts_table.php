<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nome_arquivo')->nullable();
            $table->string('descricao')->nullable();
            $table->dateTime('published_at');
            $table->boolean('isShared')->default(false);
            
            $table->unsignedBigInteger('jogo_id')->nullable();
            $table->foreign('jogo_id')->references('id')->on('jogos')->onDelete('cascade');

            $table->unsignedBigInteger('responsavel_id');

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
        Schema::dropIfExists('posts');
    }
}
