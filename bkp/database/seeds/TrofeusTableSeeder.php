<?php

use App\Trofeu;
use Illuminate\Database\Seeder;

class TrofeusTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Trofeu::create([
            'id'        =>  1,
            'name'      =>  'UEFA - Futebol de campo',
            'ano'       =>  2019,
            'time_id'   =>  1,
            'torneio_id'   =>  5
        ]);

        Trofeu::create([
            'id'        =>  2,
            'name'      =>  'Liga BBVA - Futsal',
            'ano'       =>  2019,
            'time_id'   =>  3,
            'torneio_id'   =>  3
        ]);

        Trofeu::create([
            'id'        =>  3,
            'name'      =>  'Copa Planeta Gol - Futebol de areia',
            'ano'       =>  2020,
            'time_id'   =>  5,
            'torneio_id'   =>  4
        ]);
    }
}
