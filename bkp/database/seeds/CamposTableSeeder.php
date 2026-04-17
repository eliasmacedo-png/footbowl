<?php

use App\Campo;
use Illuminate\Database\Seeder;

class CamposTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Campo::create([
            'id'        =>  1,
            'name'      =>  'Camp Nou',
            'bairro'  =>  'Espanha',
            'time_id'   =>  1,
            'state_id'   =>  1,
            'cidade_id'   =>  1,
            'foto_nome' => 'default_campo.png',
            'nome_responsavel'  => 'responsavel',
            'contato'  => '999887766'
        ]);

        Campo::create([
            'id'        =>  2,
            'name'      =>  'Santiago Bernabeu',
            'bairro'  =>  'Espanha',
            'time_id'   =>  2,
            'state_id'   =>  2,
            'cidade_id'   =>  1,
            'foto_nome' => 'default_campo.png',
            'nome_responsavel'  => 'responsavel',
            'contato'  => '999887766'
        ]);

        Campo::create([
            'id'        =>  3,
            'name'      =>  'Emirates stadium',
            'bairro'  =>  'Inglaterra',
            'time_id'   =>  3,
            'state_id'   =>  3,
            'cidade_id'   =>  1,
            'foto_nome' => 'default_campo.png',
            'nome_responsavel'  => 'responsavel',
            'contato'  => '999887766'
        ]);

        Campo::create([
            'id'        =>  4,
            'name'      =>  'Villa Park',
            'bairro'  =>  'Inglaterra',
            'time_id'   =>  4,
            'state_id'   =>  4,
            'cidade_id'   =>  1,
            'foto_nome' => 'default_campo.png',
            'nome_responsavel'  => 'responsavel',
            'contato'  => '999887766'
        ]);

        Campo::create([
            'id'        =>  5,
            'name'      =>  'Stamford bridge',
            'bairro'  =>  'Inglaterra',
            'time_id'   =>  5,
            'state_id'   =>  5,
            'cidade_id'   =>  1,
            'foto_nome' => 'default_campo.png',
            'nome_responsavel'  => 'responsavel',
            'contato'  => '999887766'
        ]);

        Campo::create([
            'id'        =>  6,
            'name'      =>  'King Power Stadium',
            'bairro'  =>  'Inglaterra',
            'time_id'   =>  6,
            'state_id'   =>  6,
            'cidade_id'   =>  1,
            'foto_nome' => 'default_campo.png',
            'nome_responsavel'  => 'responsavel',
            'contato'  => '999887766'
        ]);

        Campo::create([
            'id'        =>  7,
            'name'      =>  'Goodison Park',
            'bairro'  =>  'Inglaterra',
            'time_id'   =>  7,
            'state_id'   =>  7,
            'cidade_id'   =>  1,
            'foto_nome' => 'default_campo.png',
            'nome_responsavel'  => 'responsavel',
            'contato'  => '999887766'
        ]);

        Campo::create([
            'id'        =>  8,
            'name'      =>  'Anfield',
            'bairro'  =>  'Inglaterra',
            'time_id'   =>  8,
            'state_id'   =>  8,
            'cidade_id'   =>  1,
            'foto_nome' => 'default_campo.png',
            'nome_responsavel'  => 'responsavel',
            'contato'  => '999887766'
        ]);

        Campo::create([
            'id'        =>  9,
            'name'      =>  'Etihad Stadium',
            'bairro'  =>  'Inglaterra',
            'time_id'   =>  9,
            'state_id'   =>  9,
            'cidade_id'   =>  1,
            'foto_nome' => 'default_campo.png',
            'nome_responsavel'  => 'responsavel',
            'contato'  => '999887766'
        ]);

        Campo::create([
            'id'        =>  10,
            'name'      =>  'Old Trafford',
            'bairro'  =>  'Inglaterra',
            'time_id'   =>  10,
            'state_id'   =>  10,
            'cidade_id'   =>  1,
            'foto_nome' => 'default_campo.png',
            'nome_responsavel'  => 'responsavel',
            'contato'  => '999887766'
        ]);
    }
}
