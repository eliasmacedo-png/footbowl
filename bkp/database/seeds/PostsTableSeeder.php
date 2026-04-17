<?php

use App\Post;
use Illuminate\Database\Seeder;

class PostsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Post::create([
            'id'            =>  1,
            'descricao'     =>  '#TBT',
            'published_at'  =>  '2020-03-01 16:00:00', // minuto
            'responsavel_id'=>  1, // usuário
        ]);
        Post::create([
            'id'            =>  2,
            'descricao'     =>  'Jogo de hoje - top',
            'published_at'  =>  '2020-03-01 14:00:00', // hora
            'responsavel_id'=>  1,
        ]);
        Post::create([
            'id'            =>  3,
            'descricao'     =>  'Pai Meteli o Goli',
            'published_at'  =>  '2020-02-29 17:00:00', // dia
            'responsavel_id'=>  4,
        ]);
        Post::create([
            'id'            =>  4,
            'descricao'     =>  'Lá no ângulo',
            'published_at'  =>  '2020-02-14 17:00:00', // semana
            'responsavel_id'=>  4,
        ]);
        Post::create([
            'id'            =>  5,
            'descricao'     =>  'Nois é brabo',
            'published_at'  =>  '2020-01-05 17:00:00', // mês
            'responsavel_id'=>  12,
        ]);
        Post::create([
            'id'            =>  6,
            'descricao'     =>  'Pode levantar a plaquinha',
            'published_at'  =>  '2018-09-05 17:00:00', // ano
            'responsavel_id'=>  12,
        ]);
    }
}
