<?php

namespace App\Http\Controllers;

use App\Categoria;
use App\Estado;
use App\Cidade;
use App\Gol;
use App\Jogo;
use App\Modalidade;
use App\Time;
use App\TimeJogador;
use App\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\File\File;

class TimeController extends Controller
{
    public function __construct()
	{
		$this->middleware('auth')->only('store');
	}
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $categoria = $request->categoria;
        $user = Auth::user();
        $times = new Collection();

        if ($user) {
            $times = Time::where('user_id', '!=', $user->id)
            ->when($categoria, function ($query) use ($categoria) {
                return $query->where('categoria_id', $categoria);
            })
            ->get();
        } else {
            $times = Time::all()
            ->when($categoria, function ($query) use ($categoria) {
                return $query->where('categoria_id', $categoria);
            });
        }
        $modalidades = Modalidade::all();

        $categorias = Categoria::all()->sortByDesc('id');

        return view('times.list', compact('user', 'times', 'modalidades', 'categorias'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user = Auth::user();

        // $time = Time::where('user_id', $user->id)->first();

        $modalidades = Modalidade::all();
        $categorias = Categoria::all()->sortByDesc('id');

        $estados = Estado::all();

        return view('times.create', compact('user', 'modalidades', 'categorias', 'estados'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $regras = [
            'nome'      =>  'required',
            'estado'    =>  'required',
            'cidade'    =>  'required',
            'bairro'    =>  'required',
            'rua'       =>  'required',
            'fundacao'  =>  'required',
            'modalidade' =>  'required',
            'categoria' =>  'required',
            'tatica'    =>  'required',
            // 'foto'    =>  'image|mimes:jpeg,png,jpg|max:4096',
            // 'capa'    =>  'image|mimes:jpeg,png,jpg|max:4096'
        ];
        $mensagens = [
            'nome.required' =>  'O nome é necessário',
            'estado.required' =>  'O estado é necessária',
            'cidade.required' =>  'A cidade é necessária',
            'bairro.required' =>  'O bairro é necessário',
            'rua.required' =>  'A rua é necessária',
            'fundacao.required' =>  'O ano de fundação é necessário',
            'modalidade.required' =>  'Escolha uma modalidade válida',
            'categoria.required' =>  'Escolha uma categoria válida',
            'tatica.required' =>  'Escolha uma tática válida',
            // 'foto.image'  => 'Escolha um arquivo válido para a foto',
            // 'foto.mimes'  => 'A imagem da foto é inválida',
            // 'foto.max'  => 'A imagem da foto é muito grande',
        ];

        $request->validate($regras, $mensagens);

        /*
        $fotoName = '';
        if ($request->foto != null) {
            $fotoName = 'foto-time-' . $request->input('nome') . '-user-' . $request->input('user_id') . '-' . date("Y_m_d-H_i_s-") . $request->foto->extension();
            $upload = $request->foto->storeAs('public/user', $fotoName);

            if (!$upload) {
                return redirect()
                    ->back()
                    ->with('error', 'Falha ao fazer upload')
                    ->withInput();
            }
        } else {
            $fotoName = 'default-foto.png';
        }

        $capaName = '';
        if ($request->capa != null) {
            $capaName = 'capa-time-' . $request->input('nome') . '-user-' . $request->input('user_id') . '-' . date("Y_m_d-H_i_s-") . $request->capa->extension();
            $upload = $request->capa->storeAs('public/user', $capaName);

            if (!$upload) {
                return redirect()
                    ->back()
                    ->with('error', 'Falha ao fazer upload')
                    ->withInput();
            }
        } else {
            $capaName = 'default-capa.png';
        }
        */

        $user = User::findOrFail($request->user_id);

        if ($user->time)
            return redirect()->route('home', $user->time->id);

        $time = new Time();
        $time->name = $request->nome;
        $time->state_id = $request->estado;
        $time->cidade_id = $request->cidade;
        $time->bairro = $request->bairro;
        $time->rua_numero = $request->rua . ', '  . $request->numero;
        $time->nome_foto = 'default-time.png';
        $time->nome_capa = 'default-capa.png';
        $time->historia = $request->historia;
        $time->ano_fundacao = $request->fundacao;
        $time->tatica = $request->tatica;
        $time->user_id = $request->user_id;
        $time->categoria_id = $request->categoria;
        $time->modalidade_id = $request->modalidade;

        $time->save();

        // Usuario fanstama que corresponde ao time
        $user = new User();
        $user->name = $time->name;
        $user->email = Str::kebab($time->name) . '-' . $time->id . '@time.com';
        $user->password = Hash::make(123456789);
        $user->nome_foto = 'default-foto.png';
        $user->tipo = 'time';
        $user->time_id = $time->id;

        $user->save();

        return redirect()->route('home', $time->id);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Time  $time
     * @return \Illuminate\Http\Response
     */
    public function show(Time $time)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Time  $time
     * @return \Illuminate\Http\Response
     */
    public function edit(Time $time)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Time  $time
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $regras = [
            'nome'       =>  'required',
            'estado'     =>  'required',
            'cidade'     =>  'required',
            'bairro'     =>  'required',
            'rua'        =>  'required',
            'fundacao'   =>  'required',
        ];
        $mensagens = [
            'nome.required'         =>  'O nome é necessário',
            'estado.required'       =>  'O estado é necessária',
            'cidade.required'       =>  'A cidade é necessária',
            'bairro.required'       =>  'O bairro é necessário',
            'rua.required'          =>  'A rua é necessária',
            'fundacao.required'     =>  'O ano de fundação é necessário'
        ];

        $request->validate($regras, $mensagens);

        $time = Time::findOrFail($id);
        $time->name = $request->nome;
        $time->state_id = $request->estado;
        $time->cidade_id = $request->cidade;
        $time->bairro = $request->bairro;
        $time->rua_numero = $request->rua . ', '  . $request->numero;
        $time->historia = $request->historia;
        $time->ano_fundacao = $request->fundacao;

        $time->update();

        // Usuario fanstama que corresponde ao time
        $user = User::where('time_id', $time->id)->first();
        $user->name = $time->name;
        $user->email = Str::kebab($time->name) . '-' . $time->id . '@time.com';
        $user->time_id = $time->id;

        $user->update();

        return redirect()->route('home', $time->id);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Time  $time
     * @return \Illuminate\Http\Response
     */
    public function destroy(Time $time)
    {
        //
    }

    public function alteraFoto(Request $request, $id)
    {
        if ($request->id == Auth::user()->id) {
            /*$fotoOriginal = $request->foto;
            $request->foto = file_get_contents($_FILES['croppedImage']['tmp_name']);
            return '$request->foto';*
            $request->foto = str_replace('data:image/jpeg;base64,', '', $request->foto);
            $request->foto = str_replace(' ', '+', $request->foto);
            $request->foto = base64_decode($request->foto);*/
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
                $fotoName = 'foto-time-' . Str::kebab($request->input('nome')) . '-user-' . $request->input('user_id') . '-' . date("Y_m_d-H_i_s-") . '.' . $request->foto->extension();
                $upload = $request->foto->storeAs('public/user', $fotoName);

                if (!$upload) {
                    return redirect()
                        ->back()
                        ->with('error', 'Falha ao fazer upload')
                        ->withInput();
                }
            } else {
                $fotoName = 'default-time.png';
            }

            $user = User::findOrFail($id);
            $user->nome_foto = $fotoName;
            $user->update();

            $time = Time::findOrFail($user->time_id);
            $time->nome_foto = $fotoName;
            $time->update();

            /*$descricaoPost = $time->name . ' alterou a foto de perfil';
            $id = DB::table('posts')->insertGetId(
                ['descricao' => $descricaoPost, 'published_at' => DB::raw('now()'), 'responsavel_id' => $time->userFantasma->id]
            );*/

            /*
            * Criar multimidia?

            DB::table('multimidias')->insert(
                ['nome_arquivo' => $fotoName, 'tipo' => 'foto', 'post_id' => $id]
            );
            */
        }
        return redirect()->back();
    }

    public function alteraCapa(Request $request, $id)
    {
        if ($request->id == Auth::user()->id) {
            /*$fotoOriginal = $request->foto;
            $request->foto = file_get_contents($_FILES['croppedImage']['tmp_name']);
            return '$request->foto';*
            $request->foto = str_replace('data:image/jpeg;base64,', '', $request->foto);
            $request->foto = str_replace(' ', '+', $request->foto);
            $request->foto = base64_decode($request->foto);*/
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
                $fotoName = 'capa-time-' . $request->input('nome') . '-user-' . $request->input('user_id') . '-' . date("Y_m_d-H_i_s-") . $request->foto->extension();
                $upload = $request->foto->storeAs('public/user', $fotoName);

                if (!$upload) {
                    return redirect()
                        ->back()
                        ->with('error', 'Falha ao fazer upload')
                        ->withInput();
                }
            } else {
                $fotoName = 'default-capa.png';
            }

            $user = User::findOrFail($id);

            $time = Time::findOrFail($user->time_id);
            $time->nome_capa = $fotoName;
            $time->update();

            /*$descricaoPost = $time->name . ' alterou a capa de perfil';
            $id = DB::table('posts')->insertGetId(
                ['descricao' => $descricaoPost, 'published_at' => DB::raw('now()'), 'responsavel_id' => $time->userFantasma->id]
            );*/

            /*
            * Criar multimidia?
            
            DB::table('multimidias')->insert(
                ['nome_arquivo' => $fotoName, 'tipo' => 'foto', 'post_id' => $id]
            )
            */
        }
        return redirect()->back();
    }

    public function atualizaFormacao(Request $request)
    {
        $inputs = $request->all();

        unset($inputs['_method']);
        unset($inputs['_token']);
        unset($inputs['time_id']);

        unset($inputs['tatica']);

        $atacantesIndex = 0;
        $meiasUpIndex = 0;
        $meiasDownIndex = 0;
        $zagueirosIndex = 0;

        $time = Time::findOrFail($request->time_id);

        foreach ($inputs as $key => $input) {

            // Futebol de campo
            if ($time->modalidade_id == 1) {

                if (strlen($request->tatica) < 7) {

                    if (substr($key, 0, -1) == 'atacante') {
                        $atacantesIndex++;
                        if ($atacantesIndex > $request->tatica[4]) {
                            unset($inputs[$key]);
                            continue;
                        }
                    }

                    if (substr($key, 0, -1) == 'meiaUp') {
                        $meiasUpIndex++;
                        if ($meiasUpIndex > $request->tatica[2]) {
                            unset($inputs[$key]);
                            continue;
                        }
                    }

                    if (substr($key, 0, -1) == 'meiaDown') {
                        unset($inputs[$key]);
                        continue;
                    }
                } else {

                    if (substr($key, 0, -1) == 'atacante') {
                        $atacantesIndex++;
                        if ($atacantesIndex > $request->tatica[6]) {
                            unset($inputs[$key]);
                            continue;
                        }
                    }

                    if (substr($key, 0, -1) == 'meiaUp') {
                        $meiasUpIndex++;
                        if ($meiasUpIndex > $request->tatica[4]) {
                            unset($inputs[$key]);
                            continue;
                        }
                    }

                    if (substr($key, 0, -1) == 'meiaDown') {
                        $meiasDownIndex++;
                        if ($meiasDownIndex > $request->tatica[2]) {
                            unset($inputs[$key]);
                            continue;
                        }
                    }
                }
            } else {

                if (strlen($request->tatica) < 5) {

                    if (substr($key, 0, -1) == 'atacante') {
                        unset($inputs[$key]);
                        continue;
                    }

                    if (substr($key, 0, -1) == 'meiaUp') {
                        unset($inputs[$key]);
                        continue;
                    }

                    if (substr($key, 0, -1) == 'meiaDown') {
                        $meiasDownIndex++;
                        if ($meiasDownIndex > $request->tatica[2]) {
                            unset($inputs[$key]);
                            continue;
                        }
                    }
                } else {

                    if (substr($key, 0, -1) == 'atacante') {
                        unset($inputs[$key]);
                        continue;
                    }

                    if (substr($key, 0, -1) == 'meiaUp') {
                        $meiasUpIndex++;
                        if ($meiasUpIndex > $request->tatica[4]) {
                            unset($inputs[$key]);
                            continue;
                        }
                    }

                    if (substr($key, 0, -1) == 'meiaDown') {
                        $meiasDownIndex++;
                        if ($meiasDownIndex > $request->tatica[2]) {
                            unset($inputs[$key]);
                            continue;
                        }
                    }
                }
            }

            if (substr($key, 0, -1) == 'zagueiro') {
                $zagueirosIndex++;
                if ($zagueirosIndex > $request->tatica[0]) {
                    unset($inputs[$key]);
                    continue;
                }
            }
        }

        if (sizeof(array_unique($inputs)) !=  sizeof($inputs))
            return redirect()->back()
                ->withErrors('O mesmo jogador não pode estar em duas ou mais posições!');


        TimeJogador::where([['status', 1], ['time_id', $request->time_id]])->update(['status' => 2]);
        TimeJogador::where([['status', 5], ['time_id', $request->time_id]])->update(['status' => 6]);

        Time::where('id', $request->time_id)->update(['tatica' => $request->tatica]);

        // Possibilidades de zagueiros
        if (isset($inputs['zagueiro1'])) {
            TimeJogador::where([['time_id', $request->time_id], ['user_id', $request->zagueiro1]])->update(['status' => 1, 'funcao' => 'zagueiro1']);
        }
        if (isset($inputs['zagueiro2'])) {
            TimeJogador::where([['time_id', $request->time_id], ['user_id', $request->zagueiro2]])->update(['status' => 1, 'funcao' => 'zagueiro2']);
        }
        if (isset($inputs['zagueiro3'])) {
            TimeJogador::where([['time_id', $request->time_id], ['user_id', $request->zagueiro3]])->update(['status' => 1, 'funcao' => 'zagueiro3']);
        }
        if (isset($inputs['zagueiro4'])) {
            TimeJogador::where([['time_id', $request->time_id], ['user_id', $request->zagueiro4]])->update(['status' => 1, 'funcao' => 'zagueiro4']);
        }
        if (isset($inputs['zagueiro5'])) {
            TimeJogador::where([['time_id', $request->time_id], ['user_id', $request->zagueiro5]])->update(['status' => 1, 'funcao' => 'zagueiro5']);
        }

        // Possibilidades de Meias Up
        if (isset($inputs['meiaUp1'])) {
            TimeJogador::where([['time_id', $request->time_id], ['user_id', $request->meiaUp1]])->update(['status' => 1, 'funcao' => 'meiaUp1']);
        }
        if (isset($inputs['meiaUp2'])) {
            TimeJogador::where([['time_id', $request->time_id], ['user_id', $request->meiaUp2]])->update(['status' => 1, 'funcao' => 'meiaUp2']);
        }
        if (isset($inputs['meiaUp3'])) {
            TimeJogador::where([['time_id', $request->time_id], ['user_id', $request->meiaUp3]])->update(['status' => 1, 'funcao' => 'meiaUp3']);
        }
        if (isset($inputs['meiaUp4'])) {
            TimeJogador::where([['time_id', $request->time_id], ['user_id', $request->meiaUp4]])->update(['status' => 1, 'funcao' => 'meiaUp4']);
        }
        if (isset($inputs['meiaUp5'])) {
            TimeJogador::where([['time_id', $request->time_id], ['user_id', $request->meiaUp5]])->update(['status' => 1, 'funcao' => 'meiaUp5']);
        }

        // Possibilidades de Meias Down
        if (isset($inputs['meiaDown1'])) {
            TimeJogador::where([['time_id', $request->time_id], ['user_id', $request->meiaDown1]])->update(['status' => 1, 'funcao' => 'meiaDown1']);
        }
        if (isset($inputs['meiaDown2'])) {
            TimeJogador::where([['time_id', $request->time_id], ['user_id', $request->meiaDown2]])->update(['status' => 1, 'funcao' => 'meiaDown2']);
        }
        if (isset($inputs['meiaDown3'])) {
            TimeJogador::where([['time_id', $request->time_id], ['user_id', $request->meiaDown3]])->update(['status' => 1, 'funcao' => 'meiaDown3']);
        }
        if (isset($inputs['meiaDown4'])) {
            TimeJogador::where([['time_id', $request->time_id], ['user_id', $request->meiaDown4]])->update(['status' => 1, 'funcao' => 'meiaDown4']);
        }
        if (isset($inputs['meiaDown5'])) {
            TimeJogador::where([['time_id', $request->time_id], ['user_id', $request->meiaDown5]])->update(['status' => 1, 'funcao' => 'meiaDown5']);
        }


        // Possibilidades de Atacantes
        if (isset($inputs['atacante1'])) {
            TimeJogador::where([['time_id', $request->time_id], ['user_id', $request->atacante1]])->update(['status' => 1, 'funcao' => 'atacante1']);
        }
        if (isset($inputs['atacante2'])) {
            TimeJogador::where([['time_id', $request->time_id], ['user_id', $request->atacante2]])->update(['status' => 1, 'funcao' => 'atacante2']);
        }
        if (isset($inputs['atacante3'])) {
            TimeJogador::where([['time_id', $request->time_id], ['user_id', $request->atacante3]])->update(['status' => 1, 'funcao' => 'atacante3']);
        }
        if (isset($inputs['atacante4'])) {
            TimeJogador::where([['time_id', $request->time_id], ['user_id', $request->atacante4]])->update(['status' => 1, 'funcao' => 'atacante4']);
        }
        if (isset($inputs['atacante5'])) {
            TimeJogador::where([['time_id', $request->time_id], ['user_id', $request->atacante5]])->update(['status' => 1, 'funcao' => 'atacante5']);
        }

        // Goleiro
        if ($request->goleiro) {
            TimeJogador::where([['time_id', $request->time_id], ['user_id', $request->goleiro]])->update(['status' => 1, 'funcao' => 'goleiro']);
        }

        // Tecnico
        if ($request->tecnico) {
            TimeJogador::where([['time_id', $request->time_id], ['user_id', $request->tecnico]])->update(['status' => 5, 'funcao' => 'tecnico']);
        }

        return redirect()->back()
            ->withSuccess('Formação atualizada com sucesso');
    }

    public function buscar(Request $request)
    {
        $estado = $request->estado;
        $cidade = $request->cidade;
        $modalidade = $request->modalidade;
        $categoria = $request->categoria;

        $filtro = '';
        if ($estado != 0 || $cidade != 0 || $modalidade != 0 || $categoria != 0) {
            if ($modalidade) {
                $filtro .= ' ' . Modalidade::find($modalidade)->descricao;
            }

            if ($estado && !$cidade) {
                $filtro .= ' no estado ' . Estado::find($estado)->name;
            }
            if ($cidade) {
                $filtro .= ' em ' . Cidade::find($cidade)->name . ', ' . Estado::find($estado)->abbreviation;
            }
            /*if ($modalidade) {
                $filtro .= ' na modalidade ' . Modalidade::find($modalidade)->descricao;
            }
            if ($categoria) {
                $filtro .= ' na categoria ' . Categoria::find($categoria)->name;
            }*/
        } else {
            $filtro = ' geral';
        }

        /**
         * Define qual pesquisa usar, dependendo de quantas funcoes o usuario utilizou
         * 
         * Primeiro if -> A pesquisa utiliza o estado
         * Segundo if == 2 -> A pesquisa utiliza a cidade
         * Terceiro if == 3 -> A pesquisa utiliza a modalidade
         */
        $arr = [
            'estado'     => ['state_id', false],
            'cidade'     => ['cidade_id', false],
            'modalidade' => ['modalidade_id', false],
            'categoria' => ['categoria_id', false]
        ];
        if ($estado != 0)
            $arr['estado'][1] = $estado;

        if ($cidade != 0)
            $arr['cidade'][1] = $cidade;

        if ($modalidade != 0)
            $arr['modalidade'][1] = $modalidade;

        if ($categoria != 0)
            $arr['categoria'][1] = $categoria;


        // Monta as clausulas where
        $where = '';
        $previousItem = false;
        $arrayValues = [];
        foreach ($arr as $item) {

            if ($item[1]) {
                array_push($arrayValues, $item[1]);

                if ($previousItem)
                    $where .= ' and ' . $item[0] . ' = ?';

                else {
                    $where .= $item[0] . ' = ?';
                    $previousItem = true;
                }
            }
        }


        // Faz a pesquisa
        $times = new Collection();
        if ($where)
            $times = Time::whereRaw($where, $arrayValues)->orderBy('pontos', 'DESC')->take(40)->get();
        else
            $times = Time::orderBy('pontos', 'DESC')->take(40)->get();

        // Monta o html que será exibido na tela
        $htmlTimes = $this->montarTimes($times, $filtro);

        return response()->json(['times' => $htmlTimes]);
    }

    private function montarTimes($times, $filtro)
    {
        // Monta o header
        $html = '<div class="header-torneios">';
        $html .= '<h4 class="text-muted" style="font-weight:bold">Classificação' . $filtro . '</h4>';
        $html .= '</div>';
        $html .= '<div id="table-todos" style="margin-bottom: 18px;">';
        $html .= '<table style="width: 100%;">';
        $html .= '<tbody id="tbody-times">';
        $html .= '<tr>'
            . '<td style="width: 35%; padding-top: 2px;"></td>'
            . '<td style="width: 5%;  padding-top: 2px;"></td>'
            . '<td style="width: 5%; padding-top: 2px;"></td>'
            . '<td style="width: 5%; padding-top: 2px;"></td>'
            . '<td style="width: 5%; padding-top: 2px;"></td>'
            . '<td style="width: 5%; padding-top: 2px;"></td>'
            . '<td style="width: 5%; padding-top: 2px;"></td>'
            . '<td style="width: 5%; padding-top: 2px;"></td>'
            . '<td style="width: 5%; padding-top: 2px;"></td>'
            . '<td style="width: 5%; padding-top: 2px;"></td>'
            . '<td style="width: 20%; min-width: 165px; padding-top: 2px;"></td>'
            . '</tr>';
        $html .= '<tr>'
            . '<th class="titulo-table-jogos"><div>Clube</div></th>'
            . '<th class="titulo-table-jogos"><div>Pts</div></th>'
            . '<th class="titulo-table-jogos"><div>PJ</div></th>'
            . '<th class="titulo-table-jogos"><div>VIT</div></th>'
            . '<th class="titulo-table-jogos"><div>E</div></th>'
            . '<th class="titulo-table-jogos"><div>DER</div></th>'
            . '<th class="titulo-table-jogos"><div>GP</div></th>'
            . '<th class="titulo-table-jogos"><div>GC</div></th>'
            . '<th class="titulo-table-jogos"><div>SG</div></th>'
            . '<th class="titulo-table-jogos"><div>%</div></th>'
            . '<th class="titulo-table-jogos"><div>Últimas 5</div></th>'
            . '</tr>';

        $cont = 0;
        $gols = Gol::with(['jogo', 'jogo.time_desafiado'])->whereIn('time_id', $times->pluck('id'))->get();
        $jogos = Jogo::whereIn('time_id', $times->pluck('id'))->orWhereIn('time_desafiado_id', $times->pluck('id'))->get();
        foreach ($times as $time) {

            // Variaveis com os dados do time
            $cont++;
            $jogosForeach = $time->timeDesafiado->merge($time->jogo)->where('resultado', '!=', NULL);
            $vits = $jogosForeach ? $jogosForeach->where('resultado', 'Vitoria')->where('time_id', $time->id)->merge($jogosForeach->where('resultado', 'Derrota')->where('time_desafiado_id', $time->id))->count() : 0;
            $emp = $jogosForeach ? $jogosForeach->where('resultado', 'Empate')->where('time_id', $time->id)->merge($jogosForeach->where('resultado', 'Empate')->where('time_desafiado_id', $time->id))->count() : 0;
            $der = $jogosForeach ? $jogosForeach->where('resultado', 'Derrota')->where('time_id', $time->id)->merge($jogosForeach->where('resultado', 'Vitoria')->where('time_desafiado_id', $time->id))->count() : 0;

            $golsPro = $gols->where('time_id', $time->id)->count();
            $golsContra = 0;
            foreach ($gols as $gol) {
                if (($gol->jogo->time_desafiado_id == $time->id && $gol->time_id != $time->id) || ($gol->jogo->time_id == $time->id && $gol->time_id != $time->id)) {
                    $golsContra++;
                }
            }
            $jogosTime = $jogos->where('time_id', $time->id)->where('resultado', '!=', NULL)->merge($jogos->where('time_desafiado_id', $time->id)->where('resultado', '!=', NULL))->sortByDesc('data')->take(5);
            $contJogos = 0;

            // HTML da div do torneio
            // Td clube
            $html .= '<tr class="line-table-jogo">'
                . '<td class="time-table-jogo text-left">'
                . '<div class="content-time-table-jogo">'
                . '<div class="content-time-table-jogo" style="width: 32px;">'
                . '<span>' . $cont . '</span></div>'
                . '<div class="foto-time-table-jogo" style="background-image: url(' . asset('storage/user/' . $time->nome_foto) . ')"></div>'
                . '<a href="' . route('home', $time->id) . '">'
                . '<span>' . $time->name . '</span></a></div>'
                . '</td>';

            // Td pontos
            $html .= '<td class="time-table-jogo">'
                . '<div class="content-time-table-jogo">'
                . '    <span>' . $time->pontos . '</span>'
                . '</div></td>';

            // Td pj
            $html .= '<td class="time-table-jogo">'
                . '<div class="content-time-table-jogo">'
                . '<span>' . ($jogosForeach ? $jogosForeach->count() : 0) . '</span>'
                . '</div></td>';

            // Td Vitorias
            $html .= '<td class="time-table-jogo">'
                . '<div class="content-time-table-jogo">'
                . '<span>' . $vits . '</span>'
                . '</div></td>';

            // Td Empates
            $html .= '<td class="time-table-jogo">'
                . '<div class="content-time-table-jogo">'
                . '<span>' . $emp . '</span>'
                . '</div></td>';

            // Td Derrotas
            $html .= '<td class="time-table-jogo">'
                . '<div class="content-time-table-jogo">'
                . '<span>' . $der . '</span>'
                . '</div></td>';

            // Td Gols feitos
            $html .= '<td class="time-table-jogo">'
                . '<div class="content-time-table-jogo">' . $golsPro . '</div></td>';

            // Td Gols sofridos
            $html .= '<td class="time-table-jogo">'
                . '<div class="content-time-table-jogo">' . $golsContra . '</div></td>';

            // Td Saldo de gols
            $html .= '<td class="time-table-jogo">'
                . '<div class="content-time-table-jogo">' . ($golsPro - $golsContra) . '</div></td>';

            // Td Saldo de gols
            $html .= '<td class="time-table-jogo">'
                . '<div class="content-time-table-jogo">' . ($jogosForeach->count() ?  ($vits ? round($vits / $jogosForeach->count() * 100) : 0) : 0) . '</div></td>';

            $html .= '<td class="time-table-jogo">'
                . '<div class="partidas-table-circles">';

            foreach ($jogosTime as $jogo) {

                $resultado = $jogo['resultado'];
                $result = $resultado;
                if ($jogo->time_desafiado->id == $time->id) {
                    if ($resultado == 'Vitoria') {
                        $result = 'Derrota';
                    }
                    if ($resultado == 'Derrota') {
                        $result = 'Vitoria';
                    }
                }
                switch ($result) {
                    case ('Vitoria'):
                        $html .= '<div class="partida-vitoria-circle">'
                            . '<i class="fas fa-check"></i></div>';
                        $contJogos++;
                        break;
                    case ('Derrota'):
                        $html .= '<div class="partida-derrota-circle">'
                            . ' <i class="fas fa-times"></i></div>';
                        $contJogos++;
                        break;
                    case ('Empate'):
                        $html .= '<div class="partida-empate-circle">'
                            . '<i class="fas fa-minus"></i></div>';
                        $contJogos++;
                        break;
                }
            }

            for ($i = 0; $i < 5 - $contJogos; $i++) {
                $html .= '<div class="circle-partida"></div>';
            }

            $html .= '</div></td></tr>';
        }
        $html .= '</tbody></table></div>';

        return $html;
    }
}
