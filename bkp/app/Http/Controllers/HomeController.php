<?php

namespace App\Http\Controllers;

use App\Campo;
use App\Categoria;
use App\Estado;
use App\Follow;
use App\Jogador;
use App\Jogo;
use App\Modalidade;
use App\Multimidia;
use App\Post;
use App\Time;
use App\Gol;
use App\TimeJogador;
use App\Torneio;
use App\TorneioTime;
use App\Trofeu;
use App\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth')->except('index','buscar','searchbox');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index($timeId = null)
    {
        $time = null;
        $user = null;
        $userTime = null;


        if ($timeId != null) {
            $time = Time::findOrFail($timeId);

            $user = User::findOrFail($time->user_id);
        } else {
            $user = Auth::user();
            $time = Time::where('user_id', $user->id)->first();
        }

        if (!$time) {
            return redirect()->route('times.create');
        }

        $jogadores = new Collection();
        $trofeus = new Collection();
        $jogos = new Collection();
        $torneios = new Collection();
        $seguidores = new Collection();
        $seguidos = new Collection();
        $seguidosUser = new Collection();
        $seguidosTime = new Collection();
        $torneioAtivo = new Collection();
        $jogosTorneioAtivo = new Collection();
        $posts = new Collection();
        $fotos = new Collection();
        $videos = new Collection();
        $jogos = new Collection();
        $jogosFuturos = new Collection();

        if ($time != null) {
            $userTime = User::where('time_id', $time->id)->first();

            // $jogadoresId = TimeJogador::where('time_id', $time->id)->pluck('user_id');

            $jogadores = User::join('time_jogador', function ($join) use ($time) {
                $join->on('users.id', 'time_jogador.user_id')
                    ->where('time_jogador.time_id', $time->id);
            })->select('users.*', 'time_jogador.*', 'users.nome_foto as nome_foto', 'time_jogador.nome_foto as nome_foto_2')->get();

            $trofeus = Trofeu::where('time_id', $time->id)->get();

            $jogos = Jogo::where('resultado', "!=", NULL)
                ->where(function ($query) use ($time) {
                    return $query
                        ->where('time_id', $time->id)
                        ->orWhere('time_desafiado_id', $time->id);
                })
                ->select('jogos.id', 'jogos.data as data', 'jogos.horario', 'jogos.time_gols', 'jogos.time_penaltys', 'jogos.time_desafiado_penaltys', 'jogos.time_desafiado_gols', 'jogos.torneio_id as torneio_id', 'jogos.resultado as resultado', 'time_id', 'time_desafiado_id', DB::raw('CONCAT(data, " ", horario) as published_at'))
                ->orderBy('data', 'DESC')
                ->get();

            $jogosFuturos = Jogo::where('resultado', NULL)
                ->where(DB::raw('CONCAT(data, " ", horario)'), '>', DB::raw('now()'))
                ->where(function ($query) use ($time) {
                    return $query
                        ->where('time_id', $time->id)
                        ->orWhere('time_desafiado_id', $time->id);
                })
                ->select('jogos.id', 'jogos.data as data', 'jogos.horario', 'jogos.torneio_id as torneio', 'jogos.resultado as resultado', 'time_id', 'time_desafiado_id')
                ->orderBy('data', 'ASC')
                ->get();

            // $jogos = Jogo::whereIn('jogos.id', $timeJogo->pluck('jogo_id'))->leftJoin('time_jogo', 'jogos.id', 'time_jogo.jogo_id')
            // ->leftJoin('times', 'time_jogo.time_id', 'times.id')
            // ->select('jogos.data as data', 'torneio_id as torneio', 'jogos.resultado as resultado', 'times.name as time_desafiado')
            // ->orderBy('data', 'DESC')
            // ->get();


            // $torneios = $torneioAtivoQuery->first();
        }

        if ($userTime != null) {

            $seguidores = Follow::where('seguido_id', $userTime->id)
                ->join('users', 'follows.seguidor_id', 'users.id')
                ->get();

            //TIME PODE SEGUIR???? 
            /*
        $seguidosUser = Follow::with('seguido')->where([['seguidor_id', $time->id], ['users.time_id', null]])
            ->join('users', 'follows.seguido_id', 'users.id')
            ->get();

        $seguidosTime = Follow::with('seguido')->where([['seguidor_id', $time->id], ['users.time_id', '!=', null]])
            ->join('users', 'follows.seguido_id', 'users.id')
            ->get();

        $seguidos = $seguidosUser->merge($seguidosTime);
        */
            //TIME PODE SEGUIR????


            $posts = Post::with(['comment', 'comment.responsavel', 'responsavel', 'like'])
                ->where('posts.responsavel_id', $userTime->id)
                ->orderBy('published_at', 'DESC')
                ->get();

            if ($posts) {
                $fotos = Multimidia::whereIn('post_id', $posts->pluck('id'))->where('tipo', 'image')->get();
                $videos = Multimidia::whereIn('post_id', $posts->pluck('id'))->where('tipo', 'video')->get();
            }

            foreach ($jogos as $jogo) {
                $posts->push($jogo);
            }

            $posts->sortByDesc('published_at');
        }

        $modalidades = Modalidade::all();
        $categorias = Categoria::all()->sortByDesc('id');

        $isThisUser = false;

        if (Auth::user() && $user->id == Auth::user()->id) {
            $isThisUser = true;
        }

        $timesProx = Time::where('cidade_id', $user->cidade_id)->orderBy('pontos')->get()->take(5);

        $estados = Estado::all();
        $campo = Campo::where('time_id', $time->id)->first();

        return view('home', compact('user', 'time', 'campo', 'jogadores', 'trofeus', 'jogos', 'timesProx', 'jogosFuturos', 'torneios', 'seguidores', 'seguidosUser', 'seguidosTime', 'seguidos', 'jogosTorneioAtivo', 'posts', 'fotos', 'videos', 'modalidades', 'categorias', 'isThisUser', 'userTime', 'estados'));
    }

    public function jogadores($timeId = null)
    {
        $time = Time::where('id', $timeId)->first();
        $jogadores = new Collection();
        if ($time != null) {
            $jogadoresId = TimeJogador::where('time_id', $time->id)->pluck('user_id');
            $jogadores = User::with('gol')->whereIn('users.id', $jogadoresId)->leftJoin('time_jogador', 'users.id', 'time_jogador.user_id')->select('users.*', 'time_jogador.*', 'users.id as id')->get();
        }

        $convites = new Collection();
        if ($time) {
            $convites = TorneioTime::where([['time_id', $time->id], ['status', 'aberto']])->get();
        }

        $jogosLancar = Jogo::where([['user_id', Auth::user()->id], ['data', '<', DB::raw('now()')], ['resultado', null]])->get();

        return view('homeJogadores', compact('jogadores', 'convites', 'jogosLancar', 'time'));
    }

    public function jogos($timeId = null)
    {
        $user = Auth::user();

        $time = Time::where('id', $timeId)->first();

        if (!$time)
            abort(404);

        $jogos = new Collection();
        $jogosFuturos = new Collection();
        $convites = new Collection();
        if ($time) {

            $jogos = Jogo::where('resultado', "!=", NULL)
                ->where(function ($query) use ($time) {
                    return $query
                        ->where('time_id', $time->id)
                        ->orWhere('time_desafiado_id', $time->id);
                })
                ->select('jogos.id', 'jogos.data as data', 'jogos.horario', 'jogos.time_gols', 'jogos.time_desafiado_gols', 'jogos.torneio_id as torneio', 'jogos.resultado as resultado', 'time_id', 'time_desafiado_id')
                ->orderBy('data', 'DESC')
                ->get();

            $jogosFuturos = Jogo::where('resultado', NULL)
                ->where('data', '>', DB::raw('now()'))
                ->where(function ($query) use ($time) {
                    return $query
                        ->where('time_id', $time->id)
                        ->orWhere('time_desafiado_id', $time->id);
                })
                ->select('jogos.id', 'jogos.data as data', 'jogos.horario', 'jogos.torneio_id as torneio', 'jogos.resultado as resultado', 'time_id', 'time_desafiado_id')
                ->orderBy('data', 'ASC')
                ->get();

            $convites = TorneioTime::where([['time_id', $time->id], ['status', 'aberto']])->get();
        }

        $jogosLancar = Jogo::where([['user_id', $user->id], ['data', '<', DB::raw('now()')], ['resultado', null]])->get();
        return view('homeJogos', compact('user', 'time', 'jogos', 'jogosFuturos', 'jogosLancar', 'convites'));
    }

    public function listaTorneio($torneioId = null, $timeId = null)
    {
        $torneio = Torneio::where('id', $torneioId)->where('status', 'andamento')->first();
        $times = TorneioTime::with('torneio', 'torneio.jogos')->where('torneio_id', $torneioId)->get();
        $jogos = Jogo::where('torneio_id', $torneioId)->orderByDesc('data')->get();

        $formato = $torneio->formato;

        $saiuGrupos = false;
        foreach ($jogos as $jogo) {
            if ($formato == "misto" && ($jogo->where('grupo', 'campeao')->where('torneio_id', $torneioId)->count() > 0 || $jogo->where('grupo', 'semi')->where('torneio_id', $torneioId)->count() > 0 || $jogo->where('grupo', 'quartas')->where('torneio_id', $torneioId)->count() > 0 || $jogo->where('grupo', 'oitavas')->where('torneio_id', $torneioId)->count() > 0 || $jogo->where('grupo', 'final')->where('torneio_id', $torneioId)->count() > 0)) {
                $saiuGrupos = true;
            }
        }
        if ($formato == 'misto' && $saiuGrupos) {
            $formato = 'matamata';
        }

        $tagMontada = '<div style="width:100%; display:flex; justify-content:center;text-align: center;align-items:center;flex-direction:column; margin: 12px 0;">';
        $tagMontada .= '<h3 class="text-muted" style="font-weight: 300;">' . $torneio->nome . '</h3>';
        $tagMontada .= '<h4 class="text-muted" style="margin-top: 0;">Em Andamento</h4></div>';
        $tagMontada .= '<div id="table-pontos-corridos" style="width: 100%;">';
        if ($formato == 'pontoscorridos') {
            $tagMontada .= '<table style="width: 100%;"><tbody><tr>
            <td style="width: 3px; padding-top: 2px;"></td>
            <td style="width: 2%; min-width: 28px; padding-top: 2px;"></td>
            <td style="width: 60%; min-width: 200px; padding-top: 2px;"></td>
            <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
            <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
            <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
            <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
            <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
            <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
            <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
            <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
            </tr><tr><th class="titulo-table-jogos"><div class="time-passa"></div></th> <th class="titulo-table-jogos"><div class="time-passa"></div></th> <th class="titulo-table-jogos"><div style="text-align:left;">Clube</div><th class="titulo-table-jogos"><div>Pts</div></th><th class="titulo-table-jogos"><div>PJ</div></th><th class="titulo-table-jogos"><div>VIT</div></th><th class="titulo-table-jogos">  <div>E</div> </th><th class="titulo-table-jogos"> <div>DER</div></th> <th class="titulo-table-jogos"><div>GP</div></th> <th class="titulo-table-jogos"><div>GC</div> </th><th class="titulo-table-jogos"><div>SG</div> </th> </tr>';

            if ($times->count() > 0) {
                $contPosicao = 1;
                foreach ($times->sortBy(function ($item) {
                    return $item->gol_feitos . '-' . $item->gol_sofridos;
                })->sortByDesc('pontos') as $time) {
                    $tagMontada .= '<tr class="line-table-jogo"><td class="time-table-jogo"><div class="indicador-passa indicador-verde"></div></td><td class="time-table-jogo" style="text-align: center;"><span>' . $contPosicao . '</span></td><td class="time-table-jogo"><a href="/home/' . $time->time->id  . '"><div class="content-time-table-jogo"><div class="foto-time-table-jogo" style="background-image:';
                    $contPosicao++;
                    $tagMontada .= 'url(' . asset('storage/user/' . $time->time->nome_foto) . ')"></div>';
                    $tagMontada .= '<span>' . $time->time->name . '</span>';
                    $tagMontada .= '</div></a></td><td class="time-table-jogo">';
                    $tagMontada .= '<span>' . ($time->pontos ? $time->pontos : 0) . '</span>';
                    $tagMontada .= '</td><td class="time-table-jogo">';
                    $tagMontada .= '<span>' . (($jogos->where('time_id', $time->time->id)->where('resultado', '!=', NULL)->count()) + ($jogos->where('time_desafiado_id', $time->time->id)->where('resultado', '!=', NULL)->count())) . '</span>';
                    $tagMontada .= '</td><td class="time-table-jogo">';
                    $tagMontada .= '<span>' . (($jogos->where('time_id', $time->time->id)->where('resultado', 'Vitoria')->count()) + ($jogos->where('time_desafiado_id', $time->time->id)->where('resultado', 'Derrota')->count())) . '</span>';
                    $tagMontada .= '</td><td class="time-table-jogo">';
                    $tagMontada .= '<span>' . ($jogos->where('time_id', $time->time->id)->where('resultado', 'Empate')->count() + $jogos->where('time_desafiado_id', $time->time->id)->where('resultado', 'Empate')->count()) . '</span>';
                    $tagMontada .= '</td><td class="time-table-jogo">';
                    $tagMontada .= '<span>' . (($jogos->where('time_id', $time->time->id)->where('resultado', 'Derrota')->count()) + ($jogos->where('time_desafiado_id', $time->time->id)->where('resultado', 'Vitoria')->count())) . '</span>';
                    $tagMontada .= '</td><td class="time-table-jogo">';
                    $tagMontada .= '<span>' . ($time->gol_feitos ? $time->gol_feitos : 0) . '</span>';
                    $tagMontada .= '</td><td class="time-table-jogo">';
                    $tagMontada .= '<span>' . ($time->gol_sofridos ? $time->gol_sofridos : 0) . '</span>';
                    $tagMontada .= '</td><td class="time-table-jogo">';
                    $tagMontada .= '<span>' . ($time->gol_feitos - $time->gol_sofridos) ? ($time->gol_feitos - $time->gol_sofridos) : 0 . '</span>';
                    $tagMontada .= '</td></tr>';
                }
            }
        } else if ($formato == 'misto') {
            $grupos = [];
            foreach ($jogos as $jogo) {
                if ($jogo['grupo'] != 'oitavas' && $jogo['grupo'] != 'quartas' && $jogo['grupo'] != 'semi' && $jogo['grupo'] != 'final') {
                    if (!in_array($jogo['grupo'], $grupos)) {
                        array_push($grupos, $jogo['grupo']);
                    }
                }
            }

            for ($i = 0; $i < count($grupos); $i++) {
                $tagMontada .=   '<table style="width: 100%; margin-bottom: 20px;">
                        <tbody>
                            <tr>
                                <td style="width: 4%; min-width: 24px; padding-top: 2px;"></td>
                                <td style="width: 35%; min-width: 200px; padding-top: 2px;"></td>
                                <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
                                <td style="width: 10%; min-width: 85px; padding-top: 2px;"></td>
                            </tr>
                            <tr><th></th><th style="text-align: left;"><span style="font-size: 16px;line-height: 24px;font-weight: bold;color: rgba(0,0,0,.87);font-family:arial, sans-serif;">Grupo ';
                $tagMontada .= $grupos[$i];
                $tagMontada .= '</span> </th></tr>
                            <tr><th class="titulo-table-jogos"><div class="time-passa"></div></th><th class="titulo-table-jogos"><div>Clube</div>
                </th><th class="titulo-table-jogos"><div>Pts</div></th><th class="titulo-table-jogos"><div>PJ</div></th><th class="titulo-table-jogos"><div>VIT</div></th><th class="titulo-table-jogos"><div>E</div></th><th class="titulo-table-jogos"><div>DER</div></th><th class="titulo-table-jogos"><div>GP</div></th><th class="titulo-table-jogos"><div>GC</div></th><th class="titulo-table-jogos"><div>SG</div></th><th class="titulo-table-jogos"><div>Partidas</div></th></tr>';
                $resultado = 'Empate';
                if (count($times)) {
                    foreach ($times->sortByDesc(function ($item) {
                        return $item->gol_feitos . '-' . $item->gol_sofridos;
                    })->sortByDesc('pontos') as $time)
                        if ($time->grupo()[0]['grupo'] == $grupos[$i]) {
                            $jogosInner = $jogos->where('grupo', '!=', 'oitavas')->where('grupo', '!=', 'quartas')->where('grupo', '!=', 'semi')->where('grupo', '!=', 'final');
                            $jogosTime = $jogosInner->where('time_id', $time->time->id);
                            $jogosTime2 =  $jogosInner->where('time_desafiado_id', $time->time->id);
                            $jogosTime = $jogosTime->merge($jogosTime2);
                            $jogosTime = $jogosTime->sortByDesc('data');

                            $tagMontada .= '<tr class="line-table-jogo"><td class="time-table-jogo"><div class="indicador-passa"></div></td><td class="time-table-jogo"><div class="content-time-table-jogo"><div class="foto-time-table-jogo" style="background-image:';
                            $tagMontada .= 'url(' . asset('storage/user/' . $time->time->nome_foto) . ')"></div><span>';
                            $tagMontada .= $time->time->name;
                            $tagMontada .= '</span></div></td><td class="time-table-jogo"><span>';
                            $tagMontada .= ($time->pontos ? $time->pontos : 0);
                            $tagMontada .= '</span></td><td class="time-table-jogo"><span>';
                            $tagMontada .= ($jogosInner->where('time_id', $time->time->id)->where('resultado', '!=', NULL)->count()) + ($jogosInner->where('time_desafiado_id', $time->time->id)->where('resultado', '!=', NULL)->count());
                            $tagMontada .= '</span></td><td class="time-table-jogo"><span>';
                            $tagMontada .= ($jogosInner->where('time_id', $time->time->id)->where('resultado', 'Vitoria')->count()) + ($jogosInner->where('time_desafiado_id', $time->time->id)->where('resultado', 'Derrota')->count());
                            $tagMontada .= '</span></td><td class="time-table-jogo"><span>';
                            $tagMontada .= $jogosInner->where('time_id', $time->time->id)->where('resultado', 'Empate')->count() + $jogosInner->where('time_desafiado_id', $time->time->id)->where('resultado', 'Empate')->count();
                            $tagMontada .= '</span></td><td class="time-table-jogo"><span>';
                            $tagMontada .= ($jogosInner->where('time_id', $time->time->id)->where('resultado', 'Derrota')->count()) + ($jogosInner->where('time_desafiado_id', $time->time->id)->where('resultado', 'Vitoria')->count());
                            $tagMontada .= '</span></td><td class="time-table-jogo"><span>';
                            $tagMontada .= ($time->gol_feitos ? $time->gol_feitos : 0);
                            $tagMontada .= '</span></td><td class="time-table-jogo"><span>';
                            $tagMontada .= ($time->gol_sofridos ? $time->gol_sofridos : 0);
                            $tagMontada .= '</span></td><td class="time-table-jogo"><span>' . (($time->gol_feitos - $time->gol_sofridos) ? ($time->gol_feitos - $time->gol_sofridos) : 0) . '</span>';
                            $tagMontada .= '</td><td class="time-table-jogo"><div class="partidas-table-circles">';
                            foreach ($jogos->where('time_id', $time->time->id)->merge($jogos->where('time_desafiado_id', $time->time->id)) as $jogo) {
                                $resultado = $jogo['resultado'];
                                $result = $resultado;
                                if ($jogo->time_desafiado->id == $time->time->id) {
                                    if ($resultado == 'Vitoria') {
                                        $result = 'Derrota';
                                    } else if ($resultado == 'Derrota') {
                                        $result = 'Vitoria';
                                    }
                                }
                                switch ($result) {
                                    case ('Vitoria'):
                                        $tagMontada .= '<div class="partida-vitoria-circle"><i class="fas fa-check"></i></div>';
                                        break;
                                    case ('Derrota'):
                                        $tagMontada .= '<div class="partida-derrota-circle">
                                                   <i class="fas fa-times"></i>
                                               </div>';
                                        break;
                                    case ('Empate'):
                                        $tagMontada .= '<div class="partida-empate-circle">
                                               <i class="fas fa-minus"></i>
                                           </div>';
                                        break;
                                    default:
                                        $tagMontada .= '<div class="circle-partida"></div>';
                                        break;
                                }
                            }
                            $tagMontada .= '</div></td></tr>';
                        }
                }
            }
            $tagMontada .= '</tbody></table>';
        } else if ($formato == 'matamata') {
            if ($times->count() > 0) {
                $grupos = [];

                foreach ($times as $time) {
                    $timeAtualJogos = $time->torneio->jogos->where('time_desafiado_id', $time->time->id)->merge($time->torneio->jogos->where('time_id', $time->time->id));
                    foreach ($timeAtualJogos->sortBy('id') as $timeAtualJogo) {
                        switch ($timeAtualJogo->grupo) {
                            case ('campeao'):
                                $time->grupo = 1;
                                array_push($grupos, 1);
                                break;
                            case ('final'):
                                $time->grupo = 2;
                                array_push($grupos, 2);
                                break;
                            case ('semi'):
                                $time->grupo = 3;
                                array_push($grupos, 3);
                                break;
                            case ('quartas'):
                                $time->grupo = 4;
                                array_push($grupos, 4);
                                break;
                            case ('oitavas'):
                                $time->grupo = 5;
                                array_push($grupos, 5);
                                break;
                            default:
                                $time->grupo = 6;
                                array_push($grupos, 6);
                                break;
                        }
                    }
                }
                $tagMontada .= '<table style="width: 100%;"><tbody><tr>
        <td style="width: 4%; min-width: 24px; padding-top: 2px;"></td>
        <td style="width: 50%; min-width: 200px; padding-top: 2px;"></td>
        <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
        <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
        <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
        <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
        <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
        <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
        <td style="width: 4.5%; min-width: 32px; padding-top: 2px;"></td>
        </tr><tr><th class="titulo-table-jogos"><div class="time-passa"></div></th><th class="titulo-table-jogos"><div>Clube</div><th class="titulo-table-jogos"><div>PJ</div></th><th class="titulo-table-jogos"><div>VIT</div></th><th class="titulo-table-jogos">  <div>E</div> </th><th class="titulo-table-jogos"> <div>DER</div></th> <th class="titulo-table-jogos"><div>GP</div></th> <th class="titulo-table-jogos"><div>GC</div> </th><th class="titulo-table-jogos"><div>SG</div> </th> </tr>';
                $contP = 0;
                foreach ($times->sortBy(function ($item) {
                    return $item->gol_feitos . '-' . $item->gol_sofridos;
                })->sortBy('grupoNovo') as $time) {

                    $tagMontada .= '<tr class="line-table-jogo"><td class="time-table-jogo">';
                    if ((in_array(1, $grupos) &&  $contP < 1) || (!(in_array(1, $grupos)) && in_array(2, $grupos) &&  $contP < 2) || (!(in_array(2, $grupos)) && in_array(3, $grupos) &&  $contP < 4) || (!(in_array(3, $grupos)) && in_array(4, $grupos) &&  $contP < 8) || (!(in_array(4, $grupos)) && in_array(5, $grupos) &&  $contP < 16)) {
                        $tagMontada .= '<div class="indicador-passa indicador-verde">';
                    } else {
                        $tagMontada .= '<div style="width: 3px;height: 46px;background-color: #fff;">';
                    }
                    $tagMontada .= '</div></td><td class="time-table-jogo"><div class="content-time-table-jogo"><div class="foto-time-table-jogo" style="background-image:';
                    $tagMontada .= 'url(' . asset('storage/user/' . $time->time->nome_foto) . ')"></div>';
                    $tagMontada .= '<span>' . $time->time->name . '</span>';
                    $tagMontada .= '</div></td>';
                    $tagMontada .= '<td class="time-table-jogo">';
                    $tagMontada .= '<span>' . (($jogos->where('time_id', $time->time->id)->where('resultado', '!=', NULL)->count()) + ($jogos->where('time_desafiado_id', $time->time->id)->where('resultado', '!=', NULL)->count())) . '</span>';
                    $tagMontada .= '</td><td class="time-table-jogo">';
                    $tagMontada .= '<span>' . (($jogos->where('time_id', $time->time->id)->where('resultado', 'Vitoria')->count()) + ($jogos->where('time_desafiado_id', $time->time->id)->where('resultado', 'Derrota')->count())) . '</span>';
                    $tagMontada .= '</td><td class="time-table-jogo">';
                    $tagMontada .= '<span>' . ($jogos->where('time_id', $time->time->id)->where('resultado', 'Empate')->count() + $jogos->where('time_desafiado_id', $time->time->id)->where('resultado', 'Empate')->count()) . '</span>';
                    $tagMontada .= '</td><td class="time-table-jogo">';
                    $tagMontada .= '<span>' . (($jogos->where('time_id', $time->time->id)->where('resultado', 'Derrota')->count()) + ($jogos->where('time_desafiado_id', $time->time->id)->where('resultado', 'Vitoria')->count())) . '</span>';
                    $tagMontada .= '</td><td class="time-table-jogo">';
                    $tagMontada .= '<span>' . ($time->gol_feitos ? $time->gol_feitos : 0) . '</span>';
                    $tagMontada .= '</td><td class="time-table-jogo">';
                    $tagMontada .= '<span>' . ($time->gol_sofridos ? $time->gol_sofridos : 0) . '</span>';
                    $tagMontada .= '</td><td class="time-table-jogo">';
                    $tagMontada .= '<span>' . ($time->gol_feitos - $time->gol_sofridos) ? ($time->gol_feitos - $time->gol_sofridos) : 0 . '</span>';
                    $tagMontada .= '</td></tr>';
                    $contP++;
                }
            }
            $tagMontada .= '<style>
            #table-pontos-corridos tr th:nth-last-child(-n+7), #table-pontos-corridos tr td:nth-last-child(-n+7) {
                text-align: center !important;
            }
            #table-pontos-corridos tr th:nth-child(-n+2), #table-pontos-corridos tr td:nth-child(-n+2) {
                text-align: left !important;
            }</style>';
        }
        $tagMontada .= '</div>';
        return $tagMontada;
    }

    public function buscar(Request $request)
    {
        $user = Auth::user();
        $string = $request->text;

        $users = User::withCount('follow')
            ->doesntHave("timeJogador")->where([['users.torneio_id', NULL], ['users.time_id', NULL], ['users.isjogador', false]])
            ->whereRaw("name like concat('%', '$string', '%')
                order by 
                    name like concat('$string', '%') desc,
                    ifnull(nullif(instr(name, concat(' ', '$string')), 0), 99999),
                    ifnull(nullif(instr(name, '$string'), 0), 99999), name;")
            ->get();

        $users = $users->sortByDesc('follow_count');


        $jogadores = User::where(function ($query) {
            $query->whereHas("timeJogador", function ($q) {
                $q->whereIn('status', [1, 2, 5, 6]);
            })->orWhere('users.isjogador', true);
        })->where([['users.torneio_id', NULL], ['users.time_id', NULL]])
            ->whereRaw("name like concat('%', '$string', '%')
                order by 
                    name like concat('$string', '%') desc,
                    ifnull(nullif(instr(name, concat(' ', '$string')), 0), 99999),
                    ifnull(nullif(instr(name, '$string'), 0), 99999), name;")
            ->get();

        $times = new Collection();
        $times = Time::whereRaw("name like concat('%', '$string', '%')
        order by 
          name like concat('$string', '%') desc,
          ifnull(nullif(instr(name, concat(' ', '$string')), 0), 99999),
          ifnull(nullif(instr(name, '$string'), 0), 99999), name;")
            ->get();

        $torneios = new Collection();
        $torneios = Torneio::whereRaw("nome like concat('%', '$string', '%')
        order by 
            nome like concat('$string', '%') desc,
            ifnull(nullif(instr(nome, concat(' ', '$string')), 0), 99999),
            ifnull(nullif(instr(nome, '$string'), 0), 99999), nome;")
            ->get();

        // if ($user->state_id != null) {
        //     if ($jogadores->count() == 0) {
        //         $jogadores = User::withCount('follow')->whereHas("timeJogador", function ($q) {
        //             $q->whereIn('status', [1, 2, 5, 6]);
        //         })->where([['tipo', 'user'], ['state_id', $user->state_id]])->orderByDesc('follow_count')->take(50)->get();
        //     }
        //     if ($times->count() == 0) {
        //         $times = Time::withCount('followers')->where('state_id', $user->state_id)->orderByDesc('followers_count')->take(50)->get();
        //     }
        // }

        $modalidades = Modalidade::all();
        $request->flash();


        return view('busca.busca', compact('users', 'jogadores', 'times', 'user', 'string', 'modalidades', 'torneios'));

        /*
        * MATCH AGAINST METHOD, NEEDS ORDERBY
        *
        $users = User::where([['torneio_id', NULL], ['time_id', NULL]])->whereRaw("MATCH(name) AGAINST( '$string' IN BOOLEAN MODE)")->get();

        $times = Time::whereRaw("MATCH(name) AGAINST( '$string' IN BOOLEAN MODE)")->get();

        $torneios = Torneio::whereRaw("MATCH(nome) AGAINST( '$string' IN BOOLEAN MODE)")->get();
        */
    }

    public function searchbox($string)
    {
        if (!$string)
            abort(404);

        $user = Auth::user();

        $users = User::withCount('follow')
            ->doesntHave("timeJogador")
            ->leftJoin('time_jogador', 'users.id', '=', 'time_jogador.user_id')->leftJoin('times', 'time_jogador.time_id', '=', 'times.id')
            ->where([['users.torneio_id', NULL], ['users.time_id', NULL], ['users.isjogador', false]])
            ->whereRaw("users.name like concat('%', '$string', '%')
            order by 
                users.name like concat('$string', '%') desc,
                ifnull(nullif(instr(users.name, concat(' ', '$string')), 0), 99999),
                ifnull(nullif(instr(users.name, '$string'), 0), 99999), users.name;")
            ->selectRaw('users.*')
            ->get();

        $times = Time::whereRaw("times.name like concat('%', '$string', '%')
            order by 
                times.name like concat('$string', '%') desc,
                ifnull(nullif(instr(times.name, concat(' ', '$string')), 0), 99999),
                ifnull(nullif(instr(times.name, '$string'), 0), 99999), times.name;")
            ->selectRaw('times.*')
            ->get();

        $jogadores = User::leftJoin('time_jogador', 'users.id', '=', 'time_jogador.user_id')->leftJoin('times', 'time_jogador.time_id', '=', 'times.id')
            ->where([['users.isjogador', true]])
            ->whereRaw("users.name like concat('%', '$string', '%')
            order by 
                users.name like concat('$string', '%') desc,
                ifnull(nullif(instr(users.name, concat(' ', '$string')), 0), 99999),
                ifnull(nullif(instr(users.name, '$string'), 0), 99999), users.name;")
            ->selectRaw('users.*')
            ->get();

        $torneios = Torneio::whereRaw("torneios.nome like concat('%', '$string', '%')
            order by 
                torneios.nome like concat('$string', '%') desc,
                ifnull(nullif(instr(torneios.nome, concat(' ', '$string')), 0), 99999),
                ifnull(nullif(instr(torneios.nome, '$string'), 0), 99999), torneios.nome;")
            ->selectRaw('torneios.*')
            ->get();

        $arr = array('users' => $users->unique(), 'times' => $times->unique(), 'jogadores' => $jogadores->unique(), 'torneios' => $torneios->unique());

        echo json_encode($arr);
    }
}
