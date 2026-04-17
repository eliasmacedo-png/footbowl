<?php

use App\Multimidia;
use Illuminate\Database\Seeder;

class MultimidiasTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Multimidia::create([
            'id'            =>  1,
            'tipo'          =>  'foto',
            'nome_arquivo'  =>  'primeiro-gol.png',
            'jogo_id'       =>  null,
            'post_id'       => 1
        ]);

        Multimidia::create([
            'id'            =>  2,
            'tipo'          =>  'video',
            'nome_arquivo'  =>  'primeiro-gol.mp4',
            'jogo_id'       =>  null,
            'post_id'       => 3
        ]);

        Multimidia::create([
            'id'            =>  3,
            'tipo'          =>  'foto',
            'nome_arquivo'  =>  'primeiro-gol.png',
            'jogo_id'       =>  null,
            'post_id'       => 4
        ]);

        Multimidia::create([
            'id'            =>  4,
            'tipo'          =>  'foto',
            'nome_arquivo'  =>  'segundo-gol.png',
            'jogo_id'       =>  null,
            'post_id'       => 4
        ]);

        Multimidia::create([
            'id'            =>  5,
            'tipo'          =>  'video',
            'nome_arquivo'  =>  'primeiro-gol.mp4',
            'jogo_id'       =>  1,
            'post_id'       => null
        ]);
    }
}
