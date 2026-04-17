<?php

use App\Torneio;
use Illuminate\Database\Seeder;

class TorneiosTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Torneio::create([
            'id'                =>  1,
            'nome'              =>  'BBVA',
            'formato'           =>  'pontoscorridos',
            'bairro'            =>  'Savassi',
            'descricao'         =>  'Pontos corridos espanha',
            'nome_foto'         =>  'default_brasao.png',
            'qtd_times'         =>  5,
            'modalidade_id'     =>  4,
            'categoria_id'      =>  9,
            'user_id'           =>  2,
            'state_id'          =>  1,
            'cidade_id'         =>  1

            // 'nome_brasao'       =>  'default-brasao.png',
            // 'valor_entrada'     =>  100,
            // 'forma_pagamento'   =>  'boleto',
            // 'dados_pagamento'   =>  'lorem ipsum',
            // 'contato'           =>  '999887766',
            // 'inicio_inscricoes' =>  '2019-12-09',
            // 'fim_inscricoes'    =>  '2019-12-13',
            // 'dias_jogo'         =>  'Sabado, Domingo',
        ]);

        Torneio::create([
            'id'                =>  2,
            'nome'              =>  'Brasileirao',
            'formato'           =>  'Pontos corridos',
            'bairro'            =>  'ABC',
            'descricao'         =>  'Torneio brasileiro',
            'nome_foto'         =>  'default_brasao.png',
            'qtd_times'         =>  20,
            'modalidade_id'     =>  4, // Society
            'categoria_id'      =>  9,
            'user_id'           =>  3,
            'state_id'          =>  2,
            'cidade_id'         =>  1

            // 'nome_brasao'       =>  'default-brasao.png',
            // 'valor_entrada'     =>  100,
            // 'forma_pagamento'   =>  'boleto',
            // 'dados_pagamento'   =>  'lorem ipsum sit dolor amet',
            // 'contato'           =>  '999887766',
            // 'inicio_inscricoes' =>  '2020-01-09',
            // 'fim_inscricoes'    =>  '2020-01-15',
            // 'dias_jogo'         =>  'Sabado, Domingo',
        ]);

        Torneio::create([
            'id'                =>  3,
            'nome'              =>  'Copa do Brasil',
            'formato'           =>  'Mata mata',
            'bairro'            =>  'Novo Horizonte',
            'descricao'         =>  'Mata mata até a morte',
            'nome_foto'         =>  'default_brasao.png',
            'qtd_times'         =>  4,
            'modalidade_id'     =>  3, // Futsal
            'categoria_id'      =>  9,
            'user_id'           =>  1,
            'state_id'          =>  3,
            'cidade_id'         =>  1

            // 'nome_brasao'       =>  'default-brasao.png',
            // 'valor_entrada'     =>  300,
            // 'forma_pagamento'   =>  'boleto',
            // 'dados_pagamento'   =>  'lorem ipsum sit dolor amet',
            // 'contato'           =>  '999887766',
            // 'inicio_inscricoes' =>  '2020-01-15',
            // 'fim_inscricoes'    =>  '2020-02-25',
            // 'dias_jogo'         =>  'Segunda, Quarta',
        ]);
        Torneio::create([
            'id'                =>  4,
            'nome'              =>  'Premier league',
            'formato'           =>  'Pontos corridos',
            'bairro'            =>  'InglaterraBairro',
            'descricao'         =>  'Competição inglesa',
            'nome_foto'         =>  'default_brasao.png',
            'qtd_times'         =>  4,
            'modalidade_id'     =>  2, // Fut areia
            'categoria_id'      =>  8,
            'user_id'           =>  4,
            'state_id'          =>  4,
            'cidade_id'         =>  1

            // 'nome_brasao'       =>  'default-brasao.png',
            // 'valor_entrada'     =>  50,
            // 'forma_pagamento'   =>  'boleto',
            // 'dados_pagamento'   =>  'lorem ipsum sit dolor amet',
            // 'contato'           =>  '999887766',
            // 'inicio_inscricoes' =>  '2020-01-09',
            // 'fim_inscricoes'    =>  '2020-03-15',
            // 'dias_jogo'         =>  'Sabado, Domingo',
 
        ]);
        Torneio::create([
            'id'                =>  5,
            'nome'              =>  'Libertadores',
            'formato'           =>  'Mata mata',
            'bairro'            =>  'AmericaBairro',
            'descricao'         =>  'Qualificatorias pro mundial',
            'nome_foto'         =>  'default_brasao.png',
            'qtd_times'         =>  12,
            'modalidade_id'     =>  1, // Fut campo
            'categoria_id'      =>  10,
            'user_id'           =>  5,
            'state_id'          =>  5,
            'cidade_id'         =>  1

            // 'nome_brasao'       =>  'default-brasao.png',
            // 'valor_entrada'     =>  0,
            // 'forma_pagamento'   =>  'boleto',
            // 'dados_pagamento'   =>  'lorem ipsum sit dolor amet',
            // 'contato'           =>  '999887766',
            // 'inicio_inscricoes' =>  '2020-01-09',
            // 'fim_inscricoes'    =>  '2020-02-15',
            // 'dias_jogo'         =>  'Sabado, Domingo',
        ]);
    }
}
