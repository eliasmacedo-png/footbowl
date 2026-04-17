<?php

use App\Comment;
use Illuminate\Database\Seeder;

class CommentsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Comment::create([
            'id'            =>  1,
            'descricao'     =>  'Lorem ipsum sit dolor amet 1',
            'commented_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  1,
            'responsavel_id'=>  2
        ]);

        Comment::create([
            'id'            =>  2,
            'descricao'     =>  'Lorem ipsum sit dolor amet 2',
            'commented_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  1,
            'responsavel_id'=>  3
        ]);

        Comment::create([
            'id'            =>  3,
            'descricao'     =>  'Lorem ipsum sit dolor amet 3',
            'commented_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  1,
            'responsavel_id'=>  1
        ]);

        Comment::create([
            'id'            =>  4,
            'descricao'     =>  'Lorem ipsum sit dolor amet 4',
            'commented_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  2,
            'responsavel_id'=>  2
        ]);

        Comment::create([
            'id'            =>  5,
            'descricao'     =>  'Lorem ipsum sit dolor amet 5',
            'commented_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  2,
            'responsavel_id'=>  3
        ]);

        Comment::create([
            'id'            =>  6,
            'descricao'     =>  'Lorem ipsum sit dolor amet 6',
            'commented_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  2,
            'responsavel_id'=>  1
        ]);

        Comment::create([
            'id'            =>  7,
            'descricao'     =>  'Lorem ipsum sit dolor amet 7',
            'commented_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  3,
            'responsavel_id'=>  2
        ]);

        Comment::create([
            'id'            =>  8,
            'descricao'     =>  'Lorem ipsum sit dolor amet 8',
            'commented_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  3,
            'responsavel_id'=>  3
        ]);

        Comment::create([
            'id'            =>  9,
            'descricao'     =>  'Lorem ipsum sit dolor amet 9',
            'commented_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  3,
            'responsavel_id'=>  1
        ]);

        Comment::create([
            'id'            =>  10,
            'descricao'     =>  'Lorem ipsum sit dolor amet 10',
            'commented_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  4,
            'responsavel_id'=>  2
        ]);

        Comment::create([
            'id'            =>  11,
            'descricao'     =>  'Lorem ipsum sit dolor amet 11',
            'commented_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  4,
            'responsavel_id'=>  3
        ]);

        Comment::create([
            'id'            =>  12,
            'descricao'     =>  'Lorem ipsum sit dolor amet 12',
            'commented_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  4,
            'responsavel_id'=>  2
        ]);

        Comment::create([
            'id'            =>  13,
            'descricao'     =>  'Lorem ipsum sit dolor amet 13',
            'commented_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  5,
            'responsavel_id'=>  1
        ]);

        Comment::create([
            'id'            =>  14,
            'descricao'     =>  'Lorem ipsum sit dolor amet 14',
            'commented_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  5,
            'responsavel_id'=>  3
        ]);

        Comment::create([
            'id'            =>  15,
            'descricao'     =>  'Lorem ipsum sit dolor amet 15',
            'commented_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  5,
            'responsavel_id'=>  1
        ]);

        Comment::create([
            'id'            =>  16,
            'descricao'     =>  'Lorem ipsum sit dolor amet 16',
            'commented_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  6,
            'responsavel_id'=>  2
        ]);

        Comment::create([
            'id'            =>  17,
            'descricao'     =>  'Lorem ipsum sit dolor amet 17',
            'commented_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  6,
            'responsavel_id'=>  3
        ]);

        Comment::create([
            'id'            =>  18,
            'descricao'     =>  'Lorem ipsum sit dolor amet 18',
            'commented_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  6,
            'responsavel_id'=>  1
        ]);

    }
}
