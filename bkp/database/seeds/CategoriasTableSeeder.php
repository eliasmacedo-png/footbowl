<?php

use App\Categoria;
use Illuminate\Database\Seeder;

class CategoriasTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Categoria::create([
            'id'        =>  1,
            'name'      =>  'Fraldinha',
            'descricao' =>  '7 a 9 anos'
        ]);

        Categoria::create([
            'id'        =>  2,
            'name'      =>  'Dente de leite',
            'descricao' =>  '10 a 11 anos'
        ]);

        Categoria::create([
            'id'        =>  3,
            'name'      =>  'Pré-mirim',
            'descricao' =>  '11 a 12 anos'
        ]);

        Categoria::create([
            'id'        =>  4,
            'name'      =>  'Mirim',
            'descricao' =>  '12 a 13 anos'
        ]);

        Categoria::create([
            'id'        =>  5,
            'name'      =>  'Infantil',
            'descricao' =>  '14 a 15 anos'
        ]);

        Categoria::create([
            'id'        =>  6,
            'name'      =>  'Infanto-juvenil',
            'descricao' =>  '15 a 16 anos'
        ]);

        Categoria::create([
            'id'        =>  7,
            'name'      =>  'Juvenil',
            'descricao' =>  '17 a 18 anos'
        ]);

        Categoria::create([
            'id'        =>  8,
            'name'      =>  'Júnior',
            'descricao' =>  '17 a 20 anos'
        ]);

        Categoria::create([
            'id'        =>  9,
            'name'      =>  'Adulto',
            'descricao' =>  '20 anos em diante'
        ]);

        Categoria::create([
            'id'        =>  10,
            'name'      =>  'Veterano',
            'descricao' =>  'A partir dos 40 anos'
        ]);
    }
}
 