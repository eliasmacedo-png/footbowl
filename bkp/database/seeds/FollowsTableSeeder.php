<?php

use App\Follow;
use Illuminate\Database\Seeder;

class FollowsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Follow::create([
            'id'            =>  1,
            'seguidor_id'   =>  2,
            'seguido_id'    =>  1
        ]);

        Follow::create([
            'id'            =>  2,
            'seguidor_id'   =>  3,
            'seguido_id'    =>  1
        ]);

        Follow::create([
            'id'            =>  3,
            'seguidor_id'   =>  4,
            'seguido_id'    =>  1
        ]);

        Follow::create([
            'id'            =>  4,
            'seguidor_id'   =>  5,
            'seguido_id'    =>  1
        ]);

        Follow::create([
            'id'            =>  5,
            'seguidor_id'   =>  6,
            'seguido_id'    =>  1
        ]);
            // user 4
        Follow::create([
            'id'            =>  6,
            'seguidor_id'   =>  5,
            'seguido_id'    =>  4
        ]);

        Follow::create([
            'id'            =>  7,
            'seguidor_id'   =>  6,
            'seguido_id'    =>  4
        ]);

        Follow::create([
            'id'            =>  8,
            'seguidor_id'   =>  7,
            'seguido_id'    =>  4
        ]);

        Follow::create([
            'id'            =>  9,
            'seguidor_id'   =>  8,
            'seguido_id'    =>  4
        ]);

        Follow::create([
            'id'            =>  10,
            'seguidor_id'   =>  9,
            'seguido_id'    =>  4
        ]);
            // user 12
        Follow::create([
            'id'            =>  11,
            'seguidor_id'   =>  13,
            'seguido_id'    =>  12
        ]);

        Follow::create([
            'id'            =>  12,
            'seguidor_id'   =>  14,
            'seguido_id'    =>  12
        ]);

        Follow::create([
            'id'            =>  13,
            'seguidor_id'   =>  15,
            'seguido_id'    =>  12
        ]);

        Follow::create([
            'id'            =>  14,
            'seguidor_id'   =>  16,
            'seguido_id'    =>  12
        ]);

        Follow::create([
            'id'            =>  15,
            'seguidor_id'   =>  17,
            'seguido_id'    =>  12
        ]);
            // 1 segue 5
        Follow::create([
            'id'            =>  16,
            'seguidor_id'   =>  1,
            'seguido_id'    =>  2
        ]);

        Follow::create([
            'id'            =>  17,
            'seguidor_id'   =>  1,
            'seguido_id'    =>  3
        ]);

        Follow::create([
            'id'            =>  18,
            'seguidor_id'   =>  1,
            'seguido_id'    =>  4
        ]);

        Follow::create([
            'id'            =>  19,
            'seguidor_id'   =>  1,
            'seguido_id'    =>  5
        ]);

        Follow::create([
            'id'            =>  20,
            'seguidor_id'   =>  1,
            'seguido_id'    =>  6
        ]);
            // 4 segue 5
        Follow::create([
            'id'            =>  21,
            'seguidor_id'   =>  4,
            'seguido_id'    =>  5
        ]);

        Follow::create([
            'id'            =>  22,
            'seguidor_id'   =>  4,
            'seguido_id'    =>  6
        ]);

        Follow::create([
            'id'            =>  23,
            'seguidor_id'   =>  4,
            'seguido_id'    =>  7
        ]);

        Follow::create([
            'id'            =>  24,
            'seguidor_id'   =>  4,
            'seguido_id'    =>  8
        ]);

        Follow::create([
            'id'            =>  25,
            'seguidor_id'   =>  4,
            'seguido_id'    =>  9
        ]);
            // 12 segue 5
        Follow::create([
            'id'            =>  26,
            'seguidor_id'   =>  12,
            'seguido_id'    =>  13
        ]);

        Follow::create([
            'id'            =>  27,
            'seguidor_id'   =>  12,
            'seguido_id'    =>  14
        ]);

        Follow::create([
            'id'            =>  28,
            'seguidor_id'   =>  12,
            'seguido_id'    =>  15
        ]);

        Follow::create([
            'id'            =>  29,
            'seguidor_id'   =>  12,
            'seguido_id'    =>  16
        ]);

        Follow::create([
            'id'            =>  30,
            'seguidor_id'   =>  12,
            'seguido_id'    =>  17
        ]);
    }
}
