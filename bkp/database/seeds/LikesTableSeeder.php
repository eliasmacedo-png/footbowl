<?php

use App\Like;
use Illuminate\Database\Seeder;

class LikesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Like::create([
            'id'            =>  1,
            'liked_at'      =>  '2020-03-01 16:00:00',
            'post_id'       =>  1,
            'responsavel_id'=>  2
        ]);

        Like::create([
            'id'            =>  2,
            'liked_at'      =>  '2020-03-01 16:00:00',
            'post_id'       =>  1,
            'responsavel_id'=>  3
        ]);

        Like::create([
            'id'            =>  3,
            'liked_at'      =>  '2020-03-01 16:00:00',
            'post_id'       =>  1,
            'responsavel_id'=>  4
        ]);

        Like::create([
            'id'            =>  4,
            'liked_at'      =>  '2020-03-01 16:00:00',
            'post_id'       =>  2,
            'responsavel_id'=>  5
        ]);

        Like::create([
            'id'            =>  5,
            'liked_at'      =>  '2020-03-01 16:00:00',
            'post_id'       =>  2,
            'responsavel_id'=>  6
        ]);

        Like::create([
            'id'            =>  6,
            'liked_at'      =>  '2020-03-01 16:00:00',
            'post_id'       =>  2,
            'responsavel_id'=>  7
        ]);

        Like::create([
            'id'            =>  7,
            'liked_at'      =>  '2020-03-01 16:00:00',
            'post_id'       =>  3,
            'responsavel_id'=>  5
        ]);

        Like::create([
            'id'            =>  8,
            'liked_at'      =>  '2020-03-01 16:00:00',
            'post_id'       =>  3,
            'responsavel_id'=>  6
        ]);

        Like::create([
            'id'            =>  9,
            'liked_at'      =>  '2020-03-01 16:00:00',
            'post_id'       =>  3,
            'responsavel_id'=>  7
        ]);

        Like::create([
            'id'            =>  10,
            'liked_at'      =>  '2020-03-01 16:00:00',
            'post_id'       =>  4,
            'responsavel_id'=>  8
        ]);

        Like::create([
            'id'            =>  11,
            'liked_at'      =>  '2020-03-01 16:00:00',
            'post_id'       =>  4,
            'responsavel_id'=>  9
        ]);

        Like::create([
            'id'            =>  12,
            'liked_at'      =>  '2020-03-01 16:00:00',
            'post_id'       =>  4,
            'responsavel_id'=>  10
        ]);

        Like::create([
            'id'            =>  13,
            'liked_at'      =>  '2020-03-01 16:00:00',
            'post_id'       =>  5,
            'responsavel_id'=>  13
        ]);

        Like::create([
            'id'            =>  14,
            'liked_at'      =>  '2020-03-01 16:00:00',
            'post_id'       =>  5,
            'responsavel_id'=>  14
        ]);

        Like::create([
            'id'            =>  15,
            'liked_at'      =>  '2020-03-01 16:00:00',
            'post_id'       =>  5,
            'responsavel_id'=>  15
        ]);

        Like::create([
            'id'            =>  16,
            'liked_at'      =>  '2020-03-01 16:00:00',
            'post_id'       =>  6,
            'responsavel_id'=>  16
        ]);

        Like::create([
            'id'            =>  17,
            'liked_at'      =>  '2020-03-01 16:00:00',
            'post_id'       =>  6,
            'responsavel_id'=>  17
        ]);

        Like::create([
            'id'            =>  18,
            'liked_at'      =>  '2020-03-01 16:00:00',
            'post_id'       =>  6,
            'responsavel_id'=>  18
        ]);
    }
}
