<?php

use App\Share;
use Illuminate\Database\Seeder;

class SharesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Share::create([
            'id'            =>  1,
            'shared_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  1,
            'responsavel_id'=>  2
        ]);

        Share::create([
            'id'            =>  2,
            'shared_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  1,
            'responsavel_id'=>  3
        ]);

        Share::create([
            'id'            =>  3,
            'shared_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  1,
            'responsavel_id'=>  4
        ]);

        Share::create([
            'id'            =>  4,
            'shared_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  2,
            'responsavel_id'=>  5
        ]);

        Share::create([
            'id'            =>  5,
            'shared_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  2,
            'responsavel_id'=>  6
        ]);

        Share::create([
            'id'            =>  6,
            'shared_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  2,
            'responsavel_id'=>  7
        ]);

        Share::create([
            'id'            =>  7,
            'shared_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  3,
            'responsavel_id'=>  5
        ]);

        Share::create([
            'id'            =>  8,
            'shared_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  3,
            'responsavel_id'=>  6
        ]);

        Share::create([
            'id'            =>  9,
            'shared_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  3,
            'responsavel_id'=>  7
        ]);

        Share::create([
            'id'            =>  10,
            'shared_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  4,
            'responsavel_id'=>  8
        ]);

        Share::create([
            'id'            =>  11,
            'shared_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  4,
            'responsavel_id'=>  9
        ]);

        Share::create([
            'id'            =>  12,
            'shared_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  4,
            'responsavel_id'=>  10
        ]);

        Share::create([
            'id'            =>  13,
            'shared_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  5,
            'responsavel_id'=>  13
        ]);

        Share::create([
            'id'            =>  14,
            'shared_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  5,
            'responsavel_id'=>  14
        ]);

        Share::create([
            'id'            =>  15,
            'shared_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  5,
            'responsavel_id'=>  15
        ]);

        Share::create([
            'id'            =>  16,
            'shared_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  6,
            'responsavel_id'=>  16
        ]);

        Share::create([
            'id'            =>  17,
            'shared_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  6,
            'responsavel_id'=>  17
        ]);

        Share::create([
            'id'            =>  18,
            'shared_at'  =>  '2020-03-01 16:00:00',
            'post_id'       =>  6,
            'responsavel_id'=>  18
        ]);
    }
}
