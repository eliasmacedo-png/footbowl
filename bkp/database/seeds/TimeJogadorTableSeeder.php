<?php

use App\TimeJogador;
use Illuminate\Database\Seeder;

class TimeJogadorTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TimeJogador::create([
            'id'        =>  1,
            'funcao'    =>  'atacante1',
            'status'    =>  1, // titular - 2 reserva - 3 aposentado - 4 transferido 
            'numero'    =>  10, // camisa
            'nome_foto' =>  'jog-1.jpg',
            'time_id'   =>  1,
            'user_id'   =>  4
        ]);

        TimeJogador::create([
            'id'        =>  2,
            'funcao'    =>  'meiaUp1',
            'status'    =>  1,
            'numero'    =>  9,
            'nome_foto' =>  'jog-2.jpg',
            'time_id'   =>  1,
            'user_id'   =>  5
        ]);

        TimeJogador::create([
            'id'        =>  3,
            'funcao'    =>  'meiaUp2',
            'status'    =>  1,
            'numero'    =>  8,
            'nome_foto' =>  'jog-3.jpg',
            'time_id'   =>  1,
            'user_id'   =>  6
        ]);

        TimeJogador::create([
            'id'        =>  4,
            'funcao'    =>  'meiaDown1',
            'status'    =>  1,
            'numero'    =>  7,
            'nome_foto' =>  'jog-4.jpg',
            'time_id'   =>  1,
            'user_id'   =>  7
        ]);

        TimeJogador::create([
            'id'        =>  5,
            'funcao'    =>  'meiaDown2',
            'status'    =>  1,
            'numero'    =>  6,
            'nome_foto' =>  'jog-5.jpg',
            'time_id'   =>  1,
            'user_id'   =>  8
        ]);

        TimeJogador::create([
            'id'        =>  6,
            'funcao'    =>  'meiaDown3',
            'status'    =>  1,
            'numero'    =>  5,
            'nome_foto' =>  'jog-6.jpg',
            'time_id'   =>  1,
            'user_id'   =>  9
        ]);

        TimeJogador::create([
            'id'        =>  7,
            'funcao'    =>  'zagueiro1',
            'status'    =>  1,
            'numero'    =>  4,
            'nome_foto' =>  'jog-1.jpg',
            'time_id'   =>  1,
            'user_id'   =>  10
        ]);

        TimeJogador::create([
            'id'        =>  8,
            'funcao'    =>  'zagueiro2',
            'status'    =>  1,
            'numero'    =>  3,
            'nome_foto' =>  'jog-8.jpg',
            'time_id'   =>  1,
            'user_id'   =>  11
        ]);

        TimeJogador::create([
            'id'        =>  9,
            'funcao'    =>  'zagueiro3',
            'status'    =>  1,
            'numero'    =>  2,
            'nome_foto' =>  'jog-9.jpg',
            'time_id'   =>  1,
            'user_id'   =>  12
        ]);

        TimeJogador::create([
            'id'        =>  10,
            'funcao'    =>  'zagueiro4',
            'status'    =>  1,
            'numero'    =>  11,
            'nome_foto' =>  'jog-10.jpg',
            'time_id'   =>  1,
            'user_id'   =>  13
        ]);

        TimeJogador::create([
            'id'        =>  11,
            'funcao'    =>  'goleiro',
            'status'    =>  1,
            'numero'    =>  1,
            'nome_foto' =>  'jog-11.jpg',
            'time_id'   =>  1,
            'user_id'   =>  14
        ]);

        TimeJogador::create([
            'id'        =>  12,
            'funcao'    =>  'atacante1',
            'status'    =>  2,
            'numero'    =>  12,
            'nome_foto' =>  'jog-12.jpg',
            'time_id'   =>  1,
            'user_id'   =>  15 // reserva
        ]);

        TimeJogador::create([
            'id'        =>  13,
            'funcao'    =>  'atacante2',
            'status'    =>  1,
            'numero'    =>  12,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  2,
            'user_id'   =>  16
        ]);

        TimeJogador::create([
            'id'        =>  14,
            'funcao'    =>  'atacante3',
            'status'    =>  1,
            'numero'    =>  11,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  2,
            'user_id'   =>  17
        ]);

        TimeJogador::create([
            'id'        =>  15,
            'funcao'    =>  'meia1',
            'status'    =>  1,
            'numero'    =>  10,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  2,
            'user_id'   =>  18
        ]);

        TimeJogador::create([
            'id'        =>  16,
            'funcao'    =>  'meia2',
            'status'    =>  1,
            'numero'    =>  9,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  2,
            'user_id'   =>  19
        ]);

        TimeJogador::create([
            'id'        =>  17,
            'funcao'    =>  'meia3',
            'status'    =>  1,
            'numero'    =>  8,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  2,
            'user_id'   =>  20
        ]);

        TimeJogador::create([
            'id'        =>  18,
            'funcao'    =>  'atacante1',
            'status'    =>  1,
            'numero'    =>  7,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  2,
            'user_id'   =>  21
        ]);

        TimeJogador::create([
            'id'        =>  19,
            'funcao'    =>  'zagueiro2',
            'status'    =>  1,
            'numero'    =>  6,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  2,
            'user_id'   =>  22
        ]);

        TimeJogador::create([
            'id'        =>  20,
            'funcao'    =>  'zagueiro3',
            'status'    =>  1,
            'numero'    =>  5,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  2,
            'user_id'   =>  23
        ]);

        TimeJogador::create([
            'id'        =>  21,
            'funcao'    =>  'zagueiro4',
            'status'    =>  1,
            'numero'    =>  4,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  2,
            'user_id'   =>  24
        ]);

        TimeJogador::create([
            'id'        =>  22,
            'funcao'    =>  'zagueiro1',
            'status'    =>  1,
            'numero'    =>  3,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  2,
            'user_id'   =>  25
        ]);

        TimeJogador::create([
            'id'        =>  23,
            'funcao'    =>  'Goleiro',
            'status'    =>  1,
            'numero'    =>  1,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  2,
            'user_id'   =>  26
        ]);

        TimeJogador::create([
            'id'        =>  24,
            'funcao'    =>  'Goleiro',
            'status'    =>  1,
            'numero'    =>  2,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  2,
            'user_id'   =>  27 // reserva
        ]);
        // time 3
        TimeJogador::create([
            'id'        =>  25,
            'funcao'    =>  'atacante1',
            'status'    =>  1,
            'numero'    =>  10,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  3,
            'user_id'   =>  28
        ]);

        TimeJogador::create([
            'id'        =>  26,
            'funcao'    =>  'meia1',
            'status'    =>  1,
            'numero'    =>  9,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  3,
            'user_id'   =>  29
        ]);

        TimeJogador::create([
            'id'        =>  27,
            'funcao'    =>  'meia2',
            'status'    =>  1,
            'numero'    =>  8,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  3,
            'user_id'   =>  30
        ]);

        TimeJogador::create([
            'id'        =>  28,
            'funcao'    =>  'atacante2',
            'status'    =>  1,
            'numero'    =>  7,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  3,
            'user_id'   =>  31
        ]);

        TimeJogador::create([
            'id'        =>  29,
            'funcao'    =>  'Goleiro',
            'status'    =>  1,
            'numero'    =>  1,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  3,
            'user_id'   =>  32
        ]);
        // time 4
        TimeJogador::create([
            'id'        =>  30,
            'funcao'    =>  'Atacante',
            'status'    =>  1,
            'numero'    =>  9,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  4,
            'user_id'   =>  33
        ]);

        TimeJogador::create([
            'id'        =>  31,
            'funcao'    =>  'Meia',
            'status'    =>  1,
            'numero'    =>  8,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  4,
            'user_id'   =>  34
        ]);

        TimeJogador::create([
            'id'        =>  32,
            'funcao'    =>  'Meia',
            'status'    =>  1,
            'numero'    =>  7,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  4,
            'user_id'   =>  35
        ]);

        TimeJogador::create([
            'id'        =>  33,
            'funcao'    =>  'Zagueiro',
            'status'    =>  1,
            'numero'    =>  6,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  4,
            'user_id'   =>  36
        ]);

        TimeJogador::create([
            'id'        =>  34,
            'funcao'    =>  'Goleiro',
            'status'    =>  1,
            'numero'    =>  1,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  4,
            'user_id'   =>  37
        ]);
        // time 5
        TimeJogador::create([
            'id'        =>  35,
            'funcao'    =>  'Atacante',
            'status'    =>  1,
            'numero'    =>  10,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  5,
            'user_id'   =>  38
        ]);

        TimeJogador::create([
            'id'        =>  36,
            'funcao'    =>  'Atacante',
            'status'    =>  1,
            'numero'    =>  9,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  5,
            'user_id'   =>  39
        ]);

        TimeJogador::create([
            'id'        =>  37,
            'funcao'    =>  'Zagueiro',
            'status'    =>  1,
            'numero'    =>  8,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  5,
            'user_id'   =>  40
        ]);

        TimeJogador::create([
            'id'        =>  38,
            'funcao'    =>  'Zagueiro',
            'status'    =>  1,
            'numero'    =>  7,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  5,
            'user_id'   =>  41
        ]);

        TimeJogador::create([
            'id'        =>  39,
            'funcao'    =>  'Goleiro',
            'status'    =>  1,
            'numero'    =>  1,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  5,
            'user_id'   =>  42
        ]);
        // time 6
        TimeJogador::create([
            'id'        =>  40,
            'funcao'    =>  'Meia',
            'status'    =>  1,
            'numero'    =>  10,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  6,
            'user_id'   =>  43
        ]);

        TimeJogador::create([
            'id'        =>  41,
            'funcao'    =>  'Meia',
            'status'    =>  1,
            'numero'    =>  9,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  6,
            'user_id'   =>  44
        ]);

        TimeJogador::create([
            'id'        =>  42,
            'funcao'    =>  'Zagueiro',
            'status'    =>  1,
            'numero'    =>  8,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  6,
            'user_id'   =>  45
        ]);

        TimeJogador::create([
            'id'        =>  43,
            'funcao'    =>  'Zagueiro',
            'status'    =>  1,
            'numero'    =>  7,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  6,
            'user_id'   =>  46
        ]);

        TimeJogador::create([
            'id'        =>  44,
            'funcao'    =>  'Goleiro',
            'status'    =>  1,
            'numero'    =>  1,
            'nome_foto' =>  'default-foto.png',
            'time_id'   =>  6,
            'user_id'   =>  47
        ]);

        TimeJogador::create([
            'id'        =>  45,
            'funcao'    =>  'Atacante',
            'status'    =>  3, // titular - 2 reserva - 3 aposentado - 4 transferido 
            'numero'    =>  10, // camisa
            'nome_foto' =>  'jog-1.jpg',
            'time_id'   =>  1,
            'user_id'   =>  48
        ]);

        TimeJogador::create([
            'id'        =>  46,
            'funcao'    =>  'Tecnico',
            'status'    =>  5, // titular - 2 reserva - 3 aposentado - 4 transferido 
            'numero'    =>  1000, // camisa
            'nome_foto' =>  'jog-1.jpg',
            'time_id'   =>  1,
            'user_id'   =>  49
        ]);

        /*

        TimeJogador::create([
            'id'        =>  47,
            'funcao'    =>  'Atacante',
            'status'    =>  2, // titular - 2 reserva - 3 aposentado - 4 transferido 
            'numero'    =>  10, // camisa
            'nome_foto' =>  'jog-1.jpg',
            'time_id'   =>  1,
            'user_id'   =>  50
        ]);

        TimeJogador::create([
            'id'        =>  48,
            'funcao'    =>  'Atacante',
            'status'    =>  2, // titular - 2 reserva - 3 aposentado - 4 transferido 
            'numero'    =>  10, // camisa
            'nome_foto' =>  'jog-1.jpg',
            'time_id'   =>  1,
            'user_id'   =>  51
        ]);

        TimeJogador::create([
            'id'        =>  49,
            'funcao'    =>  'Atacante',
            'status'    =>  2, // titular - 2 reserva - 3 aposentado - 4 transferido 
            'numero'    =>  10, // camisa
            'nome_foto' =>  'jog-1.jpg',
            'time_id'   =>  1,
            'user_id'   =>  52
        ]);

        TimeJogador::create([
            'id'        =>  50,
            'funcao'    =>  'Atacante',
            'status'    =>  2, // titular - 2 reserva - 3 aposentado - 4 transferido 
            'numero'    =>  10, // camisa
            'nome_foto' =>  'jog-1.jpg',
            'time_id'   =>  1,
            'user_id'   =>  53
        ]);

        TimeJogador::create([
            'id'        =>  51,
            'funcao'    =>  'Atacante',
            'status'    =>  2, // titular - 2 reserva - 3 aposentado - 4 transferido 
            'numero'    =>  10, // camisa
            'nome_foto' =>  'jog-1.jpg',
            'time_id'   =>  1,
            'jogador_id'=>  51
        ]);

        TimeJogador::create([
            'id'        =>  52,
            'funcao'    =>  'Atacante',
            'status'    =>  2, // titular - 2 reserva - 3 aposentado - 4 transferido 
            'numero'    =>  10, // camisa
            'nome_foto' =>  'jog-1.jpg',
            'time_id'   =>  1,
            'jogador_id'=>  52
        ]);

        TimeJogador::create([
            'id'        =>  53,
            'funcao'    =>  'Atacante',
            'status'    =>  2, // titular - 2 reserva - 3 aposentado - 4 transferido 
            'numero'    =>  10, // camisa
            'nome_foto' =>  'jog-1.jpg',
            'time_id'   =>  1,
            'jogador_id'=>  53
        ]);

        TimeJogador::create([
            'id'        =>  54,
            'funcao'    =>  'Atacante',
            'status'    =>  2, // titular - 2 reserva - 3 aposentado - 4 transferido 
            'numero'    =>  10, // camisa
            'nome_foto' =>  'jog-1.jpg',
            'time_id'   =>  1,
            'jogador_id'=>  54
        ]);

        TimeJogador::create([
            'id'        =>  55,
            'funcao'    =>  'Atacante',
            'status'    =>  3, // titular - 2 reserva - 3 aposentado - 4 transferido 
            'numero'    =>  10, // camisa
            'nome_foto' =>  'jog-1.jpg',
            'time_id'   =>  1,
            'jogador_id'=>  55
        ]);

        TimeJogador::create([
            'id'        =>  56,
            'funcao'    =>  'Atacante',
            'status'    =>  3, // titular - 2 reserva - 3 aposentado - 4 transferido 
            'numero'    =>  10, // camisa
            'nome_foto' =>  'jog-1.jpg',
            'time_id'   =>  1,
            'jogador_id'=>  56
        ]);

        TimeJogador::create([
            'id'        =>  57,
            'funcao'    =>  'Atacante',
            'status'    =>  3, // titular - 2 reserva - 3 aposentado - 4 transferido 
            'numero'    =>  10, // camisa
            'nome_foto' =>  'jog-1.jpg',
            'time_id'   =>  1,
            'jogador_id'=>  57
        ]);

        TimeJogador::create([
            'id'        =>  58,
            'funcao'    =>  'Atacante',
            'status'    =>  3, // titular - 2 reserva - 3 aposentado - 4 transferido 
            'numero'    =>  10, // camisa
            'nome_foto' =>  'jog-1.jpg',
            'time_id'   =>  1,
            'jogador_id'=>  58
        ]);

        TimeJogador::create([
            'id'        =>  59,
            'funcao'    =>  'Atacante',
            'status'    =>  3, // titular - 2 reserva - 3 aposentado - 4 transferido 
            'numero'    =>  10, // camisa
            'nome_foto' =>  'jog-1.jpg',
            'time_id'   =>  1,
            'jogador_id'=>  59
        ]);

        TimeJogador::create([
            'id'        =>  60,
            'funcao'    =>  'Atacante',
            'status'    =>  3, // titular - 2 reserva - 3 aposentado - 4 transferido 
            'numero'    =>  10, // camisa
            'nome_foto' =>  'jog-1.jpg',
            'time_id'   =>  1,
            'jogador_id'=>  60
        ]);

        TimeJogador::create([
            'id'        =>  61,
            'funcao'    =>  'Atacante',
            'status'    =>  3, // titular - 2 reserva - 3 aposentado - 4 transferido 
            'numero'    =>  10, // camisa
            'nome_foto' =>  'jog-1.jpg',
            'time_id'   =>  1,
            'jogador_id'=>  61
        ]);

        TimeJogador::create([
            'id'        =>  62,
            'funcao'    =>  'Técnico',
            'status'    =>  5, // titular - 2 reserva - 3 aposentado - 4 transferido - 5 técnico
            'numero'    =>  1000, // camisa
            'nome_foto' =>  'jog-1.jpg',
            'time_id'   =>  1,
            'jogador_id'=>  62
        ]);

        */
    }
}