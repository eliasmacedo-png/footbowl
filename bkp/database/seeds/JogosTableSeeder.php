<?php

use App\Jogo;
use Illuminate\Database\Seeder;

class JogosTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Jogo::create([
            'id'                =>  1,
            'data'              =>  '2019-12-15',
            'horario'           =>  '20:00:00',
            'time_desafiado_id' =>  1,
            'time_id'           =>  2,
            'time_gols'         =>  1,
            'time_desafiado_gols' =>  3,
            'resultado'         => 'Derrota',
            'campo_id'          =>  1,
            'torneio_id'        =>  1
        ]);
        Jogo::create([
            'id'                =>  2,
            'data'              =>  '2019-02-15',
            'horario'           =>  '20:00:00',
            'time_desafiado_id' =>  2,
            'time_id'           =>  1,
            'time_gols'         =>  2,
            'time_desafiado_gols' =>  1,
            'resultado'         => 'Vitoria',
            'campo_id'          =>  1,
            'torneio_id'        =>  1
        ]);
        Jogo::create([
            'id'                =>  3,
            'data'              =>  '2020-04-03',
            'horario'           =>  '15:00:00',
            'time_desafiado_id' =>  1,
            'time_id'           =>  2,
            'time_gols'         =>  1,
            'time_desafiado_gols' =>  1,
            'resultado'         => 'Empate',
            'campo_id'          =>  1,
            'torneio_id'        =>  1
        ]);
        Jogo::create([
            'id'                =>  4,
            'data'              =>  '2020-04-15',
            'horario'           =>  '10:00:00',
            'time_desafiado_id' =>  1,
            'time_id'           =>  2,
            'campo_id'          =>  1,
            'torneio_id'        =>  1
        ]);
    }
}
