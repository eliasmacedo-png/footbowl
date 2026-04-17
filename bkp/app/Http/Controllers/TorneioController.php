<?php

namespace App\Http\Controllers;

use App\Categoria;
use App\Cidade;
use App\Estado;
use App\Jogo;
use App\Modalidade;
use App\Time;
use App\Torneio;
use App\TorneioTime;
use App\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

use Illuminate\Http\UploadedFile;
use Symfony\Component\HttpFoundation\File\File;

class TorneioController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth')->except(['index', 'buscar', 'show']);
    }

    public function index()
    {
        $user = Auth::user();

        $modalidades = Modalidade::all();
        $categorias = Categoria::all()->sortByDesc('id');
        $estados = Estado::all();

        if (!$user) {
            $meusTorneios = new Collection();

            $cidades = Cidade::where('state_id', 13)->get();

            return view('torneios.index', compact('user', 'meusTorneios', 'modalidades', 'categorias', 'estados', 'cidades'));
        }

        $time = Time::where('user_id', $user->id)->first();

        $meusTorneios = Torneio::withCount('followers')
            ->where('user_id', $user->id)
            ->get();

        $meusTorneios->sortByDesc('followers_count');

        $cidades = Cidade::where('state_id', $user->state_id)->get();

        return view('torneios.index', compact('user', 'time', 'meusTorneios', 'modalidades', 'categorias', 'estados', 'cidades'));
    }

    public function store(Request $request)
    {
        $regras = [
            'nome'      =>  'required|unique:torneios,nome',
            'cidade'    =>  'required',
            'bairro'    =>  'required',
            'qtdtimes'  =>  'required',
            'formato'   =>  'required'
        ];
        $msg = [
            'nome.required'     =>  'Coloque um Nome!',
            'nome.unique'       =>  'Já existe um torneio com esse nome!',
            'cidade.required'   =>  'Coloque uma Cidade!',
            'bairro.required'   =>  'Coloque um Bairro!',
            'qtdtimes.required' =>  'Preencha a Quantidade de times!',
            'formato.required'  =>  'Escolha um formato!'
        ];
        $request->validate($regras, $msg);

        if (!$request->times) {
            return redirect()->back()
                ->withInput()
                ->withErrors('Convide alguns times para participar do seu torneio');
        }
        if (sizeof($request->times) != $request->qtdtimes)
            return redirect()->back()
                ->withInput()
                ->withErrors('O campo "Quantidade de times" e o número de times convidados estão diferentes');

        if (($request->qtdtimes < 8) && ($request->formato == 'matamata'))
            return redirect()->back()
                ->withInput()
                ->withErrors('A quantidade de times mínima em um torneio mata mata é de 8');

        if (($request->qtdtimes % 2 == 1) && ($request->formato == 'matamata'))
            return redirect()->back()
                ->withInput()
                ->withErrors('O campo "Quantidade de times" deve ser par em um torneio mata mata');

        if (($request->qtdtimes % 4 != 0) && ($request->formato == 'misto'))
            return redirect()->back()
                ->withInput()
                ->withErrors('O campo "Quantidade de times" deve ser múltiplo de 4 em um torneio mata mata');

        $possib = [2, 3, 4, 5];
        if ((!in_array(log($request->qtdtimes, 2), $possib)) && ($request->formato == 'matamata'))
            return redirect()->back()
                ->withInput()
                ->withErrors('Em um torneio mata mata a quantidade de times deve ser uma potência de dois');

        if ($request->foto != null) {
            $fotoName = 'foto-torneio-' . Str::kebab($request->input('nome')) .  '-' . date("Y_m_d-H_i_s.") . $request->foto->extension();
            $upload = $request->foto->storeAs('public/torneio', $fotoName);

            if (!$upload) {
                return redirect()
                    ->back()
                    ->with('error', 'Falha ao fazer upload')
                    ->withInput();
            }
        } else {
            $fotoName = 'default-foto.png';
        }

        $torneio = new Torneio();

        $torneio->nome = $request->nome;
        $torneio->formato = $request->formato;
        $torneio->campo_padrao = ($request->is_campo_padrao == '1') ? $request->campo_padrao : null;
        $torneio->state_id = $request->estado;
        $torneio->cidade_id = $request->cidade;
        $torneio->bairro = $request->bairro;
        $torneio->descricao = $request->descricao;
        $torneio->nome_foto = $fotoName;
        $torneio->qtd_times = $request->qtdtimes;
        $torneio->modalidade_id = $request->modalidade;
        $torneio->categoria_id = $request->categoria;
        $torneio->user_id = Auth::user()->id;

        $torneio->save();

        foreach ($request->times as $time) {
            $convite = new TorneioTime();

            $convite->torneio_id = $torneio->id;
            $convite->time_id = $time;

            $convite->save();
        }

        // Usuario fanstama que corresponde ao torneio
        $user = new User();
        $user->name = $torneio->nome;
        $user->email = Str::kebab($torneio->nome) . '@torneio.com';
        $user->password = Hash::make(123456789);
        $user->nome_foto = $fotoName;
        $user->tipo = 'torneio';
        $user->torneio_id = $torneio->id;

        $user->save();

        return redirect()->back()
            ->withSuccess('Torneio criado com sucesso! Agora é só esperar os times convidados aceitarem o seu convite...');
    }

    public function show($id)
    {
        $user = Auth::user();
        $time = $user ? Time::where('user_id', $user->id)->first() : (new Time)->newCollection();

        $torneio = Torneio::findOrFail($id);

        $timesTorneio = TorneioTime::where('torneio_id', $torneio->id)->get();

        $jogos = Jogo::where('jogos.torneio_id', $id)
            ->orderBy('data', 'DESC')
            ->get();

        $jogosProx = Jogo::where('jogos.torneio_id', $id)
            ->where('resultado', NULL)
            ->orderBy('data', 'DESC')
            ->get();

        $modalidades = Modalidade::all();
        $categorias = Categoria::all()->sortByDesc('id');

        $estados = Estado::all();

        return view('torneios.show', compact('user', 'time', 'torneio', 'timesTorneio', 'jogos', 'jogosProx', 'modalidades', 'categorias', 'estados', 'id'));
    }

    public function update(Request $request, $id)
    {
        $convitesAberto = TorneioTime::where([['torneio_id', $id], ['status', 'aberto']])->count();
        if ($convitesAberto > 0)
            return redirect()->back()->withErrors('Alguns times ainda não aceitaram o convite!');

        $convitesNegado = TorneioTime::where([['torneio_id', $id], ['status', 'negado']])->count();
        if ($convitesNegado > 0)
            return redirect()->back()->withErrors('Alguns times não aceitaram o convite!');

        $convites = TorneioTime::where('torneio_id', $id)->count();
        if ($convites == 0)
            return redirect()->back()->withErrors('Não é possível criar um torneio sem times!');

        $torneio = Torneio::findOrFail($id);
        $torneio->status = 'andamento';
        $torneio->update();

        TorneioTime::where('torneio_id', $torneio->id)->update(['pontos' => 0]);

        if ($torneio->formato == 'pontoscorridos')
            $data = $this->chaveamentoPontosCorridos($id);
        else if ($torneio->formato == 'matamata')
            $data = $this->chaveamentoMataMata($id);
        else if ($torneio->formato == 'misto')
            $data = $this->chaveamentoFaseGrupos($id);


        return redirect()->back()
            ->withSuccess('Torneio iniciado com sucesso');
    }

    public function destroy($id)
    {
        $torneio = Torneio::findOrFail($id);
        $torneio->delete();

        TorneioTime::where('torneio_id', $id)->delete();

        return redirect()->back()
            ->withSuccess('Torneio cancelado com sucesso');
    }

    public function buscar(Request $request)
    {
        $user = Auth::user();

        $string = $request->text;
        $modalidade = $request->modalidade;
        $cidade = $request->cidade;

        $torneios = new Collection();


        /**
         * Define qual pesquisa usar, dependendo de quantas funcoes o usuario utilizou
         * A pesquisa por modalidade sempre é utilizada
         * 
         * Quando @opt == 1 -> Pesquisa por nome e cidade
         * Quando @opt == 2 -> Pesquisa por nome apenas
         * Quando @opt == 3 -> Pesquisa por cidade apenas
         */

        $opt = 0;
        if (strlen($string) > 0 && $cidade != 0)
            $opt = 1;
        else if (strlen($string) > 0 && $cidade == 0)
            $opt = 2;
        else if (strlen($string) == 0 && $cidade != 0)
            $opt = 3;


        if ($modalidade === '0') {
            $opt = 4;
        }

        // Faz as pesquisas
        switch ($opt) {
            case 1:
                // Pesquisa por nome e cidade
                $torneios = Torneio::withCount('followers')
                    ->where('modalidade_id', $modalidade)
                    ->where('cidade_id', $cidade)
                    ->whereRaw("nome like concat('%', '$string', '%')
                        order by 
                            nome like concat('$string', '%') desc,
                            ifnull(nullif(instr(nome, concat(' ', '$string')), 0), 99999),
                            ifnull(nullif(instr(nome, '$string'), 0), 99999), nome;")
                    ->get();

                $torneios = $torneios->sortByDesc('followers_count');
                break;
            case 2:
                // Pesquisa por nome
                $torneios = Torneio::withCount('followers')
                    ->where('modalidade_id', $modalidade)
                    ->whereRaw("nome like concat('%', '$string', '%')
                        order by 
                            nome like concat('$string', '%') desc,
                            ifnull(nullif(instr(nome, concat(' ', '$string')), 0), 99999),
                            ifnull(nullif(instr(nome, '$string'), 0), 99999), nome;")
                    ->get();

                $torneios = $torneios->sortByDesc('followers_count');

                break;

            case 3:
                // Pesquisa por cidade
                $torneios = Torneio::withCount('followers')
                    ->where([['modalidade_id', $modalidade], ['cidade_id', $cidade]])
                    ->orderBy('followers_count', 'desc')
                    ->get();

                break;

            case 4:
                if ($user) {
                    $torneios = Torneio::withCount('followers')
                        ->where('user_id', $user->id)
                        ->get();
                } else {
                    $torneios = Torneio::withCount('followers')
                        ->get();
                }

                $torneios = $torneios->sortByDesc('followers_count');
                
                break;

            default:
                // Pesquisa usando modalidade apenas
                $torneios = Torneio::withCount('followers')
                    ->where('modalidade_id', $modalidade)
                    ->orderBy('followers_count', 'desc')
                    ->get();
        }

        // Monta o html que será exibido na tela
        $htmlTorneios = $this->montarTorneios($torneios);

        return response()->json(['torneios' => $htmlTorneios]);
    }


    public function chaveamentoMataMata($torneioId)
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

            if ($jogos->where('grupo', 'A')->count() == 0) {
                $eliminatoria = true;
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
            foreach ($timeGrupo as $time) {

                $index = 0;
                foreach ($torTime as $aux) {
                    if ($time['time_id'] == $aux->time->id) {
                        break;
                    }
                    $index++;
                }


                $array = [
                    'time_id' => $time['time_id'],
                    'grupo' => $time['grupo'],
                    'saldo' => ($torTime[$index]->gol_feitos - $torTime[$index]->gol_sofridos),
                    'pontos' => $torTime[$index]->pontos
                ];

                $timeGrupoPontos->push($array);
            }
        }

        $tgp = $timeGrupoPontos->sortBy('grupo');
        if ($tgp->count() > 0) {
            if ($tgp[0]['pontos'] != null && !$eliminatoria) {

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
            $valAux = false;
            if ($finalTimes->count() == 0) {
                $valAux = true;
                foreach ($torneio->times->shuffle() as $torTi) {
                    $finalTimes->push($torTi->time);
                }
            }


            $rodada = $this->grupo($finalTimes->count());

            for ($t = 0; $t < ($finalTimes->count()); $t += 2) {

                $time1 = $finalTimes[$t];
                $time2 = $finalTimes[$t + 1];

                $jogo = [
                    'time_id'           => $valAux ? $time1->id : $time1['time_id'],
                    'time_desafiado_id' => $valAux ? $time2->id : $time2['time_id'],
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

    public function chaveamentoFaseGrupos($torneioId)
    {
        $torneio = Torneio::findOrFail($torneioId);

        $times = new Collection();
        foreach ($torneio->times->shuffle() as $torTime) {
            $times->push($torTime->time);
        }

        $data = new Collection();

        $grupo1 = new Collection();
        for ($a = 0; $a < 4; $a++) {
            $grupo1->push($times[$a]);
        }
        $data->push($this->sorteio($torneioId, $grupo1, 'A', $torneio->user_id));

        $grupo2 = new Collection();
        if ($times->count() > 4) {

            for ($b = 4; $b < 8; $b++) {
                $grupo2->push($times[$b]);
            }
            $data->push($this->sorteio($torneioId, $grupo2, 'B', $torneio->user_id));
        }

        $grupo3 = new Collection();
        if ($times->count() > 8) {

            for ($c = 8; $c < 12; $c++) {
                $grupo3->push($times[$c]);
            }
            $data->push($this->sorteio($torneioId, $grupo3, 'C', $torneio->user_id));
        }

        $grupo4 = new Collection();
        if ($times->count() > 12) {

            for ($d = 12; $d < 16; $d++) {
                $grupo4->push($times[$d]);
            }
            $data->push($this->sorteio($torneioId, $grupo4, 'D', $torneio->user_id));
        }

        $grupo5 = new Collection();
        if ($times->count() > 16) {

            for ($e = 16; $e < 20; $e++) {
                $grupo5->push($times[$e]);
            }
            $data->push($this->sorteio($torneioId, $grupo5, 'E', $torneio->user_id));
        }

        $grupo6 = new Collection();
        if ($times->count() > 20) {

            for ($f = 20; $f < 24; $f++) {
                $grupo6->push($times[$f]);
            }
            $data->push($this->sorteio($torneioId, $grupo6, 'F', $torneio->user_id));
        }

        $grupo7 = new Collection();
        if ($times->count() > 24) {

            for ($g = 24; $g < 28; $g++) {
                $grupo7->push($times[$g]);
            }
            $data->push($this->sorteio($torneioId, $grupo7, 'G', $torneio->user_id));
        }

        $grupo8 = new Collection();
        if ($times->count() > 28) {

            for ($h = 28; $h < 32; $h++) {
                $grupo8->push($times[$h]);
            }
            $data->push($this->sorteio($torneioId, $grupo8, 'H', $torneio->user_id));
        }

        $data = $data->flatten(1);

        // dd($data);

        Jogo::insert($data->toArray());

        return $data;
    }

    public function chaveamentoPontosCorridos($torneioId)
    {
        $torneio = Torneio::findOrFail($torneioId);

        $times = new Collection();
        foreach ($torneio->times->shuffle() as $torTime) {
            $times->push($torTime->time);
        }

        $data = new Collection();
        $data->push($this->sorteio($torneio->id, $times, null, $torneio->user_id));
        $data = $data->flatten(1);

        /*
        for ($i = 0; $i < (($torneio->qtd_times - 1) * 2); $i++) {

            $boo = true;
            while ($boo) {
                $time1 = $times->random();
                $time2 = $times->where('id', '!=', $time1->id)->random();

                if ($time1 == $time2) {
                    continue;
                }

                $verifica1 = $data->where('time_id', $time1->id)->where('time_desafiado_id', $time2->id)->count();
                $verifica2 = $data->where('time_id', $time2->id)->where('time_desafiado_id', $time1->id)->count();
                if (($verifica1 + $verifica2) > 0) {
                    continue;
                }

                $boo = false;
            }


            $jogo = [
                'time_id' => $time1->id,
                'time_desafiado_id' => $time2->id,
                'torneio_id' => $torneioId
            ];


            $data->push($jogo);
        }
         */

        Jogo::insert($data->toArray());

        return $data;
    }

    public function torneiosAtivos($torneioId = null)
    {
        $user = Auth::user();

        if ($torneioId != null) {
            $torneio = Torneio::findOrFail($torneioId);
        }

        $time = Time::where('user_id', $user->id)->first();

        $meusTorneios = Torneio::where('user_id', $user->id)->get();
        $torneios = Torneio::where('status', 'andamento')->get();

        $jogos = new Collection();
        if ($torneios->where('status', 'andamento')->count() > 0) {

            $torneioId = ($torneioId != null) ? $torneioId : $torneios->firstWhere('status', 'andamento')->id;

            $jogos = Jogo::where('jogos.torneio_id', $torneioId)
                ->select('jogos.id', 'jogos.data as data', 'jogos.torneio_id as torneio', 'time_id', 'time_desafiado_id')
                ->orderBy('data', 'DESC')
                ->get();
        }

        // $data = $this->chaveamentoMataMata(7);

        // NOTIFICACOES
        $convites = new Collection();
        if ($time) {
            $convites = TorneioTime::where('status', 'aberto')->whereIn('time_id', $time->pluck('id'))->get();
        }
        $jogosLancar = Jogo::where([['user_id', $user->id], ['data', '<', DB::raw('now()')], ['resultado', null]])->get();


        $modalidades = Modalidade::all();
        $categorias = Categoria::all()->sortByDesc('id');

        $estados = Estado::all();

        return view('torneios.index', compact('user', 'time', 'torneios', 'jogos', 'modalidades', 'categorias', 'estados', 'convites', 'jogosLancar', 'meusTorneios', 'torneioId'));
    }

    public function filtrarTimes(Request $request)
    {
        $json = $request->all();

        $categoriaId = $json['categoria_id'];
        $modalidadeId = $json['modalidade_id'];
        $estadoId = $json['estado_id'];

        $times = Time::with('estado', 'cidade')->where([['categoria_id', $categoriaId], ['modalidade_id', $modalidadeId], ['state_id', $estadoId]])->orderBy('cidade_id')->orderBy('name')->get();

        return response()->json(['times' => $times]);
    }

    private function sorteio($torneioId, $times, $grupo, $userId)
    {
        $data = new Collection();

        $qtdeJogos = ($times->count() * ($times->count() - 1)) / 2;

        for ($i = 0; $i < $qtdeJogos; $i++) {

            $boo = true;
            while ($boo) {

                $time1 = $times->random();
                $time2 = $times->where('id', '!=', $time1->id)->random();

                if ($time1 == $time2) {
                    continue;
                }

                $verifica1 = $data->where('time_id', $time1->id)->where('time_desafiado_id', $time2->id)->count();
                $verifica2 = $data->where('time_id', $time2->id)->where('time_desafiado_id', $time1->id)->count();
                if (($verifica1 + $verifica2) > 0) {
                    continue;
                }

                $boo = false;
            }


            $jogo = [
                'time_id'           => $time1->id,
                'time_desafiado_id' => $time2->id,
                'torneio_id'        => $torneioId,
                'user_id'           => $userId,
                'grupo'             => $grupo,
                'created_at'        => date('Y-m-d H:i:s'),
                'updated_at'        => date('Y-m-d H:i:s')
            ];


            $data->push($jogo);
        }
        return $data;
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

    private function montarTorneios($torneios)
    {
        $html = '';
        foreach ($torneios as $torneio) {

            // Variaveis com os dados do torneio
            $times = $torneio->times->count();
            $varTimes = $times == 0 ? $times . ' times' : ($times == 1 ? $times . ' time' : $times . ' times');
            $jogos = $torneio->jogos->count();
            $varJogos = $jogos == 0 ? $jogos . ' jogos' : ($jogos == 1 ? $jogos . ' jogo' : $jogos . ' jogos');
            $seguidores = $torneio->userFantasma->follow->count();
            $varSeguidores = $seguidores == 0 ? $seguidores . ' seguidores' : ($seguidores == 1 ? $seguidores . ' seguidor' : $seguidores . ' seguindo');

            // Botao seguir
            $followButton = '';
            if (Auth::user() && $torneio->userFantasma->isFollowed()) {
                $followButton = '<input type="hidden" class="acao" value="unfollow">'
                    . '<input type="hidden" class="torneioId" value="' . $torneio->userFantasma->id . '">'
                    . '<button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir"><i class="fe-user-check"></i></button>';
            } else {
                $followButton = '<input type="hidden" class="acao" value="follow">'
                    . '<input type="hidden" class="torneioId" value="' . $torneio->userFantasma->id . '">'
                    . '<button id="btn-follow-responsive" type="button" class="btn btn-outline-secondary btn-seguir btn-garantia">Seguir</button>';
            }

            // HTML da div do torneio
            $html .= '<div class="col-12 col-md-6 col-lg-4 card-jogador">'
                . '<div class="content-jogador">'
                . '<div class="foto-jogador-card" style="background-image: url(' . asset('storage/torneio/' . $torneio->nome_foto) . ')"></div>'
                . '<div class="infos-jogador-card">'
                . '<a href="' . route('torneios.show', $torneio->id) . '">' . $torneio->nome . '</a>'
                . '<span>' . $varTimes . ' ' . $varJogos . ' ' . $varSeguidores . '</span>'
                . '<div class="button-seguir">'
                . $followButton
                . '</div></div>'
                . '<div class="modalidade-icon">';
                if($torneio->modalidade_id == 1)
                    $html .= '<i class="mdi mdi-stadium" data-toggle="tooltip" data-placement="top" title="Futebol de campo"></i>';
                elseif($torneio->modalidade_id == 2)
                    $html .= '<i class="mdi mdi-beach" data-toggle="tooltip" data-placement="top" title="Futebol de areia"></i>';
                elseif($torneio->modalidade_id == 3)
                    $html .= '<i class="mdi mdi-soccer-field" data-toggle="tooltip" data-placement="top" title="Futebol de salão"></i>';
                elseif($torneio->modalidade_id == 4)
                    $html .= '<i class="mdi mdi-soccer" data-toggle="tooltip" data-placement="top" title="Futebol society"></i>';
            $html .= '</div></div></div>';
        }

        return $html;
    }

    // ==============================================
    // ==============================================
    // ==============================================
    // ==============================================
    // ==============================================

    public function reservaUtilidade($userId = null, $torneioId = null)
    {
        $user = null;
        if ($userId != null) {
            $user = User::findOrFail($userId);

            if ($user->time_id != null)
                $user = User::findOrFail(Time::where('id', $user->time_id)->first()->user_id);
        } else {
            $user = Auth::user();
        }

        $time = Time::where('user_id', $user->id)->first();

        $torneios = Torneio::where('user_id', $userId)->get();
        $jogos = new Collection();
        if ($time != null) {
            $torneiosId = TorneioTime::where('time_id', $time->id)->pluck('torneio_id');
            $torneiosQuery = Torneio::whereIn('torneios.id', $torneiosId)->where('status', 1);

            $torneios = $torneios->merge($torneiosQuery->get());

            if ($torneios->where('status', 'andamento')->count() > 0) {

                $torneioId = $torneioId != null ? $torneioId : $torneios->firstWhere('status', 'andamento')->id;

                $jogos = Jogo::where('time_id', $time->id)->orWhere('time_desafiado_id', $time->id)
                    ->where('jogos.torneio_id', $torneioId)
                    ->select('jogos.id', 'jogos.data as data', 'jogos.torneio_id as torneio', 'jogos.resultado as resultado', 'time_id', 'time_desafiado_id')
                    ->orderBy('data', 'DESC')
                    ->get();
            }

            $convites = TorneioTime::where([['time_id', $time->id], ['status', 'aberto']])->get();
        }

        $modalidades = Modalidade::all();
        $categorias = Categoria::all()->sortByDesc('id');

        return view('torneios.index', compact('user', 'time', 'torneios', 'jogos', 'modalidades', 'categorias', 'convites', 'torneioId'));
    }
    public function alteraFoto(Request $request, $id)
    {
        if ($request->idUser == Auth::user()->id) {
            $base64File = $request->foto_cortada;
            $fileData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64File));
            $tmpFilePath = sys_get_temp_dir() . '/' . Str::uuid()->toString();
            file_put_contents($tmpFilePath, $fileData);
            $tmpFile = new File($tmpFilePath);
            $file = new UploadedFile(
                $tmpFile->getPathname(),
                $tmpFile->getFilename(),
                $tmpFile->getMimeType(),
                0,
                true // Mark it as test, since the file isn't from real HTTP POST.
            );

            $request->merge(['foto' => $file]);

            $regras = [
                'foto'    =>  'image|mimes:jpeg,png,jpg|max:4096'
            ];
            $mensagens = [
                'foto.image'  => 'Escolha um arquivo válido para a foto',
                'foto.mimes'  => 'A imagem da foto é inválida',
                'foto.max'  => 'A imagem da foto é muito grande',
            ];
            $request->validate($regras, $mensagens);

            $fotoName = null;
            if ($request->foto != null) {
                $fotoName = 'foto-torneio-' . Str::kebab($request->input('torneio')) . $id . '-' . date("Y_m_d-H_i_s.") . $request->foto->extension();
                $upload = $request->foto->storeAs('public/torneio', $fotoName);

                if (!$upload) {
                    return redirect()
                        ->back()
                        ->with('error', 'Falha ao fazer upload')
                        ->withInput();
                }
            } else {
                $fotoName = 'default-foto.png';
            }

            $torneio = Torneio::findOrFail($id);
            $torneio->nome_foto = $fotoName;
            $torneio->update();
        }
        return redirect()->back();
    }
}
