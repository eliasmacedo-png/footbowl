<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(EstadosTableSeeder::class);
        $this->call(CidadesTableSeeder::class);
        $this->call(ModalidadesTableSeeder::class);
        $this->call(CategoriasTableSeeder::class);
        $this->call(UsersTableSeeder::class);
        $this->call(TimesTableSeeder::class);
        // $this->call(JogadorsTableSeeder::class);
        $this->call(TimeJogadorTableSeeder::class);
        $this->call(CamposTableSeeder::class);
        $this->call(TorneiosTableSeeder::class);
        $this->call(TorneioTimesTableSeeder::class);
        $this->call(TrofeusTableSeeder::class);
        $this->call(JogosTableSeeder::class);
        // $this->call(TimeJogoTableSeeder::class);
        $this->call(GolsTableSeeder::class);
        $this->call(CartaosTableSeeder::class);
        $this->call(PostsTableSeeder::class);
        $this->call(MultimidiasTableSeeder::class);
        $this->call(LikesTableSeeder::class);
        $this->call(CommentsTableSeeder::class);
        // $this->call(SharesTableSeeder::class);
        $this->call(FollowsTableSeeder::class);
    }
}
 