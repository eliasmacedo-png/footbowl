<?php

use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Donos de time 
        User::create([
            'id'        =>    1,
            'name'        =>    'Lucas Ribeiro de Sousa',
            'email'        =>    'lucas.sousa@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user'
        ]);
        User::create([
            'id'        =>    2,
            'name'        =>    'Sávio Pimenta Alexandrino',
            'email'        =>    'savio.pimenta@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'user-2-foto.jpg',
            'tipo'      =>  'user',
            'cidade_id' => 1,
            'state_id'  => 1
        ]);
        User::create([
            'id'        =>    3,
            'name'        =>    'Henrique Maia Belo',
            'email'        =>    'henrique.maia@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user'
        ]);

        // Jogadores
        User::create([
            'id'        =>    4,
            'name'        =>    'João Victor Ribeiro',
            'email'        =>    'joao.victor@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'jog-1.jpg',
            'tipo'      =>  'user',
            'posicao'   =>  'Atacante',
            'idade'     =>  19,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    5,
            'name'        =>    'Guilherme Marchezini',
            'email'        =>    'guilherme.marchezini@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'jog-2.jpg',
            'tipo'      =>  'user',
            'posicao'   =>  'Meia',
            'idade'     =>  19,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    6,
            'name'        =>    'Alexandre Oliveira',
            'email'        =>    'alexandre.oliveira@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'jog-3.jpg',
            'tipo'      =>  'user',
            'posicao'   =>  'Zagueiro',
            'idade'     =>  20,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    7,
            'name'        =>    'Felipe Almeida',
            'email'        =>    'felipe.almeia@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'jog-4.jpg',
            'tipo'      =>  'user',
            'posicao'   =>  'Goleiro',
            'idade'     =>  19,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    8,
            'name'        =>    'Pedro Marinho',
            'email'        =>    'pedro.marinho@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'jog-5.jpg',
            'tipo'      =>  'user',
            'posicao'   =>  'Atacante',
            'idade'     =>  20,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    9,
            'name'        =>    'Bruce Wayne',
            'email'        =>    'bruce.wayne@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'jog-6.jpg',
            'tipo'      =>  'user',
            'posicao'   =>  'Meia',
            'idade'     =>  17,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    10,
            'name'        =>    'Neymar Jr',
            'email'        =>    'neymar.jr@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'jog-1.jpg',
            'tipo'      =>  'user',
            'posicao'   =>  'Atacante',
            'idade'     =>  26,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    11,
            'name'        =>    'fabio',
            'email'        =>    'fabio@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'jog-8.jpg',
            'tipo'      =>  'user',
            'posicao'   =>  'Goleiro',
            'idade'     =>  32,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    12,
            'name'        =>    'Alan Shearer',
            'email'        =>    'alan@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'jog-9.jpg',
            'tipo'      =>  'user',
            'posicao'   =>  'Zagueiro',
            'idade'     =>  25,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    13,
            'name'        =>    'Wayne Rooney',
            'email'        =>    'Rooney@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'jog-10.jpg',
            'tipo'      =>  'user',
            'posicao'   =>  'Meia',
            'idade'     =>  32,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    14,
            'name'        =>    'Andrew Cole',
            'email'        =>    'Cole@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'jog-11.jpg',
            'tipo'      =>  'user',
            'posicao'   =>  'Atacante',
            'idade'     =>  22,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    15,
            'name'        =>    'Sergio Agüero',
            'email'        =>    'Sergio@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'jog-12.jpg',
            'tipo'      =>  'user',
            'posicao'   =>  'Atacante',
            'idade'     =>  30,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    16,
            'name'        =>    'Frank Lampard',
            'email'        =>    'Lampard@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Meia',
            'idade'     =>  30,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    17,
            'name'        =>    'Thierry Henry',
            'email'        =>    'Thierry@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Zagueiro',
            'idade'     =>  30,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    18,
            'name'        =>    'Robbie Fowler',
            'email'        =>    'Fowler@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Zagueiro',
            'idade'     =>  30,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    19,
            'name'        =>    'Jermain Defoe',
            'email'        =>    'Defoe@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Zagueiro',
            'idade'     =>  30,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    20,
            'name'        =>    'Michael Owen',
            'email'        =>    'Owen@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Goleiro',
            'idade'     =>  30,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    21,
            'name'        =>    'Les Ferdinand',
            'email'        =>    'Ferdinand@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Goleiro',
            'idade'     =>  31,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    22,
            'name'        =>    'Teddy Sheringham',
            'email'        =>    'Sheringham@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Zagueiro',
            'idade'     =>  27,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    23,
            'name'        =>    'Robin van Persie',
            'email'        =>    'Persie@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Atacante',
            'idade'     =>  31,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    24,
            'name'        =>    'Harry Kane',
            'email'        =>    'Kane@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Atacante',
            'idade'     =>  29,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    25,
            'name'        =>    'Jimmy Floyd Hasselbaink',
            'email'        =>    'Hasselbaink@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Meia',
            'idade'     =>  30,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    26,
            'name'        =>    'Robbie Keane',
            'email'        =>    'Keane@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Meia',
            'idade'     =>  30,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>  27,
            'name'        =>    'Nicolas Anelka',
            'email'        =>    'Anelka@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Zagueiro',
            'idade'     =>  30,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    28,
            'name'        =>    'Dwight Yorke',
            'email'        =>    'Yorke@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Zagueiro',
            'idade'     =>  30,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    29,
            'name'        =>    'Steven Gerrard',
            'email'        =>    'Gerrard@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Goleiro',
            'idade'     =>  30,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    30,
            'name'        =>    'Romelu Lukaku',
            'email'        =>    'Lukaku@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Atacante',
            'idade'     =>  28,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    31,
            'name'        =>    'Ian Wright',
            'email'        =>    'Wright@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Atacante',
            'idade'     =>  28,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    32,
            'name'        =>    'Dion Dublin',
            'email'        =>    'Dublin@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Meia',
            'idade'     =>  28,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    33,
            'name'        =>    'Emile Heskey',
            'email'        =>    'Heskey@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Zagueiro',
            'idade'     =>  28,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    34,
            'name'        =>    'Ryan Giggs',
            'email'        =>    'Giggs@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Atacante',
            'idade'     =>  28,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    35,
            'name'        =>    'Peter Crouch',
            'email'        =>    'Crouch@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Meia',
            'idade'     =>  28,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    36,
            'name'        =>    'Paul Scholes',
            'email'        =>    'Scholes@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Zagueiro',
            'idade'     =>  28,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    37,
            'name'        =>    'Darren Bent',
            'email'        =>    'Bent@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Goleiro',
            'idade'     =>  28,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    38,
            'name'        =>    'Didier Drogba',
            'email'        =>    'Drogba@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Atacante',
            'idade'     =>  28,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    39,
            'name'        =>    'Matthew Le Tissier',
            'email'        =>    'Tissier@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Meia',
            'idade'     =>  28,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    40,
            'name'        =>    'Emmanuel Adebayor',
            'email'        =>    'Adebayor@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Zagueiro',
            'idade'     =>  21,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    41,
            'name'        =>    'Jamie Vardy',
            'email'        =>    'Vardy@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Atacante',
            'idade'     =>  23,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    42,
            'name'        =>    'Yakubu',
            'email'        =>    'Yakubu@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Meia',
            'idade'     =>  24,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    43,
            'name'        =>    'Ruud van Nistelrooy',
            'email'        =>    'Nistelrooy@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Zagueiro',
            'idade'     =>  25,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    44,
            'name'        =>    'Dimitar Berbatov',
            'email'        =>    'Berbatov@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Goleiro',
            'idade'     =>  28,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    45,
            'name'        =>    'Kevin Phillips',
            'email'        =>    'Phillips@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Atacante',
            'idade'     =>  29,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    46,
            'name'        =>    'Mark Viduka',
            'email'        =>    'Viduka@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Meia',
            'idade'     =>  20,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    47,
            'name'        =>    'James Beattie',
            'email'        =>    'Beattie@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Zagueiro',
            'idade'     =>  28,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    48,
            'name'        =>    'David Beckham',
            'email'        =>    'beckham@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Goleiro',
            'idade'     =>  28,
            'isjogador' =>  true
        ]);
        User::create([
            'id'        =>    49,
            'name'        =>    'Jorge Jesus',
            'email'        =>    'mister@gmail.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-user.png',
            'tipo'      =>  'user',
            'posicao'   =>  'Tecnico',
            'idade'     =>  58,
            'isjogador' =>  true
        ]);

        // Times fantasmas
        User::create([
            'id'        =>    50,
            'name'        =>    'Barcelona FC',
            'email'        =>    'barcelona_fc@time.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-time.png',
            'tipo'      =>  'time',
            'time_id'   =>  1
        ]);
        User::create([
            'id'        =>    51,
            'name'        =>    'Real Madrid',
            'email'        =>    'Real_Madrid@time.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-time.png',
            'tipo'      =>  'time',
            'time_id'   =>  2
        ]);
        User::create([
            'id'        =>    52,
            'name'        =>    'Arsenal',
            'email'        =>    'arsenal@time.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-time.png',
            'tipo'      =>  'time',
            'time_id'   =>  3
        ]);
        User::create([
            'id'        =>    53,
            'name'        =>    'Aston Villa',
            'email'        =>    'aston_villa@time.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-time.png',
            'tipo'      =>  'time',
            'time_id'   =>  4
        ]);
        User::create([
            'id'        =>    54,
            'name'        =>    'Chelsea',
            'email'        =>    'chelsea@time.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-time.png',
            'tipo'      =>  'time',
            'time_id'   =>  5
        ]);
        User::create([
            'id'        =>    55,
            'name'        =>    'Leicester',
            'email'        =>    'leicester@time.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-time.png',
            'tipo'      =>  'time',
            'time_id'   =>  6
        ]);
        User::create([
            'id'        =>    56,
            'name'        =>    'Everton',
            'email'        =>    'everton@time.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-time.png',
            'tipo'      =>  'time',
            'time_id'   =>  7
        ]);
        User::create([
            'id'        =>    57,
            'name'        =>    'Liverpool',
            'email'        =>    'liverpool@time.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-time.png',
            'tipo'      =>  'time',
            'time_id'   =>  8
        ]);
        User::create([
            'id'        =>    58,
            'name'        =>    'Manchester City',
            'email'        =>    'manchester_city@time.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-time.png',
            'tipo'      =>  'time',
            'time_id'   =>  9
        ]);
        User::create([
            'id'        =>    59,
            'name'        =>    'Manchester United',
            'email'        =>    'manchester_united@time.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-time.png',
            'tipo'      =>  'time',
            'time_id'   =>  10
        ]);
        User::create([
            'id'        =>    60,
            'name'        =>    'West Ham United',
            'email'        =>    'west_ham_united@time.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-time.png',
            'tipo'      =>  'time',
            'time_id'   =>  11
        ]);
        User::create([
            'id'        =>    61,
            'name'        =>    'Tottenham',
            'email'        =>    'tottenham@time.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-time.png',
            'tipo'      =>  'time',
            'time_id'   =>  12
        ]);
        User::create([
            'id'        =>    62,
            'name'        =>    'Real Sociedad',
            'email'        =>    'real_sociedad@time.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-time.png',
            'tipo'      =>  'time',
            'time_id'   =>  13
        ]);
        User::create([
            'id'        =>    63,
            'name'        =>    'Sevilla FC',
            'email'        =>    'sevilla@time.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-time.png',
            'tipo'      =>  'time',
            'time_id'   =>  14
        ]);
        User::create([
            'id'        =>    64,
            'name'        =>    'Atlético de Madrid',
            'email'        =>    'atletico_de_madrid@time.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-time.png',
            'tipo'      =>  'time',
            'time_id'   =>  15
        ]);
        User::create([
            'id'        =>    65,
            'name'        =>    'Getafe FC',
            'email'        =>    'getafe@time.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-time.png',
            'tipo'      =>  'time',
            'time_id'   =>  16
        ]);
        User::create([
            'id'        =>    66,
            'name'        =>    'Vilarreal',
            'email'        =>    'vilarreal@time.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-time.png',
            'tipo'      =>  'time',
            'time_id'   =>  17
        ]);
        User::create([
            'id'        =>    67,
            'name'        =>    'Valencia',
            'email'        =>    'valencia@time.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-time.png',
            'tipo'      =>  'time',
            'time_id'   =>  18
        ]);
        User::create([
            'id'        =>    68,
            'name'        =>    'Granada',
            'email'        =>    'granada@time.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-time.png',
            'tipo'      =>  'time',
            'time_id'   =>  19
        ]);
        User::create([
            'id'        =>    69,
            'name'        =>    'Levante',
            'email'        =>    'levante@time.com',
            'password'    =>    Hash::make('123456789'),
            'nome_foto' =>  'default-time.png',
            'tipo'      =>  'time',
            'time_id'   =>  20
        ]);
        User::create([
            'id'        => 70,
            'name'      => 'BBVA',
            'email'     => 'bbva@torneio.com',
            'password'  => Hash::make('123456789'),
            'nome_foto' => 'default-foto.png',
            'tipo'      => 'torneio',
            'torneio_id' => 1
        ]);
        User::create([
            'id'        => 71,
            'name'      => 'Brasileirao',
            'email'     => 'brasileirao@torneio.com',
            'password'  => Hash::make('123456789'),
            'nome_foto' => 'default-foto.png',
            'tipo'      => 'torneio',
            'torneio_id' => 2
        ]);
        User::create([
            'id'        => 72,
            'name'      => 'Copa do Brasil',
            'email'     => 'copa_do_brasil@torneio.com',
            'password'  => Hash::make('123456789'),
            'nome_foto' => 'default-foto.png',
            'tipo'      => 'torneio',
            'torneio_id' => 3
        ]);
        User::create([
            'id'        => 73,
            'name'      => 'Premier league',
            'email'     => 'premier_league@torneio.com',
            'password'  => Hash::make('123456789'),
            'nome_foto' => 'default-foto.png',
            'tipo'      => 'torneio',
            'torneio_id' => 4
        ]);
        User::create([
            'id'        => 74,
            'name'      => 'Libertadores',
            'email'     => 'libertadores@torneio.com',
            'password'  => Hash::make('123456789'),
            'nome_foto' => 'default-foto.png',
            'tipo'      => 'torneio',
            'torneio_id' => 5
        ]);

        /*
        
        User::create([
        	'id'		=>	69,
        	'name'		=>	'David Beckham',
        	'email'		=>	'beckham1@gmail.com',
            'password'	=>	Hash::make('123456789'),
            'funcao'    =>  '3',
        	'nome_foto' =>  'default-user.png',
            'nome_capa' =>  'default-capa.png',
            'tipo'      =>  'jogador'
        ]);
        User::create([
        	'id'		=>	70,
        	'name'		=>	'David Beckham',
        	'email'		=>	'beckham2@gmail.com',
            'password'	=>	Hash::make('123456789'),
            'funcao'    =>  '3',
        	'nome_foto' =>  'default-user.png',
            'nome_capa' =>  'default-capa.png',
            'tipo'      =>  'jogador'
        ]);
        User::create([
        	'id'		=>	71,
        	'name'		=>	'David Beckham',
        	'email'		=>	'beckham3@gmail.com',
            'password'	=>	Hash::make('123456789'),
            'funcao'    =>  '3',
        	'nome_foto' =>  'default-user.png',
            'nome_capa' =>  'default-capa.png',
            'tipo'      =>  'jogador'
        ]);
        User::create([
        	'id'		=>	72,
        	'name'		=>	'David Beckham',
        	'email'		=>	'beckham4@gmail.com',
            'password'	=>	Hash::make('123456789'),
            'funcao'    =>  '3',
        	'nome_foto' =>  'default-user.png',
            'nome_capa' =>  'default-capa.png',
            'tipo'      =>  'jogador'
        ]);
        User::create([
        	'id'		=>	73,
        	'name'		=>	'David Beckham',
        	'email'		=>	'beckham5@gmail.com',
            'password'	=>	Hash::make('123456789'),
            'funcao'    =>  '3',
        	'nome_foto' =>  'default-user.png',
            'nome_capa' =>  'default-capa.png',
            'tipo'      =>  'jogador'
        ]);
        User::create([
        	'id'		=>	74,
        	'name'		=>	'David Beckham',
        	'email'		=>	'beckham6@gmail.com',
            'password'	=>	Hash::make('123456789'),
            'funcao'    =>  '3',
        	'nome_foto' =>  'default-user.png',
            'nome_capa' =>  'default-capa.png',
            'tipo'      =>  'jogador'
        ]);
        User::create([
        	'id'		=>	75,
        	'name'		=>	'David Beckham',
        	'email'		=>	'beckham7@gmail.com',
            'password'	=>	Hash::make('123456789'),
            'funcao'    =>  '3',
        	'nome_foto' =>  'default-user.png',
            'nome_capa' =>  'default-capa.png',
            'tipo'      =>  'jogador'
        ]);
        User::create([
        	'id'		=>	76,
        	'name'		=>	'David Beckham',
        	'email'		=>	'beckham8@gmail.com',
            'password'	=>	Hash::make('123456789'),
            'funcao'    =>  '3',
        	'nome_foto' =>  'default-user.png',
            'nome_capa' =>  'default-capa.png',
            'tipo'      =>  'jogador'
        ]);
        User::create([
        	'id'		=>	77,
        	'name'		=>	'David Beckham',
        	'email'		=>	'beckham9@gmail.com',
            'password'	=>	Hash::make('123456789'),
            'funcao'    =>  '3',
        	'nome_foto' =>  'default-user.png',
            'nome_capa' =>  'default-capa.png',
            'tipo'      =>  'jogador'
        ]);
        User::create([
        	'id'		=>	78,
        	'name'		=>	'David Beckham',
        	'email'		=>	'beckham10@gmail.com',
            'password'	=>	Hash::make('123456789'),
            'funcao'    =>  '3',
        	'nome_foto' =>  'default-user.png',
            'nome_capa' =>  'default-capa.png',
            'tipo'      =>  'jogador'
        ]);
        User::create([
        	'id'		=>	79,
        	'name'		=>	'David Beckham',
        	'email'		=>	'beckham11@gmail.com',
            'password'	=>	Hash::make('123456789'),
            'funcao'    =>  '3',
        	'nome_foto' =>  'default-user.png',
            'nome_capa' =>  'default-capa.png',
            'tipo'      =>  'jogador'
        ]);
        User::create([
        	'id'		=>	80,
        	'name'		=>	'David Beckham',
        	'email'		=>	'beckham12@gmail.com',
            'password'	=>	Hash::make('123456789'),
            'funcao'    =>  '3',
        	'nome_foto' =>  'default-user.png',
            'nome_capa' =>  'default-capa.png',
            'tipo'      =>  'jogador'
        ]);
        User::create([
        	'id'		=>	81,
        	'name'		=>	'David Beckham',
        	'email'		=>	'beckham13@gmail.com',
            'password'	=>	Hash::make('123456789'),
            'funcao'    =>  '3',
        	'nome_foto' =>  'default-user.png',
            'nome_capa' =>  'default-capa.png',
            'tipo'      =>  'jogador'
        ]);
        User::create([
        	'id'		=>	82,
        	'name'		=>	'David Beckham',
        	'email'		=>	'beckham14@gmail.com',
            'password'	=>	Hash::make('123456789'),
            'funcao'    =>  '3',
        	'nome_foto' =>  'default-user.png',
            'nome_capa' =>  'default-capa.png',
            'tipo'      =>  'jogador'
        ]);
        User::create([
        	'id'		=>	83,
        	'name'		=>	'David Beckham',
        	'email'		=>	'beckham15@gmail.com',
            'password'	=>	Hash::make('123456789'),
            'funcao'    =>  '3',
        	'nome_foto' =>  'default-user.png',
            'nome_capa' =>  'default-capa.png',
            'tipo'      =>  'jogador'
        ]);
        User::create([
        	'id'		=>	84,
        	'name'		=>	'David Beckham',
        	'email'		=>	'beckham16@gmail.com',
            'password'	=>	Hash::make('123456789'),
            'funcao'    =>  '3',
        	'nome_foto' =>  'default-user.png',
            'nome_capa' =>  'default-capa.png',
            'tipo'      =>  'jogador'
        ]);
         */
    }
}
