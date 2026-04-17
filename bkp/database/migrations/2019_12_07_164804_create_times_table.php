<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTimesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('times', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('rua_numero');
            $table->string('nome_foto')->default('default-capa.png');;
            $table->string('nome_capa')->default('default-capa.png');
            $table->text('historia')->nullable();
            $table->string('tatica',10);
            $table->integer('pontos')->default(0);

            $table->string('bairro');
            $table->integer('ano_fundacao');

            $table->unsignedBigInteger('state_id');
            $table->foreign('state_id')->references('id')->on('estados')->onDelete('cascade');

            $table->unsignedBigInteger('cidade_id');
            $table->foreign('cidade_id')->references('id')->on('cidades')->onDelete('cascade');

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->unsignedBigInteger('categoria_id')->default(9);
            $table->foreign('categoria_id')->references('id')->on('categorias')->onDelete('cascade');
            
            $table->unsignedBigInteger('modalidade_id')->default(1);
            $table->foreign('modalidade_id')->references('id')->on('modalidades')->onDelete('cascade');
            
            $table->timestamps();
        });

        DB::statement('ALTER TABLE times ADD FULLTEXT(name)');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('times');
    }
}
