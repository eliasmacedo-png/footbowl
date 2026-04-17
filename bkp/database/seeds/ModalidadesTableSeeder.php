<?php

use App\Modalidade;
use Illuminate\Database\Seeder;

class ModalidadesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Modalidade::create([
            'id'        =>  1,
            'descricao' =>  'Futebol de Campo',
            'qtd_titulares'=>11,
            'qtd_reservas'=>11  
        ]);

        Modalidade::create([
            'id'        =>  2,
            'descricao' =>  'Futebol de Areia',
            'qtd_titulares'=>3,
            'qtd_reservas'=>3
        ]);

        Modalidade::create([
            'id'        =>  3,
            'descricao' =>  'Futebol de Salão',
            'qtd_titulares'=>5,
            'qtd_reservas'=>5
        ]);

        Modalidade::create([
            'id'        =>  4,
            'descricao' =>  'Futebol Society',
            'qtd_titulares'=>5,
            'qtd_reservas'=>5
        ]);
    } 
} 