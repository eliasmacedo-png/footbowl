<?php

use App\Time;
use Illuminate\Database\Seeder;

class TimesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Time::create([
            'id'        => 1,
            'name'      => 'Barcelona FC',
            'bairro'  => 'Savassi',
            'rua_numero'  => 'Av. Amazonas, 25',
            'nome_foto' => 'barcelona.png',
            'historia'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In auctor et neque dignissim condimentum. Vivamus feugiat est id dolor fermentum, sed luctus ligula commodo. ',
            'ano_fundacao' => 2000,
            'tatica'    => '4-3-2-1',
            'user_id' => 2,
            'state_id'   =>  1,
            'cidade_id'   =>  1
        ]);

        Time::create([
            'id'        => 2,
            'name'      => 'Real Madrid',
            'bairro'  => 'Madrid',
            'rua_numero'  => 'Rua madrid, 15',
            'nome_foto' => 'madrid.png',
            'historia'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In auctor et neque dignissim condimentum. Vivamus feugiat est id dolor fermentum, sed luctus ligula commodo. ',
            'ano_fundacao' => 2000,
            'tatica'    => '4-2-3-1',
            'user_id' => 3,
            'state_id'   =>  1,
            'cidade_id'   =>  1
        ]);

        Time::create([
            'id'        => 3,
            'name'      => 'Arsenal',
            'bairro'  => 'Emirates stadium',
            'rua_numero'  => 'Emirates stadium',
            'nome_foto' => 'arsenal.png',
            'historia'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In auctor et neque dignissim condimentum. Vivamus feugiat est id dolor fermentum, sed luctus ligula commodo. ',
            'ano_fundacao' => 2000,
            'tatica'    => '3-5-2',
            'user_id' => 52,
            'state_id'   =>  1,
            'cidade_id'   =>  1
        ]);

        Time::create([
            'id'        => 4,
            'name'      => 'Aston Villa',
            'bairro'  => 'Villa Park',
            'rua_numero'  => 'Villa Park',
            'nome_foto' => 'default-foto.png',
            'historia'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In auctor et neque dignissim condimentum. Vivamus feugiat est id dolor fermentum, sed luctus ligula commodo. ',
            'ano_fundacao' => 2000,
            'tatica'    => '4-2-2-2',
            'user_id' => 53,
            'state_id'   =>  1,
            'cidade_id'   =>  1
        ]);
        Time::create([
            'id'        => 5,
            'name'      => 'Chelsea',
            'bairro'  => 'Stamford bridge',
            'rua_numero'  => 'Stamford bridge',
            'nome_foto' => 'chelsea.png',
            'historia'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In auctor et neque dignissim condimentum. Vivamus feugiat est id dolor fermentum, sed luctus ligula commodo. ',
            'ano_fundacao' => 2000,
            'tatica'    => '4-2-3-1',
            'user_id' => 54,
            'state_id'   =>  1,
            'cidade_id'   =>  1
        ]);

        Time::create([
            'id'        => 6,
            'name'      => 'Leicester',
            'bairro'  => 'King Power Stadium',
            'rua_numero'  => 'King Power Stadium',
            'nome_foto' => 'leicester.png',
            'historia'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In auctor et neque dignissim condimentum. Vivamus feugiat est id dolor fermentum, sed luctus ligula commodo. ',
            'ano_fundacao' => 2000,
            'tatica'    => '4-2-2-2',
            'user_id' => 55,
            'state_id'   =>  1,
            'cidade_id'   =>  1
        ]);

        Time::create([
            'id'        => 7,
            'name'      => 'Everton',
            'bairro'  => 'Goodison Park',
            'rua_numero'  => 'Goodison Park',
            'nome_foto' => 'everton.png',
            'historia'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In auctor et neque dignissim condimentum. Vivamus feugiat est id dolor fermentum, sed luctus ligula commodo. ',
            'ano_fundacao' => 2000,
            'tatica'    => '4-2-3-1',
            'user_id' => 56,
            'state_id'   =>  1,
            'cidade_id'   =>  1
        ]);

        Time::create([
            'id'        => 8,
            'name'      => 'Liverpool',
            'bairro'  => 'Anfield',
            'rua_numero'  => 'Anfield',
            'nome_foto' => 'default-foto.png',
            'historia'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In auctor et neque dignissim condimentum. Vivamus feugiat est id dolor fermentum, sed luctus ligula commodo. ',
            'ano_fundacao' => 2000,
            'tatica'    => '4-2-3-1',
            'user_id' => 57,
            'state_id'   =>  1,
            'cidade_id'   =>  1
        ]);

        Time::create([
            'id'        => 9,
            'name'      => 'Manchester City',
            'bairro'  => 'Etihad Stadium',
            'rua_numero'  => 'Etihad Stadium',
            'nome_foto' => 'city.png',
            'historia'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In auctor et neque dignissim condimentum. Vivamus feugiat est id dolor fermentum, sed luctus ligula commodo. ',
            'ano_fundacao' => 2000,
            'tatica'    => '4-2-2-2',
            'user_id' => 58,
            'state_id'   =>  1,
            'cidade_id'   =>  1
        ]);

        Time::create([
            'id'        => 10,
            'name'      => 'Manchester United',
            'bairro'  => 'Old Trafford',
            'rua_numero'  => 'Old Trafford',
            'nome_foto' => 'united.png',
            'historia'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In auctor et neque dignissim condimentum. Vivamus feugiat est id dolor fermentum, sed luctus ligula commodo. ',
            'ano_fundacao' => 2000,
            'tatica'    => '4-2-3-1',
            'user_id' => 59,
            'state_id'   =>  1,
            'cidade_id'   =>  1
        ]);

        Time::create([
            'id'        => 11,
            'name'      => 'West Ham United',
            'bairro'  => 'London Stadium',
            'rua_numero'  => 'London Stadium',
            'nome_foto' => 'westham.png',
            'historia'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In auctor et neque dignissim condimentum. Vivamus feugiat est id dolor fermentum, sed luctus ligula commodo. ',
            'ano_fundacao' => 2000,
            'tatica'    => '4-3-1-2',
            'user_id' => 60,
            'state_id'   =>  1,
            'cidade_id'   =>  1
        ]);

        Time::create([
            'id'        => 12,
            'name'      => 'Tottenham',
            'bairro'  => 'Tottenham Hostpurs Stadium',
            'rua_numero'  => 'Tottenham Hostpurs Stadium',
            'nome_foto' => 'spurs.png',
            'historia'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In auctor et neque dignissim condimentum. Vivamus feugiat est id dolor fermentum, sed luctus ligula commodo. ',
            'ano_fundacao' => 2000,
            'tatica'    => '4-2-3-1',
            'user_id' => 61,
            'state_id'   =>  1,
            'cidade_id'   =>  1
        ]);
        Time::create([
            'id'        => 13,
            'name'      => 'Real Sociedad',
            'bairro'  => 'BOYLSTON',
            'rua_numero'  => 'BOYLSTON',
            'nome_foto' => 'sociedad.png',
            'historia'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In auctor et neque dignissim condimentum. Vivamus feugiat est id dolor fermentum, sed luctus ligula commodo. ',
            'ano_fundacao' => 2000,
            'tatica'    => '4-3-3',
            'user_id' => 62,
            'state_id'   =>  1,
            'cidade_id'   =>  1
        ]);
        Time::create([
            'id'        => 14,
            'name'      => 'Sevilla FC',
            'bairro'  => 'SEATTLE',
            'rua_numero'  => 'SEATTLE',
            'nome_foto' => 'sevilla.png',
            'historia'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In auctor et neque dignissim condimentum. Vivamus feugiat est id dolor fermentum, sed luctus ligula commodo. ',
            'ano_fundacao' => 2000,
            'tatica'    => '4-3-1-2',
            'user_id' => 63,
            'state_id'   =>  1,
            'cidade_id'   =>  1
        ]);

        Time::create([
            'id'        => 15,
            'name'      => 'Atlético de Madrid',
            'bairro'  => 'PHOENIX',
            'rua_numero'  => 'PHOENIX',
            'nome_foto' => 'atlet.png',
            'historia'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In auctor et neque dignissim condimentum. Vivamus feugiat est id dolor fermentum, sed luctus ligula commodo. ',
            'ano_fundacao' => 2000,
            'tatica'    => '4-3-3',
            'user_id' => 64,
            'state_id'   =>  1,
            'cidade_id'   =>  1
        ]);
        Time::create([
            'id'        => 16,
            'name'      => 'Getafe FC',
            'bairro'  => 'TUCSON',
            'rua_numero'  => 'TUCSON',
            'nome_foto' => 'getaf.png',
            'historia'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In auctor et neque dignissim condimentum. Vivamus feugiat est id dolor fermentum, sed luctus ligula commodo. ',
            'ano_fundacao' => 2000,
            'tatica'    => '4-1-4-1',
            'user_id' => 65,
            'state_id'   =>  1,
            'cidade_id'   =>  1
        ]);

        Time::create([
            'id'        => 17,
            'name'      => 'Vilarreal',
            'bairro'  => 'MEGASYSTEMS',
            'rua_numero'  => 'MEGASYSTEMS',
            'nome_foto' => 'vilarreal.png',
            'historia'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In auctor et neque dignissim condimentum. Vivamus feugiat est id dolor fermentum, sed luctus ligula commodo. ',
            'ano_fundacao' => 2000,
            'tatica'    => '4-2-3-1',
            'user_id' => 66,
            'state_id'   =>  1,
            'cidade_id'   =>  1
        ]);

        Time::create([
            'id'        => 18,
            'name'      => 'Valencia',
            'bairro'  => 'DRAGRAM',
            'rua_numero'  => 'DRAGRAM',
            'nome_foto' => 'valencia.png',
            'historia'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In auctor et neque dignissim condimentum. Vivamus feugiat est id dolor fermentum, sed luctus ligula commodo. ',
            'ano_fundacao' => 2000,
            'tatica'    => '4-3-3',
            'user_id' => 67,
            'state_id'   =>  1,
            'cidade_id'   =>  1
        ]);

        Time::create([
            'id'        => 19,
            'name'      => 'Granada',
            'bairro'  => 'SMALLSYS',
            'rua_numero'  => 'SMALLSYS',
            'nome_foto' => 'granada.png',
            'historia'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In auctor et neque dignissim condimentum. Vivamus feugiat est id dolor fermentum, sed luctus ligula commodo. ',
            'ano_fundacao' => 2000,
            'tatica'    => '4-3-1-2',
            'user_id' => 68,
            'state_id'   =>  1,
            'cidade_id'   =>  1
        ]);

        Time::create([
            'id'        => 20,
            'name'      => 'Levante',
            'bairro'  => 'CHRIS NISWANDEE',
            'rua_numero'  => 'CHRIS NISWANDEE',
            'nome_foto' => 'levante.png',
            'historia'  => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. In auctor et neque dignissim condimentum. Vivamus feugiat est id dolor fermentum, sed luctus ligula commodo. ',
            'ano_fundacao' => 2000,
            'tatica'    => '4-4-2',
            'user_id' => 69,
            'state_id'   =>  1,
            'cidade_id'   =>  1
        ]);
    }
}
