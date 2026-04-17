<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
            $table->bigIncrements('id');

            // Atributos de usuario
            $table->string('name');
            $table->string('username')->unique()->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('tipo')->default('user');
            $table->string('nome_foto')->default('default-user.png');;

            $table->timestamp('last_login')->useCurrent();

            $table->unsignedBigInteger('state_id')->nullable();
            $table->foreign('state_id')->references('id')->on('estados')->onDelete('cascade');

            $table->unsignedBigInteger('cidade_id')->nullable();
            $table->foreign('cidade_id')->references('id')->on('cidades')->onDelete('cascade');
            
            // Atributos de jogador
            $table->boolean('isjogador')->default(false);
            $table->string('posicao')->nullable();
            $table->integer('idade')->nullable();
            $table->integer('altura')->nullable();
            $table->decimal('peso', 4, 2)->nullable();
            $table->integer('qtde_jogos')->default(0);
            
            // Usuario fantasma pra time e torneio
            $table->integer('time_id')->nullable();
            $table->integer('torneio_id')->nullable();

            $table->rememberToken();
            $table->timestamps();
        });

        DB::statement('ALTER TABLE users ADD FULLTEXT(name)');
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
