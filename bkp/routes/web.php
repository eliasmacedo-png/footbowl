<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Categoria;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (strlen(str_replace(url('/'), '', url()->previous())) == 0) {
        return redirect()->route('feed');
    }
        
    return redirect()->route('login');
});

Auth::routes();
Route::get('/support', function () {
    return view('support');
})->name('support');

// Rotas das paginas
Route::get('/home/{id?}', 'HomeController@index')->name('home');

Route::get('/home/{id?}/jogadores', 'HomeController@jogadores')->name('homejogadores');
Route::get('/home/{id?}/jogos', 'HomeController@jogos')->name('homejogos');

Route::get('/busca-box/{string?}', 'HomeController@searchbox')->name('searchbox');


// Rotas do feed
Route::get('/feed', 'PostController@newFeed')->name('feed');

// Route::get('/torneios/{torneioId?}', 'TorneioController@torneiosAtivos')->name('torneio');

Route::get('/conta', 'UserController@show')->name('minhaconta');

// Route::get('/jogos/exibir/{id}', 'JogoController@jogos')->name('jogos');

Route::post('/buscar', 'HomeController@buscar')->name('buscar');

Route::get('/artilharia', 'UserController@artilharia')->name('artilharia');

Route::get('/jogador/show/{id?}', 'PostController@feed')->name('jogadorShow');

// Route::get('/posts', 'PostController@feed')->name('feed');

Route::get('/mensagens/new/{id}', 'MessageController@compose')->name('mensagens.compose');
Route::post('/mensagens/new/{id}', 'MessageController@new')->name('mensagens.create');

Route::get('/mensagens/reply/{id}', 'MessageController@reply')->name('mensagens.reply');
Route::post('/mensagens/reply/{id}', 'MessageController@answer')->name('mensagens.answer');

Route::post('/mensagens/details/{id}', 'MessageController@answerdetails')->name('mensagens.answerdetails');

Route::get('/mensagens/read/{id}', 'MessageController@read')->name('mensagens.read');
Route::get('/mensagens/details/{id}', 'MessageController@detailsMessage')->name('mensagens.details');
Route::get('/mensagens/', 'MessageController@inbox')->name('mensagens.inbox');

Route::get('/chat/new/{id}', 'MessageController@newChat')->name('mensagens.chat-new');

Route::resources([
    'users' => 'UserController',
    'modalidades' => 'ModalidadeController',
    'categorias' => 'CategoriaController',
    'times' => 'TimeController',
    // 'jogadors' => 'JogadorController',
    'campos' => 'CampoController',
    'trofeus' => 'TrofeuController',
    'torneios' => 'TorneioController',
    'jogos' => 'JogoController',
    'posts' => 'PostController',
    'comments' => 'CommentController',
    'shares' => 'ShareController'
]);

Route::get('/rank', function () {
    $user = Auth::user();

    $time = $user ? App\Time::where('user_id', $user->id)->first() : null;

    $times = App\Time::orderBy('pontos', 'DESC')->paginate(20);

    $estados = App\Estado::all();

    $modalidades = App\Modalidade::all();

    $categorias = Categoria::all()->sortByDesc('id');

    return view('times.rank', compact('user', 'time', 'times', 'modalidades', 'estados', 'categorias'));
})->name('rank');

Route::get('/tutoriais', function () {
    return view('tutoriais.index');
})->name('tutoriais');

Route::get('/tutoriais/times', function () {
    return view('tutoriais.times');
})->name('tutoriais.times');

Route::get('/tutoriais/jogadores', function () {
    return view('tutoriais.jogadores');
})->name('tutoriais.jogadores');

Route::get('/tutoriais/jogos', function () {
    return view('tutoriais.jogos');
})->name('tutoriais.jogos');

Route::get('/tutoriais/torneios', function () {
    return view('tutoriais.torneios');
})->name('tutoriais.torneios');

Route::get('/tutoriais/ranking', function () {
    return view('tutoriais.ranking');
})->name('tutoriais.ranking');

Route::get('/tutoriais/mensagens', function () {
    return view('tutoriais.mensagens');
})->name('tutoriais.mensagens');

// Rotas para teste
/*Route::put('/godmode/aceitar/{id}', 'TorneioTimeController@aceitarAll')->name('godmode.aceitar');
Route::put('/godmode/abrir/{id}', 'TorneioTimeController@abrirAll')->name('godmode.abrir');
Route::put('/godmode/results/{id}', 'JogoController@gerarResults')->name('godmode.results');*/


/**
 * Interações
 * Rotas de funções ajax, alteracoes de dados, pesquisas, etc
 */


// Chama a proxima fase do torneio
Route::post('/jogos/matamata/{id}', 'TorneioController@chaveamentoMataMata')->name('jogos.matamata');

// Faz uma pesquisa em torneios por nome, modalidade ou cidade
Route::post('/buscar/torneio', 'TorneioController@buscar')->name('buscar.torneio');

// Faz uma pesquisa em jogadores(classificacao) por nome, modalidade ou cidade
Route::post('/buscar/time', 'TimeController@buscar')->name('buscar.time');

// Faz uma pesquisa em times(classificacao) por nome, modalidade ou cidade
Route::post('/buscar/user', 'UserController@buscar')->name('buscar.user');

// Altera foto do usuario
Route::post('/user/alteraFoto/', 'UserController@alteraFoto')->name('user.alteraFoto');

// Altera foto do torneio
Route::post('/torneios/alteraFoto/{id}', 'TorneioController@alteraFoto')->name('torneios.alteraFoto');

// Altera foto do time
Route::post('/times/alteraFoto/{id}', 'TimeController@alteraFoto')->name('times.alteraFoto');

// Altera capa do time
Route::post('/times/alterarCapa/{id}', 'TimeController@alteraCapa')->name('times.alteraCapa');

// Faz uma pesquisa em jogador por nome e posicao
Route::post('/buscar/jogador', 'UserController@buscarJogador')->name('buscar.jogador');

// Cria Novo jogador
Route::post('/jogador/new', 'UserController@novoJogador')->name('jogador.novo');

// Convida jogador pro time
Route::post('/jogador/convidar', 'UserController@convidarJogador')->name('jogador.convidar');

// Atualiza jogador do time
Route::put('/jogador/atualiza/{id}', 'TimeJogadorController@atualizaJogador')->name('jogador.atualiza');

// Demite jogador do time
Route::put('/jogador/demite/{id}', 'TimeJogadorController@demiteJogador')->name('jogador.demite');

// Aceitar e negar convite para entrar em time
Route::put('/convite/jogador/aceitar/{id}', 'TimeJogadorController@aceitar')->name('timejogador.aceitar');
Route::delete('/convite/jogador/negar/{id}', 'TimeJogadorController@negar')->name('timejogador.negar');

// Contador de views
Route::put('/viewcount/increment', 'MultimidiaController@incrementViewCount');

// Follow e Unfollow
Route::post('/follow/follow', 'FollowController@follow');
Route::delete('/follow/unfollow', 'FollowController@unfollow')->name('follow.unfollow');

// Like e dislike
Route::post('/like/like', 'LikeController@like');
Route::delete('/like/dislike', 'LikeController@dislike');

// Aceitar e negar convite para torneio
Route::put('/convite/aceitar/{id}', 'TorneioTimeController@aceitar')->name('convite.aceitar');
Route::put('/convite/negar/{id}', 'TorneioTimeController@negar')->name('convite.negar');

// Atualizar data e hora do jogo
Route::put('/jogo/data', 'JogoController@atualizaDataHora')->name('jogo.atualiza.data');

// Atualizar campo do jogo
Route::put('/jogo/campo', 'JogoController@atualizaCampo')->name('jogo.atualiza.campo');

// Muda o torneio na home
Route::get('/torneio/table/{torneioId}/{timeId}', 'HomeController@listaTorneio')->name('torneio.table');

// Lista times na catergoria e modalidade selecionada para cadastro de torneio
Route::post('/torneio/times/filtrar', 'TorneioController@filtrarTimes')->name('torneio.filtrar.times');

// Desafio para jogo amistoso
Route::post('/jogo/desafiar', 'JogoController@desafiar')->name('desafio.amistoso');

// Desafio para jogo amistoso
Route::post('/jogo/{id}/editar', 'JogoController@editar')->name('jogo.editar');

// Aceitar e negar convite para jogo amistoso
Route::put('/jogo/desafio/aceitar/{id}', 'JogoController@aceitar')->name('desafio.aceitar');
Route::delete('/jogo/desafio/negar/{id}', 'JogoController@negar')->name('desafio.negar');

// Pós partida, lancar resultado de jogo
Route::put('/jogos/lancar/{id}', 'JogoController@lancarResultado')->name('lancar.resultado');

// Atualiza a badge  do lado do feed
Route::put('/notification', 'UserController@atualizaFeed');

// Atualiza a formacao do time
Route::put('/formacao', 'TimeController@atualizaFormacao')->name('time.formacao');

// Lista as cidades de acordo com o estado
Route::post('/listar/cidades', 'CidadeController@listar')->name('listar.cidades');
