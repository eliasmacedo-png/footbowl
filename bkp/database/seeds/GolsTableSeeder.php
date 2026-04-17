<?php

use App\Gol;
use Illuminate\Database\Seeder;

class GolsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Gol::create([
            'id'        =>  1,
            'tempo' =>  '25',
            'jogo_id'   =>  1,
            'user_id'=>  1,
            'time_id' => 1
        ]);

        Gol::create([
            'id'        =>  2,
            'tempo' =>  '45',
            'jogo_id'   =>  1,
            'user_id'=>  5,
            'time_id' => 1
        ]);

        Gol::create([
            'id'        =>  3,
            'tempo' =>  '55',
            'jogo_id'   =>  1,
            'user_id'=>  2,
            'time_id' => 1
        ]);

        Gol::create([
            'id'        =>  4,
            'tempo' =>  '65',
            'jogo_id'   =>  1,
            'user_id'=>  15,
            'time_id' => 2
        ]);

        Gol::create([
            'id'        =>  5,
            'tempo' =>  '45',
            'jogo_id'   =>  2,
            'user_id'=>  40,
            'time_id' => 2
        ]);

        Gol::create([
            'id'        =>  6,
            'tempo' =>  '55',
            'jogo_id'   =>  2,
            'user_id'=>  43,
            'time_id' => 1
        ]);

        Gol::create([
            'id'        =>  7,
            'tempo' =>  '25',
            'jogo_id'   =>  2,
            'user_id'=>  1,
            'time_id' => 1
        ]);

        Gol::create([
            'id'        =>  8,
            'tempo' =>  '45',
            'jogo_id'   =>  3,
            'user_id'=>  5,
            'time_id' => 1
        ]);

        Gol::create([
            'id'        =>  9,
            'tempo' =>  '55',
            'jogo_id'   =>  3,
            'user_id'=>  43,
            'time_id' => 2
        ]);
    }
} 
