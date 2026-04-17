<?php

namespace App\Http\Controllers;

use App\Assistencia;
use App\Cartao;
use App\Defesa;
use App\Follow;
use App\Gol;
use Illuminate\Http\Request;
use App\Jogador;
use App\Jogo;
use App\Time;
use App\TimeJogador;
use App\TorneioTime;
use App\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class JogadorController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $time = Time::where('user_id', Auth::user()->id)->first();

        $jogadores = new Collection();
        if ($time != null) {
            $jogadoresId = TimeJogador::where('time_id', $time->id)->pluck('jogador_id');
            $jogadores = Jogador::whereIn('jogadors.id', $jogadoresId)->leftJoin('time_jogador', 'jogadors.id', 'time_jogador.jogador_id')->get();
        }

        /*$jogadores = Jogador::withCount('gol')->with('timeJogador')->leftJoin('time_jogador', 'jogadors.id', 'time_jogador.jogador_id')->orderBy('gol_count', 'DESC')->paginate(20);
        $jogadores = Jogador::withCount('gol')->with('timeJogador')->leftJoin('time_jogador', 'jogadors.id', 'time_jogador.jogador_id')->orderBy('gol_count', 'DESC')->get();*/


        $convites = new Collection();
        if ($time) {
            $convites = TorneioTime::where([['time_id', $time->id], ['status', 'aberto']])->get();
        }

        $jogosLancar = Jogo::where([['user_id', Auth::user()->id], ['data', '<', DB::raw('now()')], ['resultado', null]])->get();

        return view('jogador.rank', compact('jogadores', 'convites', 'jogosLancar', 'time'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('jogador.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validateData($request);


        $apelido = (($request->apelido == null) ? $request->name : $request->apelido);

        // Cria uma string com o nome para a FOTO do usuario e faz upload dentro do sistema
        $nomeFoto;
        if ($request->foto != null) {
            $nomeFoto = date("Y_m_d-H_i_s-") . 'id-' . $request->input('id') . '-' . kebab_case($request->input('name')) . '-foto.' . $request->foto->extension();
            $upload = $request->foto->storeAs('users', $nomeFoto);

            if (!$upload) {
                return redirect()
                    ->back()
                    ->with('error', 'Falha ao fazer upload')
                    ->withInput();
            }
        } else {
            $nomeFoto = 'default-user.png';
        }

        $jogador = new Jogador();
        $jogador->name = $request->name;
        $jogador->apelido = $apelido;
        $jogador->posicao = $request->posicao;
        $jogador->bairro = $request->bairro;
        $jogador->nome_foto = $request->foto;
        $jogador->user_id = $request->user_id;
        $jogador->save();

        return redirect()->route('jogadors.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if($id==0) { return redirect()->route('login'); }

        $jogador = Jogador::findOrFail($id);

        $times = TimeJogador::where('jogador_id', $jogador->id)
            ->leftJoin('times', 'time_jogador.time_id', 'times.id')
            ->get();

        $torneios = TorneioTime::whereIn('time_id', $times->pluck('id'))->get();

        $jogos = Jogo::whereIn('time_id', $times->pluck('id'))->get();

        $gols = Gol::where('jogador_id', $jogador->id)->get();

        $assistencias = Assistencia::where('jogador_id', $jogador->id)->get();

        $cartoes = Cartao::where('jogador_id', $jogador->id)->get();

        $defesas = Defesa::where('jogador_id', $jogador->id)->get();

        $seguidores = Follow::where('seguido_id', $jogador->user->id)->get();

        // NOTIFICACOES
        $user = Auth::user();

        $time = Time::where('user_id', $user->id)->first();
        $convites = new Collection();
        if ($time) {
            $convites = TorneioTime::where([['time_id', $time->id], ['status', 'aberto']])->get();
        }

        $jogosLancar = Jogo::where([['user_id', $user->id], ['data', '<', DB::raw('now()')], ['resultado', null]])->get();

        // FIM NOTIFICACOES

        return view('jogador.perfil', compact('jogador', 'times', 'torneios', 'jogos', 'gols', 'assistencias', 'cartoes', 'defesas', 'seguidores', 'convites', 'jogosLancar', 'user'));
    }


    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
    }

    /**
     * Valida as informações vindas do formulario
     */
    private function validateData(Request $request)
    {
        $regras = [
            'name'     =>  'required',
            'posicao'     =>  'required',
            'bairro' =>  'required'
        ];
        $mensagens = [
            'name.required'     =>  'O nome é obrigatório',
            'posicao.required'     =>  'A posição é obrigatória',
            'bairro.required' =>  'O bairro é obrigatório'
        ];
        $request->validate($regras, $mensagens);
    }


    public function novoJogador(Request $request)
    {
        // Cria uma string com o nome para a FOTO do usuario e faz upload dentro do sistema
        $nomeFoto = null;
        if ($request->foto != null) {
            $nomeFoto = date("Y_m_d-H_i_s-") . '-jogador-' . Str::kebab($request->input('nomeJog')) . '-foto.' . $request->foto->extension();
            $upload = $request->foto->storeAs('public/jogador', $nomeFoto);

            if (!$upload) {
                return redirect()
                    ->back()
                    ->with('error', 'Falha ao fazer upload')
                    ->withInput();
            }
        } else {
            $nomeFoto = 'default-user.png';
        }

        $posicao = $request->posicaoJog;
        $num = $request->numeroJog;
        $status = 2;
        if ($posicao == 'Tecnico') {
            $num = 1000;
            $status = 6;
        }

        $jogadorId = DB::table('jogadors')->latest('id')->first();
        $jogadorId = $jogadorId->id;

        $user = new User();
        $user->name = $request->nomeJog;
        $user->email = Str::kebab($request->nomeJog) . '-' . date("Y_m_d-H_i_s-") .  '@jogador.com';
        $user->password = Hash::make('123456789');
        $user->funcao = '1';
        $user->nome_foto = $nomeFoto;
        $user->nome_capa = 'default-capa';
        $user->last_login = date('Y-m-d');
        $user->tipo = 'Jogador';
        $user->jogador_id = ($jogadorId + 1);

        $user->save();

        $apelido = (($request->apelidoJog == null) ? $request->nomeJog : $request->apelidoJog);

        $jogador = new Jogador();
        $jogador->name = $request->nomeJog;
        $jogador->apelido = $apelido;
        $jogador->posicao = $request->posicaoJog;
        $jogador->altura =  Str::replaceFirst(',', '.', $request->alturaJog);
        $jogador->peso =  Str::replaceFirst(',', '.', $request->pesoJog);
        $jogador->idade =  Str::replaceFirst(',', '.', $request->idadeJog);
        // $jogador->bairro = $request->bairro;
        $jogador->nome_foto = $nomeFoto;
        $jogador->user_id = $user->id;

        $jogador->save();

        $timeJogador = new TimeJogador();
        $timeJogador->funcao = $request->posicaoJog;
        $timeJogador->numero = $num;
        $timeJogador->nome_foto = $nomeFoto;
        $timeJogador->status = $status;
        $timeJogador->time_id = $request->time_id;
        $timeJogador->jogador_id = $jogador->id;

        $timeJogador->save();

        return response()->json(['request' => $request->nomeJog]);
    }
}
