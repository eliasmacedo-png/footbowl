<?php

use App\Jogador;
use Illuminate\Database\Seeder;

class JogadorsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Jogador::create([
            'id'        =>  1,
            'name'      =>  'João Victor Ribeiro',
            'apelido'   =>  'J',
            'posicao'   =>  'Atacante',
            'idade'   =>  '25',
            'peso'   =>  '70',
            'altura'   =>  '1.87',
            'bairro'    =>  'Engenho de Serra',
            'nome_foto' =>  'jog-1.jpg',
            'user_id'   =>  4
        ]);

        Jogador::create([
            'id'        =>  2,
            'name'      =>  'Guilherme Marchezini',
            'apelido'   =>  'Marks',
            'posicao'   =>  'Atacante',
            'idade'   =>  '20',
            'peso'   =>  '68',
            'altura'   =>  '1.60',
            'bairro'    =>  'Maringá',
            'nome_foto' =>  'jog-2.jpg',
            'user_id'   =>  5
        ]);

        Jogador::create([
            'id'        =>  3,
            'name'      =>  'Alexandre Oliveira',
            'apelido'   =>  'Dezem',
            'posicao'   =>  'Atacante',
            'idade'   =>  '21',
            'peso'   =>  '80',
            'altura'   =>  '1.70',
            'bairro'    =>  'Alvorada',
            'nome_foto' =>  'jog-3.jpg',
            'user_id'   =>  6
        ]);

        Jogador::create([
            'id'        =>  4,
            'name'      =>  'Felipe Almeida',
            'apelido'   =>  'Dezoito',
            'posicao'   =>  'Meia',
            'idade'   =>  '30',
            'peso'   =>  '74',
            'altura'   =>  '1.65',
            'bairro'    =>  'Rosário',
            'nome_foto' =>  'jog-4.jpg',
            'user_id'   =>  7
        ]);

        Jogador::create([
            'id'        =>  5,
            'name'      =>  'Pedro Marinho',
            'apelido'   =>  'Marin',
            'posicao'   =>  'Meia',
            'idade'   =>  '19',
            'peso'   =>  '72',
            'altura'   =>  '1.71',
            'bairro'    =>  'Engenho de Serra',
            'nome_foto' =>  'jog-5.jpg',
            'user_id'   =>  8
        ]);

        Jogador::create([
            'id'        =>  6,
            'name'      =>  'Bruce Wayne',
            'apelido'   =>  'Batman',
            'posicao'   =>  'Meia',
            'idade'   =>  '28',
            'peso'   =>  '55',
            'altura'   =>  '1.50',
            'bairro'    =>  'Alvorada',
            'nome_foto' =>  'jog-6.jpg',
            'user_id'   =>  9
        ]);

        Jogador::create([
            'id'        =>  7,
            'name'      =>  'Neymar Jr.',
            'apelido'   =>  'Ney',
            'posicao'   =>  'Zagueiro',
            'idade'   =>  '27',
            'peso'   =>  '70',
            'altura'   =>  '1.87',
            'bairro'    =>  'Bairro Frances',
            'nome_foto' =>  'jog-1.jpg',
            'user_id'   =>  10
        ]);

        Jogador::create([
            'id'        =>  8,
            'name'      =>  'Fábio',
            'apelido'   =>  'Fábio',
            'posicao'   =>  'Zagueiro',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'jog-8.jpg',
            'user_id'   =>  11
        ]);

        Jogador::create([
            'id'        =>  9,
            'name'      =>  'Alan Shearer',
            'apelido'   =>  'Alan',
            'posicao'   =>  'Zagueiro',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'jog-9.jpg',
            'user_id'   =>  32
        ]);
        Jogador::create([
            'id'        =>  10,
            'name'      =>  'Wayne Rooney',
            'apelido'   =>  'Wayne',
            'posicao'   =>  'Zagueiro',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'jog-10.jpg',
            'user_id'   =>  33
        ]);
        Jogador::create([
            'id'        =>  11,
            'name'      =>  'Andrew Cole',
            'apelido'   =>  'Andrew',
            'posicao'   =>  'Goleiro',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'jog-11.jpg',
            'user_id'   =>  34
        ]);
        Jogador::create([
            'id'        =>  12,
            'name'      =>  'Sergio Agüero',
            'apelido'   =>  'Sergio',
            'posicao'   =>  'Zagueiro',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'jog-12.jpg',
            'user_id'   =>  35
        ]);
        Jogador::create([
            'id'        =>  13,
            'name'      =>  'Frank Lampard',
            'apelido'   =>  'Frank',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  36
        ]);
        Jogador::create([
            'id'        =>  14,
            'name'      =>  'Thierry Henry',
            'apelido'   =>  'Thierry',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  37
        ]);
        Jogador::create([
            'id'        =>  15,
            'name'      =>  'Robbie Fowler',
            'apelido'   =>  'Robbie',
            'posicao'   =>  'Zagueiro',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  38
        ]);
        Jogador::create([
            'id'        =>  16,
            'name'      =>  'Jermain Defoe',
            'apelido'   =>  'Jermain',
            'posicao'   =>  'Zagueiro',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  39
        ]);
        Jogador::create([
            'id'        =>  17,
            'name'      =>  'Michael Owen',
            'apelido'   =>  'Michael',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  40
        ]);
        Jogador::create([
            'id'        =>  18,
            'name'      =>  'Les Ferdinand',
            'apelido'   =>  'Les',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  41
        ]);
        Jogador::create([
            'id'        =>  19,
            'name'      =>  'Teddy Sheringham',
            'apelido'   =>  'Teddy',
            'posicao'   =>  'Goleiro',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  42
        ]);
        Jogador::create([
            'id'        =>  20,
            'name'      =>  'Robin van Persie',
            'apelido'   =>  'Robin',
            'posicao'   =>  'Atacante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  43
        ]);
        Jogador::create([
            'id'        =>  21,
            'name'      =>  'Harry Kane',
            'apelido'   =>  'Harry',
            'posicao'   =>  'Atacante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  44
        ]);
        Jogador::create([
            'id'        =>  22,
            'name'      =>  'Jimmy Floyd Hasselbaink',
            'apelido'   =>  'Jimmy',
            'posicao'   =>  'Atacante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  45
        ]);
        Jogador::create([
            'id'        =>  23,
            'name'      =>  'Robbie Keane',
            'apelido'   =>  'Robbie',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  46
        ]);
        Jogador::create([
            'id'        =>  24,
            'name'      =>  'Nicolas Anelka',
            'apelido'   =>  'Nicolas',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  47
        ]);
        Jogador::create([
            'id'        =>  25,
            'name'      =>  'Dwight Yorke',
            'apelido'   =>  'Dwight',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  48
        ]);
        Jogador::create([
            'id'        =>  26,
            'name'      =>  'Steven Gerrard',
            'apelido'   =>  'Steven',
            'posicao'   =>  'Zagueiro',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  49
        ]);
        Jogador::create([
            'id'        =>  27,
            'name'      =>  'Romelu Lukaku',
            'apelido'   =>  'Romelu',
            'posicao'   =>  'Zagueiro',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  50
        ]);
        Jogador::create([
            'id'        =>  28,
            'name'      =>  'Ian Wright',
            'apelido'   =>  'Ian',
            'posicao'   =>  'Zagueiro',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  51
        ]);
        Jogador::create([
            'id'        =>  29,
            'name'      =>  'Dion Dublin',
            'apelido'   =>  'Dion',
            'posicao'   =>  'Zagueiro',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  52
        ]);
        Jogador::create([
            'id'        =>  30,
            'name'      =>  'Emile Heskey',
            'apelido'   =>  'Emile',
            'posicao'   =>  'Goleiro',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  53
        ]);
        Jogador::create([
            'id'        =>  31,
            'name'      =>  'Ryan Giggs',
            'apelido'   =>  'Ryan',
            'posicao'   =>  'Atacante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  54
        ]);
        Jogador::create([
            'id'        =>  32,
            'name'      =>  'Peter Crouch',
            'apelido'   =>  'Peter',
            'posicao'   =>  'Atacante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  55
        ]);
        Jogador::create([
            'id'        =>  33,
            'name'      =>  'Paul Scholes',
            'apelido'   =>  'Paul',
            'posicao'   =>  'Atacante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  56
        ]);
        Jogador::create([
            'id'        =>  34,
            'name'      =>  'Darren Bent',
            'apelido'   =>  'Darren',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  57
        ]);
        Jogador::create([
            'id'        =>  35,
            'name'      =>  'Didier Drogba',
            'apelido'   =>  'Didier',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  58
        ]);
        Jogador::create([
            'id'        =>  36,
            'name'      =>  'Matthew Le Tissier',
            'apelido'   =>  'Matthew',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  59
        ]);
        Jogador::create([
            'id'        =>  37,
            'name'      =>  'Emmanuel Adebayor',
            'apelido'   =>  'Emmanuel',
            'posicao'   =>  'Zagueiro',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  60
        ]);
        Jogador::create([
            'id'        =>  38,
            'name'      =>  'Jamie Vardy',
            'apelido'   =>  'Jamie',
            'posicao'   =>  'Zagueiro',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  61
        ]);
        Jogador::create([
            'id'        =>  39,
            'name'      =>  'Yakubu',
            'apelido'   =>  'Yakubu',
            'posicao'   =>  'Zagueiro',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  62
        ]);
        Jogador::create([
            'id'        =>  40,
            'name'      =>  'Ruud van Nistelrooy',
            'apelido'   =>  'Ruud',
            'posicao'   =>  'Zagueiro',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  63
        ]);
        Jogador::create([
            'id'        =>  41,
            'name'      =>  'Dimitar Berbatov',
            'apelido'   =>  'Dimitar',
            'posicao'   =>  'Goleiro',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  64
        ]);
        Jogador::create([
            'id'        =>  42,
            'name'      =>  'Kevin Phillips',
            'apelido'   =>  'Kevin',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  65
        ]);
        Jogador::create([
            'id'        =>  43,
            'name'      =>  'Mark Viduka',
            'apelido'   =>  'Mark',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  66
        ]);
        Jogador::create([
            'id'        =>  44,
            'name'      =>  'James Beattie',
            'apelido'   =>  'James',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  67
        ]);
        Jogador::create([
            'id'        =>  45,
            'name'      =>  'Beckham',
            'apelido'   =>  'James',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  68
        ]);
        Jogador::create([
            'id'        =>  46,
            'name'      =>  'Beckham',
            'apelido'   =>  'James',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  69
        ]);
        Jogador::create([
            'id'        =>  47,
            'name'      =>  'Beckham',
            'apelido'   =>  'James',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  70
        ]);
        Jogador::create([
            'id'        =>  48,
            'name'      =>  'Beckham',
            'apelido'   =>  'James',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  71
        ]);
        Jogador::create([
            'id'        =>  49,
            'name'      =>  'Beckham',
            'apelido'   =>  'James',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  72
        ]);
        Jogador::create([
            'id'        =>  50,
            'name'      =>  'Beckham',
            'apelido'   =>  'James',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  73
        ]);
        Jogador::create([
            'id'        =>  51,
            'name'      =>  'Beckham',
            'apelido'   =>  'James',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  74
        ]);
        Jogador::create([
            'id'        =>  52,
            'name'      =>  'Beckham',
            'apelido'   =>  'James',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  75
        ]);
        Jogador::create([
            'id'        =>  53,
            'name'      =>  'Beckham',
            'apelido'   =>  'James',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  76
        ]);
        Jogador::create([
            'id'        =>  54,
            'name'      =>  'Beckham',
            'apelido'   =>  'James',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  77
        ]);
        Jogador::create([
            'id'        =>  55,
            'name'      =>  'Beckham',
            'apelido'   =>  'James',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  78
        ]);
        Jogador::create([
            'id'        =>  56,
            'name'      =>  'Beckham',
            'apelido'   =>  'James',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  79
        ]);
        Jogador::create([
            'id'        =>  57,
            'name'      =>  'Beckham',
            'apelido'   =>  'James',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  80
        ]);
        Jogador::create([
            'id'        =>  58,
            'name'      =>  'Beckham',
            'apelido'   =>  'James',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  81
        ]);
        Jogador::create([
            'id'        =>  59,
            'name'      =>  'Beckham',
            'apelido'   =>  'James',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  82
        ]);
        Jogador::create([
            'id'        =>  60,
            'name'      =>  'Beckham',
            'apelido'   =>  'James',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  83
        ]);
        Jogador::create([
            'id'        =>  61,
            'name'      =>  'Beckham',
            'apelido'   =>  'James',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  84
        ]);
        Jogador::create([
            'id'        =>  62,
            'name'      =>  'Jorge Jesus',
            'apelido'   =>  'Mister',
            'posicao'   =>  'Volante',
            'idade'   =>  '34',
            'peso'   =>  '76',
            'altura'   =>  '1.94',
            'bairro'    =>  'Bairro Mineiro',
            'nome_foto' =>  'default-foto.png',
            'user_id'   =>  85
        ]);
    }

}
