<?php

namespace App\Http\Controllers;

use App\Assistencia;
use App\Cartao;
use App\Defesa;
use App\Gol;
use App\Categoria;
use App\Jogo;
use App\Modalidade;
use App\Time;
use App\Torneio;
use App\TorneioTime;
use App\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\TorneioController;
use App\Trofeu;

class JogoController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'show']);
    }

    public function store(Request $request)
    {
        $regras = [
            'data'      =>  'required',
            'horario'   =>  'required',
            'campo'     =>  'required',
            'time1'     =>  'required',
            'time2'     =>  'required'
        ];
        $msg = [
            'data.required'     =>  'Marque uma data!',
            'horario.required'  =>  'Escolha um horário!',
            'campo.required'    =>  'Escolha um campo!',
            'time1.required'    =>  'São necessários dois times!',
            'time2.required'    =>  'São necessários dois times!',
        ];
        $request->validate($regras, $msg);

        if ($request->time1 == $request->time2) {
            return redirect()->back()
                ->withInput()
                ->withErrors('Escolha dois times diferentes!');
        }

        if (strtotime($request->data) < strtotime("+1 Hours")) {
            return redirect()->back()
                ->withInput()
                ->withErrors('É preciso marcar um jogo com pelo menos um dia de antecedência!');
        }

        $jogo = new Jogo();

        $jogo->data = $request->data;
        $jogo->horario = $request->horario;
        $jogo->campo_id = ($request->campo == '0') ? null : $request->campo;
        $jogo->time_id = $request->time1;
        $jogo->time_desafiado_id = $request->time2;

        $jogo->save();

        return redirect()->back()
            ->withSuccess('Jogo criado com sucesso');
    }

    public function show($id)
    {
        $jogo = Jogo::with('gol', 'cartao')->findOrFail($id);
        $user = Auth::user();

        $time = $user ? Time::where('user_id', $user->id)->first() : null;
        $convites = new Collection();
        if ($time) {
            $convites = TorneioTime::where([['time_id', $time->id], ['status', 'aberto']])->get();
        }

        $jogosLancar = $user ? Jogo::where([['user_id', $user->id], ['data', '<', DB::raw('now()')], ['resultado', null]])->get() : null;

        $jogosMandante = Jogo::where([['time_id', $jogo->time->id], ['resultado', '!=', null]])->orWhere([['time_desafiado_id', $jogo->time->id], ['resultado', '!=', null]])->orderBy('data', 'DESC')->orderBy('horario', 'DESC')->take(10)->get();

        $jogosVisitante = Jogo::where([['time_id', $jogo->time_desafiado->id], ['resultado', '!=', null]])->orWhere([['time_desafiado_id', $jogo->time_desafiado->id], ['resultado', '!=', null]])->orderBy('data', 'DESC')->orderBy('horario', 'DESC')->take(10)->get();

        $jogosMandanteCasa = Jogo::where([['time_id', $jogo->time->id], ['resultado', '!=', null], ['data', '<', $jogo->data], ['id', '!=', $jogo->id]])->orderBy('data', 'DESC')->orderBy('horario', 'DESC')->take(5)->get();

        $jogosVisitanteFora = Jogo::where([['time_desafiado_id', $jogo->time_desafiado->id], ['resultado', '!=', null], ['data', '<', $jogo->data], ['id', '!=', $jogo->id]])->orderBy('data', 'DESC')->orderBy('horario', 'DESC')->take(5)->get();

        return view('jogos.show', compact('jogo', 'jogosMandante', 'jogosVisitante', 'jogosMandanteCasa', 'jogosVisitanteFora', 'user', 'time', 'convites', 'jogosLancar'));
    }

    public function atualizaDataHora(Request $request)
    {
        $json = $request->all();

        $jogo = Jogo::findOrFail($json['pk']);

        $data = substr($json['value'], 0, 10);
        $horario = substr($json['value'], 10);

        if ($jogo->resultado != NULL)
            return response("Não é possível mudar a data de um jogo que já aconteceu", 400);

        if (Jogo::where([['campo_id', $jogo->campo_id], ['data', $data], ['horario', $horario]])->count() > 0)
            return response("Já existe um jogo neste campo e nessa data e horario marcado", 400);

        if ($data < date('Y-m-d', strtotime('+1 Hours')))
            return response("Não é possível marcar um jogo com menos de 1 dia de antecedência", 400);

        $jogo->data = $data;
        $jogo->horario = $horario;

        $jogo->update();

        return response()->json($jogo);
    }

    public function atualizaCampo(Request $request)
    {
        $json = $request->all();

        $jogo = Jogo::findOrFail($json['pk']);

        $campo = $json['value'] !== '0' ? $json['value'] : null;

        if ($jogo->resultado != NULL)
            return response("Não é possível mudar a data de um jogo que já aconteceu", 400);

        if ($campo && Jogo::where([['campo_id', $campo], ['data', $jogo->data], ['horario', $jogo->horario]])->count() > 0)
            return response("Já existe um jogo neste campo e nessa data e horario marcado", 400);

        $jogo->campo_id = $campo;

        $jogo->update();

        return response()->json($jogo);
    }

    public function lancarResultado(Request $request, $id)
    {
        $jogo = Jogo::findOrFail($id);

        $regras = [
            'gols_time'             =>  'required',
            'gols_time_desafiado'   =>  'required',
            'campo'   =>  'required',
            'horario'   =>  'required'
        ];
        $msg = [
            'gols_time.required'            =>  'Preencha o resultado!',
            'gols_time_desafiado.required'  =>  'Preencha o resultado!',
            'campo.required'  =>  'Selecione o campo da partida!',
            'horario.required'  =>  'Preencha o horario da partida!',
        ];
        $request->validate($regras, $msg);

        $resultado = $request->gols_time > $request->gols_time_desafiado ? 'Vitoria' : ($request->gols_time < $request->gols_time_desafiado ? 'Derrota' : 'Empate');

        $possib = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'Amistoso'];
        if ($resultado == 'Empate' && !in_array($jogo->grupo, $possib))
            return redirect()->back()
                ->withErrors('Um jogo de mata mata não pode terminar em empate!');

        $jogo->time_gols = ($request->gols_time > 0) ? ltrim($request->gols_time, '0') : '0';
        $jogo->time_desafiado_gols = ($request->gols_time_desafiado > 0) ? ltrim($request->gols_time_desafiado, '0') : '0';
        $jogo->campo_id = ($request->campo == '0') ? null : $request->campo;
        $jogo->horario = $request->horario;
        $jogo->resultado = $resultado;
        $jogo->time_penaltys = $request->time_penaltys ? ltrim($request->time_penaltys, '0') : null;
        $jogo->time_desafiado_penaltys = $request->time_desafiado_penaltys ? ltrim($request->time_desafiado_penaltys, '0') : null;

        if ($jogo->time_penaltys && !$jogo->time_desafiado_penaltys) {
            $jogo->time_desafiado_penaltys = '0';
        }

        if ($jogo->time_desafiado_penaltys && !$jogo->time_penaltys) {
            $jogo->time_penaltys = '0';
        }


        $jogo->update();

        $allJogadoresTime = $jogo->time->timeJogador->pluck('user_id');
        $allJogadoresTimeDesafiado = $jogo->time_desafiado->timeJogador->pluck('user_id');

        User::whereIn('id', $allJogadoresTime)->orWhereIn('id', $allJogadoresTimeDesafiado)->update(['qtde_jogos' => DB::raw('qtde_jogos + 1')]);

        $qtdeGolsMandante = 0;
        $qtdeGolsVisitante = 0;
        if ($request->jogador) {

            for ($i = 0; $i < sizeof($request->jogador); $i++) {
                $acao = $request->acao[$i];
                $jogador = User::findOrFail($request->jogador[$i]);
                $tempo = $request->tempo[$i];
                $time = $jogador->timeJogador->whereIn('status', [1, 2])->first()->time;

                if ($acao == 'gol') {
                    $gol = new Gol();
                    $gol->jogo_id = $jogo->id;
                    $gol->user_id = $jogador->id;
                    $gol->time_id = $time->id;
                    $gol->tempo = $tempo;
                    $gol->save();

                    if ($time->id == $jogo->time_id)
                        $qtdeGolsMandante++;
                    else
                        $qtdeGolsVisitante++;

                    continue;
                }

                if ($acao == 'assistencia') {
                    $assistencia = new Assistencia();
                    $assistencia->jogo_id = $jogo->id;
                    $assistencia->user_id = $jogador->id;
                    $assistencia->time_id = $time->id;
                    $assistencia->tempo = $tempo;
                    $assistencia->save();
                    continue;
                }

                if ($acao == 'defesa') {
                    $defesa = new Defesa();
                    $defesa->jogo_id = $jogo->id;
                    $defesa->user_id = $jogador->id;
                    $defesa->time_id = $time->id;
                    $defesa->tempo = $tempo;
                    $defesa->save();
                    continue;
                }

                if ($acao == 'vermelho') {
                    $cartao = new Cartao();
                    $cartao->jogo_id = $jogo->id;
                    $cartao->user_id = $jogador->id;
                    $cartao->time_id = $time->id;
                    $cartao->tipo = 'Vermelho';
                    $cartao->tempo = $tempo;
                    $cartao->save();
                    continue;
                }

                if ($acao == 'amarelo') {
                    $cartao = new Cartao();
                    $cartao->jogo_id = $jogo->id;
                    $cartao->user_id = $jogador->id;
                    $cartao->time_id = $time->id;
                    $cartao->tipo = 'Amarelo';
                    $cartao->tempo = $tempo;
                    $cartao->save();
                    continue;
                }
            }
        }


        if ($jogo->torneio_id != NULL) {

            // Time mandante
            $torneioTime = TorneioTime::where([['torneio_id', $jogo->torneio_id], ['time_id', $jogo->time_id]])->first();

            $pontos = $torneioTime->pontos;
            $golsFeitos = $torneioTime->gol_feitos + $qtdeGolsMandante;
            $golsSofridos = $torneioTime->gol_sofridos + $qtdeGolsVisitante;

            if ($resultado == 'Vitoria')
                $pontos += 3;
            else if ($resultado == 'Empate')
                $pontos += 1;

            TorneioTime::where([['torneio_id', $jogo->torneio_id], ['time_id', $jogo->time_id]])->update(['pontos' => $pontos, 'gol_feitos' => $golsFeitos, 'gol_sofridos' => $golsSofridos]);


            // Time visitante
            $torneioTime = TorneioTime::where([['torneio_id', $jogo->torneio_id], ['time_id', $jogo->time_desafiado_id]])->first();

            $pontos = $torneioTime->pontos;
            $golsFeitos = $torneioTime->gol_feitos + $qtdeGolsVisitante;
            $golsSofridos = $torneioTime->gol_sofridos + $qtdeGolsMandante;

            if ($resultado == 'Derrota')
                $pontos += 3;
            else if ($resultado == 'Empate')
                $pontos += 1;

            TorneioTime::where([['torneio_id', $jogo->torneio_id], ['time_id', $jogo->time_desafiado_id]])->update(['pontos' => $pontos, 'gol_feitos' => $golsFeitos, 'gol_sofridos' => $golsSofridos]);

            // Cria um trofeu relativo ao torneio
            if ($jogo->grupo == 'final') {
                $trofeu = new Trofeu();

                $trofeu->name = $jogo->torneio->nome . ' - ' . $jogo->torneio->modalidade->descricao;
                $trofeu->ano = date('Y');
                $trofeu->torneio_id = $jogo->torneio_id;
                $trofeu->time_id = $resultado == 'Vitoria' ? $jogo->time_id : $jogo->time_desafiado_id;

                $trofeu->save();

                Torneio::where('id', $jogo->torneio_id)->update(['status' => 'finalizado']);
            }


            // Passa de fase automaticamente
            if (Jogo::where([['torneio_id', $jogo->torneio_id], ['resultado', NULL]])->count() == 0) {
                $torneio = Torneio::findOrFail($jogo->torneio_id);



                // Chama o chaveamento do torneio
                if ($torneio->formato == 'matamata' || $torneio->formato == 'misto')
                    $data = $this->chaveamentoMataMata($torneio->id);
            }
        } else {

            if ($resultado == 'Vitoria') {
                Time::where('id', $jogo->time_id)->update(['pontos' => DB::raw('pontos + 3')]);
            } else if ($resultado == 'Derrota') {
                Time::where('id', $jogo->time_desafiado_id)->update(['pontos' => DB::raw('pontos + 3')]);
            } else {
                Time::where('id', $jogo->time_desafiado_id)->update(['pontos' => DB::raw('pontos + 1')]);
                Time::where('id', $jogo->time_id)->update(['pontos' => DB::raw('pontos + 1')]);
            }
        }

        // Cria um post para o jogo
        /* 
        $desc = NULL;
        $post = new Post();
        $post->descricao = $desc;
        $post->responsavel_id = $jogo->torneio_id != NULL ? $jogo->torneio->user->id : $jogo->user_id;
        $post->jogo_id = $jogo->id;
        $post->published_at = $jogo->data . ' ' . $jogo->horario;
        
        $post->save();
        */

        return redirect()->back()
            ->withSuccess('Jogo lançado com sucesso');
    }

    public function index(Request $request)
    {
        $categoria = $request->categoria;
        $user = Auth::user();

        $jogos = new Collection();
        $jogosFuturos = new Collection();

        $jogosCampo = Jogo::where([['resultado', "!=", NULL],['times.modalidade_id', 1]])
            ->leftJoin('torneios', 'jogos.torneio_id', 'torneios.id')
            ->leftJoin('times', 'jogos.time_id', 'times.id')
            ->when($categoria, function ($query) use ($categoria) {
                return $query->where('times.categoria_id', $categoria);
            })
            ->select('times.modalidade_id', 'jogos.id', 'jogos.data as data', 'jogos.horario', 'jogos.time_penaltys', 'jogos.time_desafiado_penaltys', 'jogos.time_gols', 'jogos.time_desafiado_gols', 'jogos.torneio_id as torneio', 'jogos.resultado as resultado', 'time_id', 'time_desafiado_id')
            ->orderBy('data', 'DESC')
            ->paginate(200);

        $jogosAreia = Jogo::where([['resultado', "!=", NULL],['times.modalidade_id', 2]])
            ->leftJoin('torneios', 'jogos.torneio_id', 'torneios.id')
            ->leftJoin('times', 'jogos.time_id', 'times.id')
            ->when($categoria, function ($query) use ($categoria) {
                return $query->where('times.categoria_id', $categoria)->where('times.modalidade_id', 2);
            })
            ->select('times.modalidade_id', 'jogos.id', 'jogos.data as data', 'jogos.horario', 'jogos.time_penaltys', 'jogos.time_desafiado_penaltys', 'jogos.time_gols', 'jogos.time_desafiado_gols', 'jogos.torneio_id as torneio', 'jogos.resultado as resultado', 'time_id', 'time_desafiado_id')
            ->orderBy('data', 'DESC')
            ->paginate(200);

        $jogosSociety = Jogo::where([['resultado', "!=", NULL],['times.modalidade_id', 3]])
            ->leftJoin('torneios', 'jogos.torneio_id', 'torneios.id')
            ->leftJoin('times', 'jogos.time_id', 'times.id')
            ->when($categoria, function ($query) use ($categoria) {
                return $query->where('times.categoria_id', $categoria)->where('times.modalidade_id', 3);
            })
            ->select('times.modalidade_id', 'jogos.id', 'jogos.data as data', 'jogos.horario', 'jogos.time_penaltys', 'jogos.time_desafiado_penaltys', 'jogos.time_gols', 'jogos.time_desafiado_gols', 'jogos.torneio_id as torneio', 'jogos.resultado as resultado', 'time_id', 'time_desafiado_id')
            ->orderBy('data', 'DESC')
            ->paginate(200);

        $jogosSalao = Jogo::where([['resultado', "!=", NULL],['times.modalidade_id', 4]])
            ->leftJoin('torneios', 'jogos.torneio_id', 'torneios.id')
            ->leftJoin('times', 'jogos.time_id', 'times.id')
            ->when($categoria, function ($query) use ($categoria) {
                return $query->where('times.categoria_id', $categoria)->where('times.modalidade_id', 4);
            })
            ->select('times.modalidade_id', 'jogos.id', 'jogos.data as data', 'jogos.horario', 'jogos.time_penaltys', 'jogos.time_desafiado_penaltys', 'jogos.time_gols', 'jogos.time_desafiado_gols', 'jogos.torneio_id as torneio', 'jogos.resultado as resultado', 'time_id', 'time_desafiado_id')
            ->orderBy('data', 'DESC')
            ->paginate(200);

        $jogosFuturos = Jogo::where('resultado', NULL)
            ->where('data', '>', DB::raw('now()'))
            ->leftJoin('torneios', 'jogos.torneio_id', 'torneios.id')
            ->leftJoin('times', 'jogos.time_id', 'times.id')
            ->when($categoria, function ($query) use ($categoria) {
                return $query->where('times.categoria_id', $categoria);
            })
            ->select('times.modalidade_id', 'jogos.id', 'jogos.data as data', 'jogos.horario', 'jogos.torneio_id as torneio', 'jogos.resultado as resultado', 'time_id', 'time_desafiado_id')
            ->orderBy('data', 'ASC')
            ->take(200)
            ->get();

        $modalidades = Modalidade::all();

        $categorias = Categoria::all()->sortByDesc('id');

        return view('times.jogos', compact('user', 'jogosCampo', 'jogosAreia', 'jogosSalao', 'jogosSociety', 'jogosFuturos', 'modalidades', 'categorias'));
    }

    // FUNCOES PARA JOGO AMISTOSO
    public function desafiar(Request $request)
    {
        $regras = [
            'data'      =>  'required',
            'horario'   =>  'required',
            'time'      =>  'required'
        ];
        $msg = [
            'data.required'     =>  'Marque uma data!',
            'horario.required'  =>  'Escolha um horário!',
            'time.required'     =>  'São necessários dois times!'
        ];

        $request->validate($regras, $msg);

        if (strtotime($request->data) < strtotime("+1 Hours")) {
            return redirect()->back()
                ->withInput()
                ->withErrors('É preciso marcar um jogo com pelo menos um dia de antecedência!');
        }

        $time = Auth::user()->time;

        $jogosVal = Jogo::where([['time_id', $time->id], ['time_desafiado_id', $request->time], ['torneio_id', null], ['data', '>', DB::raw('now()')]])
            ->orWhere([['time_id', $request->time], ['time_desafiado_id', $time->id], ['torneio_id', null], ['data', '>', DB::raw('now()')]])
            ->count();

        if ($jogosVal > 0) {
            return redirect()->back()
                ->withInput()
                ->withErrors('Você já tem um amistoso marcado com esse time!');
        }

        $jogo = new Jogo();

        $jogo->data = $request->data;
        $jogo->horario = $request->horario;
        $jogo->campo_id = null;
        $jogo->time_id = $time->id;
        $jogo->time_desafiado_id = $request->time;
        $jogo->user_id = Auth::id();
        $jogo->grupo = 'Desafiado';

        $jogo->save();

        return redirect()->back()
            ->withSuccess('Time desafiado!');
    }

    public function editar($id, Request $request)
    {
        $regras = [
            'data'      =>  'required',
            'horario'   =>  'required',
            'campo'     =>  'required',
        ];

        $msg = [
            'data.required'     =>  'Marque uma data!',
            'horario.required'  =>  'Escolha um horário!',
            'campo.required'    =>  'Escolha um campo!',
        ];

        $request->validate($regras, $msg);

        if (strtotime($request->data) < strtotime("+1 Hours")) {
            return redirect()->back()
                ->withInput()
                ->withErrors('É preciso marcar um jogo com pelo menos um dia de antecedência!');
        }


        $jogo = Jogo::findOrFail($id);

        $jogo->data = $request->data;
        $jogo->horario = $request->horario;
        $jogo->campo_id = ($request->campo == '0') ? null : $request->campo;

        $jogo->update();

        return redirect()->back()
            ->withSuccess('Partida atualizada!');
    }

    public function aceitar($id)
    {
        $jogo = Jogo::findOrFail($id);
        $jogo->grupo = 'Amistoso';
        $jogo->update();

        $expo_id = $jogo->time_desafiado->user->expo_id;

        (new NotificationController)->send($expo_id, 'Footbowl', Auth::user()->name . ' aceitou seu desafio! 😎');

        return redirect()->back();
    }

    public function negar($id)
    {
        $jogo = Jogo::findOrFail($id);
        $expo_id = $jogo->time_desafiado->user->expo_id;

        (new NotificationController)->send($expo_id, 'Footbowl', Auth::user()->name . ' recusou seu desafio! 🤣');
        $jogo->delete();

        return redirect()->back();
    }

    // FUNCOES DE TORNEIO, PARA GERAR A PROXIMA FASE DO TORNEIO 
    private function chaveamentoMataMata($torneioId)
    {
        $timeGrupoPontos = new Collection();
        $torneio = Torneio::findOrFail($torneioId);

        $jogosValidados = Jogo::where([['torneio_id', $torneio->id], ['resultado', NULL]])->count();
        if ($jogosValidados > 0) {
            return redirect()->back()
                ->withErrors('Existem jogos pendentes nesta fase do torneio...');
        }

        $filteredTime = new Collection();
        $finalTimes = new Collection();

        $qtdTimes = $torneio->times->count();;

        $eliminatoria = false;

        $qtdeGrupos = 0;
        if ($qtdTimes <= 4)
            $qtdeGrupos = 1;
        else if ($qtdTimes <= 8)
            $qtdeGrupos = 2;
        else if ($qtdTimes <= 12)
            $qtdeGrupos = 3;
        else if ($qtdTimes <= 16)
            $qtdeGrupos = 4;
        else if ($qtdTimes <= 20)
            $qtdeGrupos = 5;
        else if ($qtdTimes <= 24)
            $qtdeGrupos = 6;
        else if ($qtdTimes <= 28)
            $qtdeGrupos = 7;
        else if ($qtdTimes <= 32)
            $qtdeGrupos = 8;


        for ($i = 0; $i < $qtdeGrupos; $i++) {

            $grupo = $this->alfabetizer($i);

            $jogos = Jogo::where('torneio_id', $torneioId)->get();
            $timeGrupo = new Collection();

            if ($jogos->count() == 0) {
                $eliminatoria = true;
                break;
            }

            // Cria um array com o id do time e o grupo que ele pertence
            foreach ($jogos as $jogo) {

                if ($timeGrupo->contains('time_id', $jogo->time_id)) {
                } else {
                    $array = ['time_id' => $jogo->time_id, 'grupo' => $jogo->grupo];
                    $timeGrupo->push($array);
                }

                if ($timeGrupo->contains('time_id', $jogo->time_desafiado_id)) {
                } else {
                    $array = ['time_id' => $jogo->time_desafiado_id, 'grupo' => $jogo->grupo];
                    $timeGrupo->push($array);
                }
            }

            $torTime = TorneioTime::where('torneio_id', $torneioId)->get();

            $timeGrupoPontos = new Collection();
            // Adiciona o campo pontos dentro do array anterior
            foreach ($torTime as $time) {

                $index = 0;
                foreach ($timeGrupo as $aux) {
                    if ($aux['time_id'] == $time->time->id) {
                        break;
                    }
                    $index++;
                }


                $array = [
                    'time_id' => $timeGrupo[$index]['time_id'],
                    'grupo' => $timeGrupo[$index]['grupo'],
                    'saldo' => ($time->gol_feitos - $time->gol_sofridos),
                    'pontos' => $time->pontos
                ];

                $timeGrupoPontos->push($array);
            }
        }
        $tgp = $timeGrupoPontos->sortBy('grupo');
        if ($tgp->count() > 0) {
            if ($tgp[0]['pontos'] != null) {

                for ($j = 0; $j < $qtdeGrupos; $j++) {

                    $grupo = $this->alfabetizer($j);

                    $aux = $tgp->where('grupo', $grupo)->sortByDesc('saldo')->sortByDesc('pontos');
                    $aux->pop();
                    $aux->pop();

                    $filteredTime->push($aux);
                }
                $filteredTime = $filteredTime->flatten(1);
            } else {
                $filteredTime = $tgp;
            }
        }
        $possib = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
        // Remove os times que perderam alguma partida na fase eliminatório do torneio

        foreach ($filteredTime as $value) {
            $val = true;
            foreach ($jogos as $jg) {
                if ($value['time_id'] == $jg->time_id && $jg->resultado == 'Derrota' && !in_array($jg->grupo, $possib)) {
                    $val = false;
                    break;
                }

                if ($value['time_id'] == $jg->time_desafiado_id && $jg->resultado == 'Vitoria' && !in_array($jg->grupo, $possib)) {
                    $val = false;
                    break;
                }
            }

            if ($val) {
                $finalTimes->push($value);
            }
        }

        $data = new Collection();

        if ($eliminatoria) {
            if ($finalTimes->count() == 0) {
                foreach ($torneio->times->shuffle() as $torTi) {
                    $finalTimes->push($torTi->time);
                }
            }


            $rodada = $this->grupo($finalTimes->count());

            for ($t = 0; $t < ($finalTimes->count()); $t += 2) {
                if ($t == 16) {
                    break;
                }
                $time1 = $finalTimes[$t];
                $time2 = $finalTimes[$t + 1];

                $jogo = [
                    'time_id'           => $time1->id,
                    'time_desafiado_id' => $time2->id,
                    'torneio_id'        => $torneioId,
                    'user_id'           => $torneio->user_id,
                    'grupo'             => $rodada,
                    'created_at'        => date('Y-m-d H:i:s'),
                    'updated_at'        => date('Y-m-d H:i:s')
                ];

                $data->push($jogo);
            }

            // dd($data);

            Jogo::insert($data->toArray());

            return redirect()->back();
        } else {
            // dd($finalTimes); 

            for ($h = 0; $h < ($finalTimes->count()); $h += 4) {

                $rodada = $this->grupo($finalTimes->count());

                if ($rodada == 'campeao')
                    break;

                if ($finalTimes[$h] && $rodada != 'final') {
                    $time1 = $finalTimes[$h];
                    $time2 = $finalTimes[($h + 2)];
                } else if ($rodada == 'final') {
                    $time1 = $finalTimes[$h];
                    $time2 = $finalTimes[($h + 1)];
                }

                $jogo = [
                    'time_id'           => $time1['time_id'],
                    'time_desafiado_id' => $time2['time_id'],
                    'torneio_id'        => $torneioId,
                    'user_id'           => $torneio->user_id,
                    'grupo'             => $rodada,
                    'created_at'        => date('Y-m-d H:i:s'),
                    'updated_at'        => date('Y-m-d H:i:s')
                ];


                $data->push($jogo);
            }

            for ($g = 1; $g <= ($finalTimes->count()); $g += 4) {

                $rodada = $this->grupo($finalTimes->count());

                if ($rodada == 'campeao' || $rodada == 'final')
                    break;

                if ($finalTimes[$g]) {
                    $time1 = $finalTimes[$g];
                    $time2 = $finalTimes[($g + 2)];
                }

                $jogo = [
                    'time_id'           => $time1['time_id'],
                    'time_desafiado_id' => $time2['time_id'],
                    'torneio_id'        => $torneioId,
                    'user_id'           => $torneio->user_id,
                    'grupo'             => $rodada,
                    'created_at'        => date('Y-m-d H:i:s'),
                    'updated_at'        => date('Y-m-d H:i:s')
                ];

                $data->push($jogo);
            }
        }

        // dd($data);
        Jogo::insert($data->toArray());

        return redirect()->back();
    }

    private function alfabetizer($number)
    {
        switch ($number) {
            case 0:
                return 'A';
                break;
            case 1:
                return 'B';
                break;
            case 2:
                return 'C';
                break;
            case 3:
                return 'D';
                break;
            case 4:
                return 'E';
                break;
            case 5:
                return 'F';
                break;
            case 6:
                return 'G';
                break;
            case 7:
                return 'H';
                break;
            default:
                return false;
                break;
        }
    }

    private function grupo($qtdeTimes)
    {
        switch ($qtdeTimes) {
            case 1:
                return 'campeao';
                break;
            case 2:
                return 'final';
                break;
            case 4:
                return 'semi';
                break;
            case 8:
                return 'quartas';
                break;
            case 16:
                return 'oitavas';
                break;
            default:
                break;
        }
    }

    // GODMODE FUNCTION
    public function gerarResults($idTorneio)
    {
        $time_gols = 2;
        $time_desafiado_gols = 1;

        $jogo = Jogo::where('torneio_id', $idTorneio)->where('resultado', NULL)->get();
        $chunkSize = $jogo->count() == 1 ? 1 : ($jogo->count() / 2);
        $chunked = $jogo->chunk($chunkSize);

        $collect1 = new Collection();
        $collect2 = new Collection();
        $cont = 0;

        TorneioTime::where('torneio_id', $idTorneio)->update(['pontos' => 0]);

        foreach ($chunked as $chunk) {
            if ($cont == 1) {
                $time_gols = 1;
                $time_desafiado_gols = 2;
            }
            $jog = Jogo::where('torneio_id', $idTorneio)->where('resultado', NULL)->whereIn('id', $chunk->pluck('id'))->get();

            foreach ($jog as $jg) {
                if ($cont == 1) {
                    $collect2->push($jg->time_desafiado_id);
                    continue;
                }
                $collect1->push($jg->time_id);
            }

            if ($cont == 0) {
                TorneioTime::where('torneio_id', $idTorneio)->whereIn('time_id', $collect1)->update(['pontos' => DB::raw('pontos + 3')]);
                Jogo::where('torneio_id', $idTorneio)->where('resultado', NULL)->whereIn('id', $chunk->pluck('id'))->update(['resultado' => 'Vitoria', 'time_gols' => $time_gols, 'time_desafiado_gols' => $time_desafiado_gols, 'campo_id' => 1]);
            } else {
                TorneioTime::where('torneio_id', $idTorneio)->whereIn('time_id', $collect2)->update(['pontos' => DB::raw('pontos + 1')]);
                Jogo::where('torneio_id', $idTorneio)->where('resultado', NULL)->whereIn('id', $chunk->pluck('id'))->update(['resultado' => 'Derrota', 'time_gols' => $time_gols, 'time_desafiado_gols' => $time_desafiado_gols, 'campo_id' => 1]);
            }


            $cont++;
        }


        $array = new Collection();
        $array2 = new Collection();
        $cont = 0;
        foreach ($jogo as $j) {
            if ($cont % 2 == 0) {
                $j->resultado = 'Vitoria';
                $j->time_gols = 2;
                $j->time_desafiado_gols = 1;
                $array->push(['user_id' => 1, 'tempo' => 35, 'time_id' => $j->time_id, 'jogo_id' => $j->id, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
                $array->push(['user_id' => 3, 'tempo' => 45, 'time_id' => $j->time_id, 'jogo_id' => $j->id, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
                $array->push(['user_id' => 5, 'tempo' => 65, 'time_id' => $j->time_desafiado_id, 'jogo_id' => $j->id, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
                $array2->push(['user_id' => 6, 'tempo' => 75, 'tipo' => 'Amarelo', 'time_id' => $j->time_desafiado_id, 'jogo_id' => $j->id, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
                $array2->push(['user_id' => 7, 'tempo' => 85, 'tipo' => 'Vermelho', 'time_id' => $j->time_id, 'jogo_id' => $j->id, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
            } else {
                $j->resultado = 'Derrota';
                $j->time_gols = 1;
                $j->time_desafiado_gols = 2;
                $array->push(['user_id' => 1, 'tempo' => 35, 'time_id' => $j->time_desafiado_id, 'jogo_id' => $j->id, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
                $array->push(['user_id' => 3, 'tempo' => 45, 'time_id' => $j->time_desafiado_id, 'jogo_id' => $j->id, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
                $array->push(['user_id' => 5, 'tempo' => 65, 'time_id' => $j->time_id, 'jogo_id' => $j->id, 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]);
            }
            $cont++;
        }

        Gol::insert($array->toArray());
        Cartao::insert($array2->toArray());

        return redirect()->back();
    }
}
