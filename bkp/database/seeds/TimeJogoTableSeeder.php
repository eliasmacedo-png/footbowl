<?php

use App\TimeJogo;
use Illuminate\Database\Seeder;

class TimeJogoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TimeJogo::create([
            'id'                =>  1,
            'time_desafiado_id' =>  1,
            'time_id'           =>  2,
            'jogo_id'           =>  1
        ]);
        TimeJogo::create([
            'id'                =>  2,
            'time_desafiado_id' =>  2,
            'time_id'           =>  1,
            'jogo_id'           =>  2
        ]);
    }
} 