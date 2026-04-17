<?php

use App\Cartao;
use Illuminate\Database\Seeder;

class CartaosTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Cartao::create([
            'id'        =>  1,
            'tipo'      =>  'Amarelo',
            'tempo'     =>  '47',
            'jogo_id'   =>  1,
            'user_id'   =>  6,
            'time_id'   =>  1,
        ]);
    }
} 
