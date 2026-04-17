<?php

namespace App\Http\Controllers;

use App\Follow;
use App\Jogo;
use App\Gol;
use App\Cartao;
use App\Assistencia;
use App\Defesa;
use App\Multimidia;
use App\Post;
use App\Time;
use App\Torneio;
use App\TorneioTime;
use App\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['newFeed', 'feed']);
    }

    public function index()
    {
        return $this->feed(Auth::user()->id);
    }

    public function store(Request $request)
    {
        if ($request->descricao == null && $request->arquivo == null) {
            return redirect()->back()
                ->withErrors('Não é possível fazer um post vazio')
                ->withInput();
        }

        //tratamento dos dados da imagem
        $fileName = null;
        $boo = false;
        $tipoArray = [];
        $fileNameArray = [];

        if ($request->arquivo != null) {

            $imagemimes = ['image/png', 'image/bmp', 'image/jpeg', 'image/gif']; //Add more mimes that you want to support
            $videomimes = ['video/mp4', 'video/quicktime']; //Add more mimes that you want to support

            // Realiza a validacao de todos os arquivos  
            for ($i = 0; $i < sizeof($request->arquivo); $i++) {

                if (sizeof($request->arquivo) > 3)
                    return redirect()->back()
                        ->withErrors("Um post pode ter no máximo 3 arquivos!");

                $getID3 = new \getID3;
                $file = $getID3->analyze($request->arquivo[$i]);
                // Validate image
                if (in_array($file['mime_type'], $imagemimes)) {

                    if ($this->formatBytes($file['filesize'], 'M') > 4)
                        return redirect()->back()
                            ->withErrors("O arquivo de imagem é muito grande! O tamanho máximo é 4MB");

                    array_push($tipoArray, 'image');
                }
                //Validate video
                else if (in_array($file['mime_type'], $videomimes)) {

                    if ($this->formatBytes($file['filesize'], 'M') > 20)
                        return redirect()->back()
                            ->withErrors("O arquivo de vídeo é muito grande! O tamanho máximo é 20MB");

                    if ($file['playtime_seconds'] > 180)
                        return redirect()->back()
                            ->withErrors("O vídeo não pode ter mais de 3 minutos!");

                    array_push($tipoArray, 'video');
                } else
                    return redirect()->back()
                        ->withErrors("O arquivo precisa ser uma imagem ou um vídeo!");
            }

            for ($i = 0; $i < sizeof($request->arquivo); $i++) {

                $fileName = 'post-' . date("Y_m_d-H_i_s-") . 'user-' . Auth::id() . '-mult-' . $i . '.' . $request->arquivo[$i]->getClientOriginalExtension();

                $upload = Storage::putFileAs('public/multimidia', $request->arquivo[$i], $fileName);

                if (!$upload) {
                    return redirect()
                        ->back()
                        ->with('error', 'Falha ao fazer upload')
                        ->withInput();
                }

                array_push($fileNameArray, $fileName);
            }

            $boo = true;
        }

        $post = new Post();

        $post->descricao = $request->descricao;
        if ($request->isTime) {
            $post->responsavel_id = Auth::user()->time->userFantasma->id;
        } else {
            $post->responsavel_id = Auth::user()->id;
        }
        $post->published_at = DB::raw('now()');

        $post->save();

        if ($boo) {
            for ($i = 0; $i < sizeof($request->arquivo); $i++) {

                $multimdia = new Multimidia();

                $multimdia->post_id = $post->id;
                $multimdia->nome_arquivo = $fileNameArray[$i];
                $multimdia->tipo = $tipoArray[$i];

                $multimdia->save();
            }
        }

        $users = User::leftJoin('follows', 'users.id', 'follows.seguidor_id')->where('follows.seguido_id', Auth::user()->id)->select('users.expo_id')->get();
        $expo_list = array_values(array_filter($users->pluck('expo_id')->toArray()));

        (new NotificationController)->send($expo_list, 'Footbowl', Auth::user()->name . ' acabou de fazer um post! 🚀');

        return redirect()->back();
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        $post->delete();

        return redirect()->back()
            ->withSuccess('Post excluído com sucesso');
    }

    public function feed($userId = null)
    {
        $user = null;

        if($userId==0){ return redirect()->route('login'); }

        $user = User::findOrFail($userId);

        $myUser = Auth::user();

        if ($user->time_id != null || $user->torneio_id != null)
            abort(404);


        $time = $myUser ? Time::where('user_id', $myUser->id)->first() : null;

        $timeUser = Time::whereIn('id', $user->timeJogador->whereIn('status', [1, 2, 5, 6])->pluck('time_id'))->first();

        $posts = Post::with(['comment', 'comment.responsavel', 'responsavel', 'like', 'share'])
            ->where('posts.responsavel_id', $userId)
            ->orderBy('published_at', 'DESC')
            ->get();

        $followList = Follow::where('seguidor_id', $user->id)->get();
        $followingList = Follow::where('seguido_id', $user->id)->get();

        $fotos = new Collection();
        $videos = new Collection();
        if ($posts) {
            $fotos = Multimidia::whereIn('post_id', $posts->pluck('id'))->where('tipo', 'image')->get();
            $videos = Multimidia::whereIn('post_id', $posts->pluck('id'))->where('tipo', 'video')->get();
        }

        $emAlta = Post::with(['comment', 'comment.responsavel', 'responsavel', 'like', 'share'])
            ->withCount('like')
            ->orderBy('like_count', 'DESC')
            ->paginate(200);

        $posts = $posts->sortByDesc('published_at');

        $timesProx = $myUser ? Time::where('cidade_id', $myUser->cidade_id)->orderBy('pontos')->get()->take(5) : (new Time)->newCollection();

        $torneiosRecentes = $myUser ? Torneio::where('state_id', $myUser->state_id)->where('status', 'pretorneio')->orderByDesc('created_at')->get()->take(5) : (new Torneio)->newCollection();

        $torneiosAnd = $myUser ? Torneio::where('state_id', $myUser->state_id)->where('status', 'andamento')->orderByDesc('created_at')->get()->take(5) : (new Torneio)->newCollection();

        $torneios = new Collection();
        if ($timeUser)
            $torneios = TorneioTime::where('time_id', $timeUser->id)->get();

        $assists = Assistencia::where('user_id', $user->id)->get();

        $yellows = Cartao::where('user_id', $user->id)->where('tipo', 'Amarelo')->get();

        $reds = Cartao::where('user_id', $user->id)->where('tipo', 'Vermelho')->get();

        $defesas = Defesa::where('user_id', $user->id)->get();

        return view('jogador.show', compact('user', 'followList', 'followingList', 'time', 'timeUser', 'posts', 'emAlta', 'fotos', 'videos', 'timesProx', 'torneiosRecentes',  'torneiosAnd', 'torneios', 'defesas', 'assists', 'yellows', 'reds'));
    }

    public function newFeed($userId = null)
    {
        $user = Auth::user();

        // Handle requests where user is not logged
        if (!$user) {
            $user = null;
            $followList = new Collection();
            $followingList = new Collection();
            $emAlta = new Collection();
            $postJogos = new Collection();
            $postTorneios = new Collection();

            $posts = Post::with(['comment', 'comment.responsavel', 'responsavel', 'like', 'share'])
                ->withCount('like')
                ->orderBy('published_at', 'DESC')
                ->paginate(5);

            $fotos = new Collection();
            $videos = new Collection();

            $timesProx = Time::orderBy('pontos')->paginate(5);

            $jogadoresProx = User::leftJoin('time_jogador', 'users.id', '=', 'time_jogador.user_id')->leftJoin('times', 'time_jogador.time_id', '=', 'times.id')
                ->where([['users.isjogador', true]])
                ->selectRaw('users.*')
                ->paginate(5);
            $torneiosRecentes = Torneio::where('status', 'pretorneio')->orderByDesc('created_at')->get()->take(5);
            $torneiosAnd = Torneio::where('status', 'andamento')->orderByDesc('created_at')->get()->take(5);

            $minhasFotos = new Collection();
            $meusVideos = new Collection();

            return view('posts.index', compact(
                    'user', 'followList', 'followingList', 
                    'posts', 'postJogos', 'postTorneios',
                    'emAlta', 'fotos', 'videos', 'timesProx',
                    'torneiosRecentes',  'torneiosAnd', 'minhasFotos', 'meusVideos', 'jogadoresProx'));
        }

        // Handle requests where user is logged

        $time = Time::where('user_id', Auth::user()->id)->first();

        $timeUser = Time::where('user_id', $user->id)->first();

        $follow = Follow::where('seguidor_id', $user->id)->get();

        $followList = $follow;
        $followingList = Follow::where('seguido_id', $user->id)->get();

        $posts = Post::with(['comment', 'comment.responsavel', 'responsavel', 'like', 'share'])
            ->whereIn('posts.responsavel_id', $follow->pluck('seguido_id'))
            ->OrWhere('posts.responsavel_id', '=', $user->id)
            ->orderBy('published_at', 'DESC')
            ->get();

        $meusPosts = Post::where('responsavel_id', $user->id)
            ->orderBy('published_at', 'DESC')
            ->get();

        $fotos = new Collection();
        $videos = new Collection();
        if ($posts) {
            $fotos = Multimidia::whereIn('post_id', $posts->pluck('id'))->where('tipo', 'image')->get();
            $videos = Multimidia::whereIn('post_id', $posts->pluck('id'))->where('tipo', 'video')->get();
        }

        $minhasFotos = new Collection();
        $meusVideos = new Collection();
        if ($meusPosts) {
            $minhasFotos = Multimidia::whereIn('post_id', $meusPosts->pluck('id'))->where('tipo', 'image')->get();
            $meusVideos = Multimidia::whereIn('post_id', $meusPosts->pluck('id'))->where('tipo', 'video')->get();
        }

        // Cria um array com os ids dos times que o usuario segue
        $arr = [];
        foreach (User::with('timeFantasma')->whereIn('id', $follow->where('tipo', 'time')->pluck('seguido_id'))->get()  as $value) {
            array_push($arr, $value->timeFantasma->id);
        }

        $jogos = Jogo::where(function ($query) use ($arr) {
            return $query
                ->whereIn('time_id', $arr)
                ->orWhereIn('time_desafiado_id', $arr);
        })->where('jogos.grupo', '!=', 'Desafiado')
            ->select('jogos.*', DB::raw('CONCAT ( jogos.data, " ",jogos.horario ) as published_at'))
            ->get();

        // Cria um array com os ids dos torneios que o usuario segue
        $array = [];
        foreach (User::with('torneioFantasma')->whereIn('id', $follow->where('tipo', 'torneio')->pluck('seguido_id'))->get()  as $value) {
            array_push($array, $value->torneioFantasma->id);
        }

        $jogosTorneio = Jogo::whereIn('torneio_id', $array)->where('resultado', '!=', NULL)->select('jogos.*', DB::raw('CONCAT ( jogos.data, " ",jogos.horario ) as published_at'))->get();

        $postJogos = new Collection();
        $postTorneios = new Collection();

        if ($user->cidade_id) {
            $postJogos = Jogo::with('campo')->where('resultado', '!=', NULL)->leftJoin('campos', 'jogos.campo_id', 'campos.id')->where('campos.cidade_id', $user->cidade_id)->select('jogos.*', DB::raw('CONCAT ( jogos.data, " ",jogos.horario ) as published_at'))->paginate(5);

            $postTorneios = Jogo::with('torneio')->where('resultado', '!=', NULL)->leftJoin('torneios', 'jogos.torneio_id', 'torneios.id')->where('torneios.cidade_id', $user->cidade_id)->select('jogos.*', DB::raw('CONCAT ( jogos.data, " ",jogos.horario ) as published_at'))->paginate(5);
        }

        $emAlta = Post::with(['comment', 'comment.responsavel', 'responsavel', 'like', 'share'])
            ->withCount('like')
            ->orderBy('like_count', 'DESC')
            ->orderBy('published_at', 'DESC')
            ->take(20)
            ->get();


        foreach ($jogos as $jogo) {
            $posts->push($jogo);
        }
        
        foreach ($jogosTorneio as $jogo) {
            $posts->push($jogo);
        }

        foreach ($emAlta as $jogo) {
            $posts->push($jogo);
        }

        $posts = $posts->unique()->sortByDesc('published_at')->paginate(5);
        
        
        // $posts = $posts->sortByDesc('published_at');
        // dd($posts);

        $timesProx = Time::
            whereRelation('userFantasma', function ($query) use ($follow){
                return $query->whereNotIn('id', $follow->where('tipo', 'time')->pluck('seguido_id'));
            })
            ->where('cidade_id', $user->cidade_id)
            ->orderBy('pontos')
            ->paginate(5);

        $jogadoresProx = User::leftJoin('time_jogador', 'users.id', '=', 'time_jogador.user_id')->leftJoin('times', 'time_jogador.time_id', '=', 'times.id')
            ->where([['users.isjogador', true]])
            ->where('users.cidade_id', $user->cidade_id)
            ->whereNotIn('users.id', $follow->where('tipo', 'user')->pluck('seguido_id'))
            ->selectRaw('users.*')
            ->paginate(5);

        $torneiosRecentes = Torneio::where('state_id', $user->state_id)->where('status', 'pretorneio')->orderByDesc('created_at')->get()->take(5);

        $torneiosAnd = Torneio::where('state_id', $user->state_id)->where('status', 'andamento')->orderByDesc('created_at')->get()->take(5);
        return view('posts.index', compact('user', 'followList', 'followingList', 'time', 'timeUser', 'posts', 'postJogos', 'postTorneios', 'emAlta', 'fotos', 'videos', 'timesProx', 'torneiosRecentes',  'torneiosAnd', 'minhasFotos', 'meusVideos', 'jogadoresProx'));
    }

    private function formatBytes($bytes, $to, $decimal_places = 2)
    {
        $formulas = array(
            'K' => number_format($bytes / 1024, $decimal_places),
            'M' => number_format($bytes / 1048576, $decimal_places),
            'G' => number_format($bytes / 1073741824, $decimal_places)
        );
        return isset($formulas[$to]) ? $formulas[$to] : 0;
    }
}
